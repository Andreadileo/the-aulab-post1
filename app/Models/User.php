<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'age',
        'gender',
        'marital_status',
        'tastes',
        'newspapers',
        'car',
        'films_music',
        'websites',
        'hobbies',
        'attitudes',
        'job',
        'onboarded_at', // ⚠️ correggi qui: prima era "onboarder_at"
        'is_admin',
        'is_revisor',
        'is_writer',
    ];

    public function posts()
    {
        return $this->hasMany(\App\Models\Post::class);
    }

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'email_verified_at' => 'datetime',
        'onboarded_at'      => 'datetime',
        'password'          => 'hashed',
        'is_admin'          => 'boolean',
        'is_revisor'        => 'boolean',
        'is_writer'         => 'boolean',
    ];
}