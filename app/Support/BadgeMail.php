<?php

namespace App\Support;

use App\Mail\NewBadgesMail;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Throwable;

/**
 * Emails parents when their children get badges (D-107), next to the "Lencana Baru!"
 * popup (BadgePopup). Called with what Child::awardBadges() returns: after a Misi save
 * (MissionRewards::finished()) and after an admin saves a badge (Admin\BadgeController).
 *
 * - One email per parent per save, listing each of their children and the new badges.
 * - Sent after the page has answered (no queue worker runs), so Misi doesn't wait for Gmail.
 * - Only badges the child still has, and only active children (deleted ones are skipped).
 * - A failed email is written to the log and skipped; the badges themselves are already saved.
 */
final class BadgeMail
{
    /**
     * @param  array<int, list<int>>  $badgeIdsByChild  [child_id => [badge_id, …]], as Child::awardBadges() returns it
     */
    public static function send(array $badgeIdsByChild): void
    {
        $badgeIdsByChild = array_filter($badgeIdsByChild);
        if ($badgeIdsByChild === []) {
            return;
        }

        app()->terminating(fn () => self::sendNow($badgeIdsByChild));
    }

    /** @param  array<int, list<int>>  $badgeIdsByChild */
    private static function sendNow(array $badgeIdsByChild): void
    {
        $rows = DB::table('child_badges')
            ->join('children', 'children.child_id', '=', 'child_badges.child_id')
            ->join('users', 'users.user_id', '=', 'children.parent_id')
            ->join('badges', 'badges.badge_id', '=', 'child_badges.badge_id')
            ->whereIn('child_badges.child_id', array_keys($badgeIdsByChild))
            ->whereNull('children.deleted_at')
            ->orderBy('children.created_at')
            ->orderBy('badges.minimum_stars')
            ->get([
                'users.user_id as parent_id', 'users.name as parent_name', 'users.email',
                'children.child_id', 'children.name as child_name',
                'badges.badge_id', 'badges.name as badge_name', 'badges.description',
            ])
            // only the badges this save gave (the child may hold older ones too)
            ->filter(fn (object $row) => in_array((int) $row->badge_id, $badgeIdsByChild[$row->child_id] ?? [], true));

        foreach ($rows->groupBy('parent_id') as $parentRows) {
            $first = $parentRows->first();
            $children = $parentRows->groupBy('child_id')->map(fn ($childRows) => [
                'id' => (int) $childRows->first()->child_id,
                'name' => $childRows->first()->child_name,
                'badges' => $childRows->map(fn (object $row) => [
                    'name' => $row->badge_name,
                    'description' => $row->description,
                ])->values()->all(),
            ])->values()->all();

            try {
                Mail::to($first->email)->send(new NewBadgesMail($first->parent_name, $children));
            } catch (Throwable $e) {
                Log::warning('Badge email to parent '.$first->parent_id.' failed: '.$e::class.': '.mb_substr($e->getMessage(), 0, 300));
            }
        }
    }
}
