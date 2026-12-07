<?php

namespace App\Models;

use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Str;

#[Fillable([
    'username',
    'name',
    'email',
    'no_tlp',
    'kota',
    'profile_picture',
    'pekerjaan',
    'gender',
    'password',
])]
#[Hidden(['password', 'remember_token'])]
class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    /**
     * Primary key sesuai database BaliHabit.
     */
    protected $primaryKey = 'user_id';

    /**
     * Role tidak dimasukkan ke fillable.
     * Registrasi publik tidak boleh menentukan role sendiri.
     */

    /**
     * Attribute casting.
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    /**
     * Children owned by this parent account.
     */
    public function children(): HasMany
    {
        return $this->hasMany(Child::class, 'parent_id', 'user_id');
    }

    /**
     * A free username made from a name: "Ni Luh Sari" -> "ni-luh-sari", then "ni-luh-sari-1",
     * "-2"… if taken (max 100 characters; "parent" when the name has no letters).
     * Used by registration and by Google sign-up (D-85).
     */
    public static function uniqueUsername(string $name): string
    {
        $base = Str::slug($name);
        $base = $base !== '' ? $base : 'parent';
        $base = mb_substr($base, 0, 85);

        $username = $base;
        $suffix = 1;

        while (static::query()->where('username', $username)->exists()) {
            $suffixText = '-'.$suffix++;
            $username = mb_substr($base, 0, 100 - mb_strlen($suffixText)).$suffixText;
        }

        return $username;
    }

    /**
     * What a parent still has to fill in (D-105): `gender` (Ayah/Ibu), `phone`, `password`
     * (accounts made by Google sign-in have none). The "Profil belum lengkap" box on Profil
     * and Beranda lists these until the result is empty.
     *
     * @return list<'gender'|'phone'|'password'>
     */
    public function missingProfileItems(): array
    {
        return array_keys(array_filter([
            'gender' => ! in_array($this->gender, ['male', 'female'], true),
            'phone' => blank($this->no_tlp),
            'password' => blank($this->password),
        ]));
    }

    /**
     * Initials for an avatar: the first letter of up to 2 words, e.g. "Ni Luh Sari" -> "NL".
     */
    public static function initialsOf(string $name): string
    {
        return collect(preg_split('/\s+/', trim($name)))
            ->filter()
            ->take(2)
            ->map(fn (string $word) => mb_strtoupper(mb_substr($word, 0, 1)))
            ->implode('');
    }
}
