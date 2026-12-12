<?php

use App\Models\companydetail;
use Illuminate\Auth\Events\PasswordReset;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Str;
use Illuminate\Validation\Rules;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Locked;
use Livewire\Volt\Component;

new #[Layout('components.layouts.guest')] class extends Component
{
    #[Locked]
    public string $token = '';
    public string $email = '';
    public string $password = '';
    public string $password_confirmation = '';

    public ?companydetail $company = null;

    /**
     * Mount the component.
     */
    public function mount(string $token): void
    {
        $this->token = $token;

        $this->email = request()->string('email');

        $this->company = companydetail::first();
    }

    /**
     * Reset the password for the given user.
     */
    public function resetPassword(): void
    {
        $this->validate([
            'token' => ['required'],
            'email' => ['required', 'string', 'email'],
            'password' => ['required', 'string', 'confirmed', Rules\Password::defaults()],
        ]);

        // Here we will attempt to reset the user's password. If it is successful we
        // will update the password on an actual user model and persist it to the
        // database. Otherwise we will parse the error and return the response.
        $status = Password::reset(
            $this->only('email', 'password', 'password_confirmation', 'token'),
            function ($user) {
                $user->forceFill([
                    'password' => Hash::make($this->password),
                    'remember_token' => Str::random(60),
                ])->save();

                event(new PasswordReset($user));
            }
        );

        // If the password was successfully reset, we will redirect the user back to
        // the application's home authenticated view. If there is an error we can
        // redirect them back to where they came from with their error message.
        if ($status != Password::PASSWORD_RESET) {
            $this->addError('email', __($status));

            return;
        }

        Session::flash('status', __($status));

        $this->redirectRoute('login', navigate: true);
    }
}; ?>

@php
    $companyName = $company?->company_name ?? config('app.name', 'HR Portal');
    $logoSrc = $company?->logo
        ? asset('storage/' . $company->logo)
        : asset('admin/images/logo.jpg');
