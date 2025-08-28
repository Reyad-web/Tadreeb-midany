<?php

namespace App\Models;

use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    /**
     * الأعمدة اللي مسموح تتعمل لها mass assignment
     */
    protected $fillable = [
        'name',
        'email',
        'phone',
        'password',
    ];

    /**
     * الأعمدة اللي بتكون مخفية عند التحويل لمصفوفة أو JSON
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * تحويل بعض الأعمدة لأنواع مناسبة
     */
    protected $casts = [
        'email_verified_at' => 'datetime',
    ];
}
