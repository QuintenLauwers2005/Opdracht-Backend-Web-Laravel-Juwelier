<?php

namespace App\Models;

use App\Notifications\QueuedResetPassword;
use App\Notifications\QueuedVerifyEmail;
use Database\Factories\UserFactory;
use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

/**
 * MustVerifyEmail: nieuwe leden krijgen een bevestigingsmail en moeten hun
 * e-mailadres bevestigen voor ze kunnen reageren.
 *
 * @property string|null $two_factor_secret
 * @property list<string>|null $two_factor_recovery_codes
 */
class User extends Authenticatable implements MustVerifyEmail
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
        'show_birthday',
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
        'two_factor_secret',
        'two_factor_recovery_codes',
        'two_factor_last_timestep',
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
            'show_birthday' => 'boolean',
            'is_admin' => 'boolean',
            // Versleuteld met APP_KEY: een gelekte database geeft de codes niet prijs
            'two_factor_secret' => 'encrypted',
            'two_factor_recovery_codes' => 'encrypted:array',
            'two_factor_confirmed_at' => 'datetime',
        ];
    }

    /**
     * Is dit de hoofdbeheerder (kan niet verwijderd of gedegradeerd worden)?
     */
    public function isOwner(): bool
    {
        return strcasecmp($this->email, (string) config('shop.owner_email')) === 0;
    }

    /**
     * Heeft deze gebruiker tweestapsverificatie aan staan (en bevestigd)?
     */
    public function hasTwoFactorEnabled(): bool
    {
        return $this->two_factor_secret !== null && $this->two_factor_confirmed_at !== null;
    }

    /**
     * Mag $viewer de verjaardag van deze gebruiker zien?
     * De gebruiker zelf en beheerders altijd, anderen enkel als het mag.
     */
    public function birthdayVisibleTo(?User $viewer): bool
    {
        if ($this->birthday === null) {
            return false;
        }

        return $this->show_birthday
            || ($viewer !== null && ($viewer->id === $this->id || $viewer->is_admin));
    }

    /**
     * Bevestigings- en resetmails via de wachtrij versturen.
     */
    public function sendEmailVerificationNotification(): void
    {
        $this->notify(new QueuedVerifyEmail);
    }

    /**
     * @param  string  $token
     */
    public function sendPasswordResetNotification($token): void
    {
        $this->notify(new QueuedResetPassword($token));
    }

    /**
     * @return HasMany<NewsItem, $this>
     */
    public function newsItems(): HasMany
    {
        return $this->hasMany(NewsItem::class);
    }

    /**
     * @return HasMany<Comment, $this>
     */
    public function comments(): HasMany
    {
        return $this->hasMany(Comment::class);
    }
}
