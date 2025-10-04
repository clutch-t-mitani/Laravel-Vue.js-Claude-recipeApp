<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory;
    use Notifiable;
    use SoftDeletes;

    public const ROLE_VIEWER = 1;
    public const ROLE_CONTRIBUTOR = 2;
    public const ROLE_ADMIN = 99;

    // public const ROLE_LABELS = [
    //     self::ROLE_VIEWER => 'viewer',
    //     self::ROLE_CONTRIBUTOR => 'contributor',
    //     self::ROLE_ADMIN => 'admin',
    // ];

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
        'profile_image',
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

    public function recipes()
    {
        return $this->hasMany(Recipe::class);
    }

    public function favorites()
    {
        return $this->hasMany(Favorite::class);
    }

    public function comments()
    {
        return $this->hasMany(Comment::class);
    }

    // public function getRoleLabelAttribute()
    // {
    //     return self::ROLE_LABELS[$this->role] ?? 'unknown';
    // }

    // public function isViewer()
    // {
    //     return $this->role === self::ROLE_VIEWER;
    // }

    // public function isContributor()
    // {
    //     return $this->role === self::ROLE_CONTRIBUTOR;
    // }

    // public function isAdmin()
    // {
    //     return $this->role === self::ROLE_ADMIN;
    // }

    // public function canCreateRecipe()
    // {
    //     return $this->role >= self::ROLE_CONTRIBUTOR;
    // }

    // public function canComment()
    // {
    //     return $this->role >= self::ROLE_VIEWER;
    // }

    // public static function getRoleOptions()
    // {
    //     return self::ROLE_LABELS;
    // }
}
