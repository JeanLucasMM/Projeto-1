<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class CharacterDiaryPage extends Model
{
    protected $fillable = ['character_diary_id', 'page_key', 'title', 'content', 'sort_order', 'revision'];

    public function diary(): BelongsTo
    {
        return $this->belongsTo(CharacterDiary::class, 'character_diary_id');
    }
}