@endphp
<div class="hp-auth">
    <div class="hp-auth-shell" wire:cloak>
        <!-- Brand sidebar -->
        <aside class="hp-auth-side">
            <div class="hp-side-inner">
                <img src="{{ $logoSrc }}" alt="{{ $companyName }} logo" class="hp-side-logo">
                <h2 class="hp-side-name">{{ $companyName }}</h2>
                @if($company?->website)
                    <a href="{{ $company->website }}" target="_blank" rel="noopener" class="hp-side-link">{{ $company->website }}</a>
                @endif
                <p class="hp-side-tagline">Almost there — choose a new password to secure your account.</p>
            </div>
        </aside>

        <!-- Reset password form -->
        <div class="hp-auth-card">
            <!-- Heading -->
            <div class="text-center mb-4">
                <img src="{{ $logoSrc }}" width="64" alt="{{ $companyName }} logo" class="hp-auth-logo mb-3 d-lg-none">
                <h3 class="hp-auth-title">🔒 Set a new password</h3>
                <p class="hp-auth-subtitle">Choose a strong password you haven't used before.</p>
            </div>

            <!-- Validation errors -->
            @if ($errors->any())
                <div class="hp-alert" role="alert">
                    <i class="bx bx-error-circle"></i>
                    <span>{{ $errors->first() }}</span>
                </div>
            @endif

            <form wire:submit="resetPassword"
                  x-data="{ show: false, showConfirm: false }">
                <!-- Email -->
                <div class="hp-field">
                    <label for="email" class="hp-label">Email</label>
                    <div class="hp-input-group hp-input-icon">
                        <i class="bx bx-envelope hp-input-lead"></i>
                        <input type="email"
                               id="email"
                               wire:model="email"
                               class="hp-input @error('email') is-invalid @enderror"
                               placeholder="Enter your email"
                               required autocomplete="username"
                               @if($email) readonly @else autofocus @endif>
                    </div>
                </div>

                <!-- New password -->
                <div class="hp-field">
                    <label for="password" class="hp-label">New password</label>
                    <div class="hp-input-group hp-input-icon">
                        <i class="bx bx-lock-alt hp-input-lead"></i>
                        <input :type="show ? 'text' : 'password'"
                               id="password"
                               wire:model="password"
                               class="hp-input @error('password') is-invalid @enderror"
                               placeholder="At least 8 characters"
                               required autocomplete="new-password"
                               @if($email) autofocus @endif>
                        <button type="button" class="hp-toggle" @click="show = !show"
                                :aria-label="show ? 'Hide password' : 'Show password'" tabindex="-1">
                            <i class="bx" :class="show ? 'bx-show' : 'bx-hide'"></i>
                        </button>
                    </div>
                </div>

                <!-- Confirm password -->
                <div class="hp-field">
                    <label for="password_confirmation" class="hp-label">Confirm new password</label>
                    <div class="hp-input-group hp-input-icon">
                        <i class="bx bx-lock-alt hp-input-lead"></i>
                        <input :type="showConfirm ? 'text' : 'password'"
                               id="password_confirmation"
                               wire:model="password_confirmation"
                               class="hp-input @error('password_confirmation') is-invalid @enderror"
                               placeholder="Re-enter your new password"
                               required autocomplete="new-password">
                        <button type="button" class="hp-toggle" @click="showConfirm = !showConfirm"
                                :aria-label="showConfirm ? 'Hide password' : 'Show password'" tabindex="-1">
                            <i class="bx" :class="showConfirm ? 'bx-show' : 'bx-hide'"></i>
                        </button>
                    </div>
                </div>

                <!-- Live requirements -->
                <ul class="hp-rules" aria-live="polite">
                    <li :class="($wire.password || '').length >= 8 && 'is-met'">
                        <i class="bx" :class="($wire.password || '').length >= 8 ? 'bx-check-circle' : 'bx-circle'"></i>
                        At least 8 characters
                    </li>
                    <li :class="$wire.password && $wire.password === $wire.password_confirmation && 'is-met'">
                        <i class="bx" :class="$wire.password && $wire.password === $wire.password_confirmation ? 'bx-check-circle' : 'bx-circle'"></i>
                        Passwords match
                    </li>
                </ul>

                <!-- Submit -->
                <button type="submit" class="hp-btn-primary" wire:loading.attr="disabled" wire:target="resetPassword">
                    <span wire:loading.remove wire:target="resetPassword">Reset password</span>
                    <span wire:loading wire:target="resetPassword">
                        <span class="spinner-border spinner-border-sm me-1" role="status" aria-hidden="true"></span>
                        Resetting...
                    </span>
                </button>

                <!-- Back to login -->
                <p class="hp-auth-footer">
                    <a href="{{ route('login') }}" wire:navigate><i class="bx bx-arrow-back"></i> Back to log in</a>
                </p>
            </form>
        </div>
    </div>

    <style>
        .hp-auth {
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 24px;
            background: linear-gradient(160deg, #cfe5fb 0%, #a9cdf3 45%, #8bb9ec 100%);
            font-family: 'Roboto', system-ui, -apple-system, sans-serif;
        }
        .hp-auth-shell {
            width: 100%;
            max-width: 880px;
            display: flex;
            background: #fff;
            border-radius: 20px;
            overflow: hidden;
            box-shadow: 0 24px 60px rgba(40, 80, 140, 0.18);
        }
        .hp-auth-side {
            display: none;
            flex: 0 0 42%;
            background: linear-gradient(160deg, #1f2937 0%, #111827 100%);
            color: #fff;
            padding: 48px 36px;
            align-items: center;
            justify-content: center;
        }
        .hp-side-inner {
            display: flex;
            flex-direction: column;
            align-items: center;
            text-align: center;
            width: 100%;
        }
        .hp-side-logo {
            width: 96px;
            height: 96px;
            object-fit: cover;
            border-radius: 18px;
            background: #fff;
            padding: 6px;
            margin-bottom: 20px;
        }
        .hp-side-name { font-weight: 700; font-size: 1.4rem; margin-bottom: 6px; }
        .hp-side-link { color: #93c5fd; text-decoration: none; font-size: 0.9rem; word-break: break-all; }
        .hp-side-link:hover { text-decoration: underline; }
        .hp-side-tagline { color: #cbd5e1; font-size: 0.95rem; margin: 18px 0 0; line-height: 1.5; }
        @media (min-width: 992px) {
            .hp-auth-side { display: flex; }
        }
        @media (max-width: 480px) {
            .hp-auth { padding: 16px; }
            .hp-auth-card { padding: 32px 22px; }
        }
        .hp-auth-card { flex: 1; width: 100%; background: #fff; padding: 40px 36px; }
        .hp-auth-logo { border-radius: 14px; object-fit: cover; }
        .hp-auth-title { font-weight: 700; font-size: 1.6rem; color: #111827; margin-bottom: 4px; }
        .hp-auth-subtitle { color: #6b7280; margin-bottom: 0; font-size: 0.95rem; }
        .hp-field { margin-bottom: 18px; }
        .hp-label { display: block; font-weight: 600; font-size: 0.875rem; color: #374151; margin-bottom: 6px; }
        .hp-input {
            width: 100%;
            border: 1px solid #d1d5db;
            border-radius: 12px;
            padding: 12px 14px;
            font-size: 0.95rem;
            color: #111827;
            background: #fff;
            transition: border-color 0.15s, box-shadow 0.15s;
            outline: none;
        }
        .hp-input::placeholder { color: #9ca3af; }
        .hp-input:focus { border-color: #3b82f6; box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.15); }
        .hp-input[readonly] { background: #f9fafb; color: #4b5563; cursor: default; }
        .hp-input[readonly]:focus { border-color: #d1d5db; box-shadow: none; }
        .hp-input.is-invalid { border-color: #ef4444; }
        .hp-input-group { position: relative; }
        .hp-input-group .hp-input { padding-right: 46px; }
        .hp-input-icon .hp-input { padding-left: 42px; }
        .hp-input-lead {
            position: absolute;
            left: 14px;
            top: 50%;
            transform: translateY(-50%);
            color: #9ca3af;
            font-size: 1.1rem;
            pointer-events: none;
        }
        .hp-toggle {
            position: absolute;
            top: 0;
            right: 0;
            height: 100%;
            width: 44px;
            border: none;
            background: transparent;
            color: #6b7280;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.15rem;
        }
        .hp-toggle:hover { color: #111827; }
        .hp-rules {
            list-style: none;
            padding: 12px 14px;
            margin: -4px 0 20px;
            background: #f9fafb;
            border: 1px solid #f3f4f6;
            border-radius: 12px;
            display: grid;
            gap: 6px;
        }
        .hp-rules li {
            display: flex;
            align-items: center;
            gap: 8px;
            font-size: 0.85rem;
            color: #6b7280;
            transition: color 0.15s;
        }
        .hp-rules li i { font-size: 1rem; }
        .hp-rules li.is-met { color: #15803d; }
        .hp-btn-primary {
            width: 100%;
            border: none;
            border-radius: 12px;
            background: #111827;
            color: #fff;
            font-weight: 600;
            font-size: 0.95rem;
            padding: 13px;
            cursor: pointer;
            transition: background 0.15s, transform 0.05s;
        }
        .hp-btn-primary:hover { background: #1f2937; }
        .hp-btn-primary:active { transform: translateY(1px); }
        .hp-btn-primary:disabled { opacity: 0.7; cursor: not-allowed; }
        .hp-auth-footer { text-align: center; margin: 20px 0 0; font-size: 0.9rem; }
        .hp-auth-footer a {
            color: #3b82f6;
            font-weight: 600;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 4px;
        }
        .hp-auth-footer a:hover { text-decoration: underline; }
        .hp-alert {
            display: flex;
            align-items: center;
            gap: 8px;
            background: #fef2f2;
            color: #b91c1c;
            border: 1px solid #fecaca;
            border-radius: 12px;
            padding: 10px 14px;
            font-size: 0.875rem;
            margin-bottom: 18px;
        }
        .hp-alert i { font-size: 1.1rem; flex-shrink: 0; }
        [wire\:cloak] { display: none; }
    </style>
</div>
