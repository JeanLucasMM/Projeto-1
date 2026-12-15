<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class CharacterCampaignDiary extends Model
{
    protected $fillable = ['character_id', 'campaign_id', 'character_diary_id'];

    public function character(): BelongsTo
    {
        return $this->belongsTo(Character::class);
    }

    public function campaign(): BelongsTo
    {
        return $this->belongsTo(Campaign::class);
    }

    public function diary(): BelongsTo
    {
        return $this->belongsTo(CharacterDiary::class, 'character_diary_id');
    }
}
