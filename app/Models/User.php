<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    public const ROLE_USER = 'user';
    public const ROLE_ADMIN = 'admin';
    public const ROLE_COMPANY = 'company';

    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
        'company_name',
        'phone',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    // 🔥 Relations

    // tickets créés
    public function createdTickets()
    {
        return $this->hasMany(Ticket::class, 'created_by_user_id');
    }

    // tickets assignés
    public function assignedTickets()
    {
        return $this->hasMany(Ticket::class, 'assigned_to_user_id');
    }

    // temps saisis
    public function timeEntries()
    {
        return $this->hasMany(TimeEntry::class);
    }

    // 🔥 helpers rôles
    public function isAdmin()
    {
        return $this->role === self::ROLE_ADMIN;
    }
}