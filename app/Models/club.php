<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Club extends Model
{
    /** @use HasFactory<\Database\Factories\ClubFactory> */
    use HasFactory;

    protected $fillable =[
        'name',
        'slug',
        'description',
        
    ];

    public function events(): HasMany
    {
        return $this->hasmany(Event::class);
    }

    public function getRouteKeyName(): string
    {
        return 'slug';
    }
}



// 1 to many 

// 1 club has many evnets 

// event does not have many club , becuase 1 event is created by single club. 
// event belogns to 1 club.

// friday dance , cultural dance  ->  1. dance club  // events belongs to 1 club.

// 1. dance club. -> friday dance , cultural dance // 1 club has many events 