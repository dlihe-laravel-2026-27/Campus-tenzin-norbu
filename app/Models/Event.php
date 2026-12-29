<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Event extends Model
{
    /** @use HasFactory<\Database\Factories\EventFactory> */
    use HasFactory;

    protected $fillable = [
        'club_id',
        'user_id',
        'title',
        'description',
        'venue',
        'starts_at',
        'capacity',
        'poster_path',
    ];

    protected function casts(): array{
        return [
            'starts_at' => 'datetime'
        ];
    }

    public function club(): BelongsTo
    {
        return $this->belongsTo(Club::class);
    }

    public function attendees(): BelongsToMany
    {
        return $this->belongsToMany(User::class)->withtimestamps();
    }
    public function isFull():bool
    {
        return $this->capacity !== null && $this->attendees()->count() >= $this->capacity;
    }


}
