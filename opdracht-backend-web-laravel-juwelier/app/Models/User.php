<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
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
        // 'is_admin' staat hier bewust NIET: zo kan niemand zichzelf admin maken
        // door een extra veld mee te sturen. Admin-rechten worden expliciet gezet.
        'username',
        'birthday',
        'profile_photo',
        'about_me',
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
            'birthday' => 'date',
            'is_admin' => 'boolean',
        ];
    }

    /**
     * Is dit de hoofdbeheerder (kan niet verwijderd of gedegradeerd worden)?
     */
    public function isOwner(): bool
    {
        return strcasecmp($this->email, (string) config('shop.owner_email')) === 0;
    }

    public function newsItems()
    {
        return $this->hasMany(NewsItem::class);
    }

    public function comments()
    {
        return $this->hasMany(Comment::class);
    }
}
