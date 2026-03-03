<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'email',
        'password',
        'phone',
        'birthdate',
        'emergency_contact',
        'medical_notes',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password'          => 'hashed',
        ];
    }

    // Relations
    public function medications()
    {
        return $this->hasMany(Medication::class);
    }

    public function medicationTakes()
    {
        return $this->hasMany(MedicationTake::class);
    }

    public function reminders()
    {
        return $this->hasMany(Reminder::class);
    }

    public function notifications()
    {
        return $this->hasMany(Notification::class);
    }
}