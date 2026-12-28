<?php

namespace App\Models;

use App\Mail\ResetPasswordMail;
use App\Services\VerificationCode;
use App\Support\Demo;
use Database\Factories\UserFactory;
use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Facades\Mail;

#[Fillable(['name', 'email', 'phone', 'password'])]
#[Hidden(['password', 'remember_token'])]
class User extends Authenticatable implements MustVerifyEmail
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'is_admin' => 'boolean',
            'permissions' => 'array',
            'is_demo' => 'boolean',
        ];
    }

    // panel sections a staff member can be given
    public const SECTIONS = [
        'reports' => 'التحليلات والتقارير',
        'orders' => 'الطلبات',
        'customers' => 'العملاء',
        'menu' => 'المنيو',
        'sponsorships' => 'الرعايات والباقات',
        'content' => 'محتوى الموقع',
        'settings' => 'إعدادات المتجر',
    ];

    public function isOwner(): bool
    {
        return $this->is_admin && $this->role === 'owner';
    }

    public function canManage(string $section): bool
    {
        if (! $this->is_admin) {
            return false;
        }

        if ($this->isOwner()) {
            return true;
        }

        return $section !== 'team' && in_array($section, $this->permissions ?? [], true);
    }

    // first page this person may open in the panel
    public function adminHome(): string
    {
        $routes = ['reports' => 'admin.dashboard', 'orders' => 'admin.orders.index', 'customers' => 'admin.customers.index',
            'menu' => 'admin.products.index', 'sponsorships' => 'admin.sponsorships.index', 'content' => 'admin.events.index',
            'settings' => 'admin.settings.edit'];

        foreach ($routes as $section => $route) {
            if ($this->canManage($section)) {
                return route($route);
            }
        }

        return route('home');
    }

    public function orders(): HasMany
    {
        return $this->hasMany(Order::class);
    }

    public function addresses(): HasMany
    {
        return $this->hasMany(Address::class)->orderByDesc('is_default')->latest();
    }

    // we verify with a 6-digit code instead of a signed link
    public function sendEmailVerificationNotification(): void
    {
        app(VerificationCode::class)->send($this);
    }

    public function sendPasswordResetNotification($token): void
    {
        $url = route('password.reset', ['token' => $token, 'email' => $this->email]);

        Mail::to($this)->send(new ResetPasswordMail($this, $url));

        if (Demo::enabled()) {
            session()->flash('demo_link', $url);
        }
    }

    // what the checkout script needs to fill the form
    public function toCheckout(): array
    {
        return [
            'name' => $this->name,
            'phone' => $this->phone,
            'verified' => $this->hasVerifiedEmail(),
            'addresses' => $this->addresses->map->only(['id', 'label', 'district', 'address', 'is_default'])->values(),
        ];
    }
}
