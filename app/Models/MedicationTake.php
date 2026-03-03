<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MedicationTake extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'medication_id',
        'taken_at',
        'confirmed',
        'notes',
    ];

    protected $casts = [
        'taken_at' => 'datetime',
        'confirmed' => 'boolean',
    ];

    // Relations
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function medication()
    {
        return $this->belongsTo(Medication::class);
    }
}