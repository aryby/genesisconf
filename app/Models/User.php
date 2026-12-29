<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Database\Factories\UserFactory;
use Filament\Models\Contracts\FilamentUser;
use Filament\Panel;
use App\Mail\AccountValidation;
use App\Notifications\BackstageResetPassword;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Spatie\Permission\Traits\HasRoles;
use App\Models\Mail;

#[Fillable(['name', 'email', 'password'])]
#[Hidden(['password', 'remember_token'])]
class User extends Authenticatable implements FilamentUser
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, HasRoles, Notifiable;

    public function canAccessPanel(Panel $panel): bool
    {
        return $this->hasRole($panel->getId());
    }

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

    public function getAssignedPanel(): ?string
    {
        $roleNames = $this->roles()
            ->where('guard_name', $this->getDefaultGuardName())
            ->pluck('name');

        foreach (['admin', 'reviewer', 'author'] as $roleName) {
            if ($roleNames->contains($roleName)) {
                return match ($roleName) {
                    'admin' => 'admin',
                    'reviewer' => 'reviewer',
                    'author' => 'author',
                };
            }
        }

        if ($roleNames->isNotEmpty()) {
            return 'admin';
        }

        return match ($this->role) {
            'admin' => 'admin',
            'author' => 'author',
            'reviewer' => 'reviewer',
            default => null,
        };
    }

    public function hasVerifiedEmail(): bool
    {
        return ! is_null($this->email_verified_at);
    }

    public function markEmailAsVerified(): bool
    {
        return $this->forceFill([
            'email_verified_at' => now(),
        ])->save();
    }

    public function sendEmailVerificationNotification(): void
    {
        Mail::to($this->email)->send(new AccountValidation($this));
    }

    public function sendPasswordResetNotification($token): void
    {
        $this->notify(new BackstageResetPassword($token));
    }

    public function getEmailForVerification(): string
    {
        return $this->email;
    }

    public function isAdmin(): bool
    {
        return $this->role === 'admin';
    }

    public function isAuthor(): bool
    {
        return $this->role === 'author';
    }

    public function isReviewer(): bool
    {
        return $this->role === 'reviewer';
    }

    public function isActive(): bool
    {
        return (bool) $this->is_active;
    }
}
