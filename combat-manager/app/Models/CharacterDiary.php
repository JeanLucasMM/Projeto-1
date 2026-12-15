<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class CharacterDiary extends Model
{
    protected $fillable = ['character_id', 'title', 'kind'];

    public function character(): BelongsTo
    {
        return $this->belongsTo(Character::class);
    }

    public function pages(): HasMany
    {
        return $this->hasMany(CharacterDiaryPage::class)->orderBy('sort_order')->orderBy('id');
    }

    public function campaignLinks(): HasMany
    {
        return $this->hasMany(CharacterCampaignDiary::class);
    }
}
