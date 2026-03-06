<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Flight extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     * @var array<int, string>
     */
    protected $fillable = [
        'user_id',
        'position',
        'flight_number',
        'date',
        'time_start',
        'time_end',
        'target',
        'coordinates',
        'status',
        'ammunition',
    ];

    /*** @var string[] */
    protected $casts = ['ammunition' => 'array'];

    public function getAmmunition(): array
    {
        return $this->ammunition;
    }

    public function setAmmunition(array $ammunition): void
    {
        $this->ammunition = $ammunition;
    }
}
