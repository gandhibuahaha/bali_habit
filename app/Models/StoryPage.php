<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class StoryPage extends Model
{
    protected $table = 'story_pages';

    protected $primaryKey = 'page_id';

    public $incrementing = true;

    protected $keyType = 'int';

    protected $fillable = [
        'story_id',
        'page_number',
        'illustration',
        'balinese_text',
        'balinese_audio',
        'indonesian_text',
        'indonesian_audio',
        'english_text',
        'english_audio',
    ];

    protected function casts(): array
    {
        return [
            'page_number' => 'integer',
        ];
    }

    public function story(): BelongsTo
    {
        return $this->belongsTo(Story::class, 'story_id', 'story_id');
    }
}
