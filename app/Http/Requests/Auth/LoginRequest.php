<?php

namespace App\Http\Requests\Auth;

use Illuminate\Auth\Events\Lockout;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class LoginRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            // 'email' => ['required', 'string', 'email'],
            'username' => ['required', 'string'],
            'password' => ['required', 'string'],
        ];
    }

    /**
     * Attempt to authenticate the request's credentials.
     *
     * @throws \Illuminate\Validation\ValidationException
     */
    public function authenticate(): void
    {
        $this->ensureIsNotRateLimited();

        // if (! Auth::attempt($this->only('email', 'password'), $this->boolean('remember'))) {
        if (! Auth::attempt($this->only('username', 'password'), $this->boolean('remember'))) {

            // MD5 Fallback Check
            $user = \App\Models\User::where('username', $this->input('username'))->first();

            if ($user) {
                // Check if password in DB is MD5 (32 chars) and matches
                if (strlen($user->password) === 32 && $user->password === md5($this->input('password'))) {
                    Auth::login($user, $this->boolean('remember'));

                    // Kept as MD5 per request

                    RateLimiter::clear($this->throttleKey());
                    return;
                }
            }

            RateLimiter::hit($this->throttleKey());

            // Custom validation messages
            if (!$user) {
                // $message = 'Akun dengan email tersebut tidak ditemukan.';
                $message = 'Akun dengan username tersebut tidak ditemukan.';
            } else {
                $message = 'Password yang Anda masukkan salah.';
            }

            throw ValidationException::withMessages([
                // 'email' => $message,
                'username' => $message,
            ]);
        }

        RateLimiter::clear($this->throttleKey());
    }

    /**
     * Ensure the login request is not rate limited.
     *
     * @throws \Illuminate\Validation\ValidationException
     */
    public function ensureIsNotRateLimited(): void
    {
        if (! RateLimiter::tooManyAttempts($this->throttleKey(), 5)) {
            return;
        }

        event(new Lockout($this));

        $seconds = RateLimiter::availableIn($this->throttleKey());

        throw ValidationException::withMessages([
            // 'email' => trans('auth.throttle', [
            'username' => trans('auth.throttle', [
                'seconds' => $seconds,
                'minutes' => ceil($seconds / 60),
            ]),
        ]);
    }

    /**
     * Get the rate limiting throttle key for the request.
     */
    public function throttleKey(): string
    {
        // return Str::transliterate(Str::lower($this->string('email')) . '|' . $this->ip());
        return Str::transliterate(Str::lower($this->string('username')) . '|' . $this->ip());
    }
}
