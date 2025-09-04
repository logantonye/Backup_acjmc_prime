<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'fname',
        'lname',
        'email',
        'username',
        'phone',
        'id_number',
        'role',
        'location',
        'status',
        'password',
    ];

    protected $with = [
        'roleM'
    ];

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
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    public function roleM()
    {
        return $this->belongsTo(Role::class, 'role', 'role');
    }

    public function history()
    {
        return $this->morphMany(History::class, 'history');
    }

    public function complaints()
    {
        return $this->morphMany(Complaint::class, 'complaint');
    }

    public function suspects()
    {
        return $this->hasMany(Suspect::class);
    }

    public function victims()
    {
        return $this->hasMany(Victim::class);
    }

    public function witnesses()
    {
        return $this->hasMany(Witness::class);
    }

    public function officers()
    {
        return $this->hasMany(Officer::class);
    }
}
