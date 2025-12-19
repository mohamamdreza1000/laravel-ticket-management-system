<?php

namespace App\Models;

use App\Models\Ticket;
use Illuminate\Notifications\Notifiable;
use App\Notifications\VerifyEmailNotification;
use Illuminate\Contracts\Auth\MustVerifyEmail;
use App\Notifications\ResetPasswordNotification;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;

class User extends Authenticatable implements MustVerifyEmail
{
    use HasFactory;
    use Notifiable;

    /**
     * The attributes that are mass assignable.
     * @TODO: Laravel has to let me set the type of this variable.
     */
    protected $fillable = ['email', 'full_name', 'password', 'is_admin',];

    /**
     * The attributes that should be hidden for serialization.
     * @TODO: Laravel has to let me set the type of this variable.
     */
    protected $hidden = ['password', 'remember_token',];

    /**
     * Get the attributes that should be cast.
     */
    protected function casts(): array
    {
        return ['password' => 'hashed',];
    }

    /**
     * Handle sending verify email notification.
     */
    public function sendEmailVerificationNotification(): void
    {
        $this->notify(new VerifyEmailNotification());
    }

    /**
     * Handle sending verify email notification.
     * @TODO: Laravel has to let me set the type of $token as string.
     */
    public function sendPasswordResetNotification($token): void
    {
        $this->notify(new ResetPasswordNotification($token));
    }

    /**
     * Get the relative Ticket models.
     */
    public function tickets(): HasMany
    {
        return $this->hasMany(Ticket::class);
    }
}
