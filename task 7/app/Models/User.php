<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Laravel\Sanctum\HasApiTokens;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, Notifiable,HasApiTokens;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'image',
        'is_admin'
    ];

    public function contact_info()
    {
        return $this->hasOne(Contact_info::class);
    }

    public function setting()
    {
        return $this->hasone(Settings::class);
    }

    public function Service()
    {
        return $this->hasMany(Service::class);
    }

    public function Section()
    {
        return $this->hasMany(Section::class);
    }

    public function Project()
    {
        return $this->hasMany(Project::class, 'user_id');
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
    public function getImageUrlAttribute()
    {
        if ($this->image) {
            
            return asset('storage/' . $this->image);
        }

        return null; 
    }
}
