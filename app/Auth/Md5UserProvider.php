<?php

namespace App\Auth;

use Illuminate\Auth\EloquentUserProvider;
use Illuminate\Contracts\Auth\Authenticatable;

class Md5UserProvider extends EloquentUserProvider
{
    /**
     * Validate a user against the given credentials.
     *
     * @param  \Illuminate\Contracts\Auth\Authenticatable  $user
     * @param  array  $credentials
     * @return bool
     */
    public function validateCredentials(Authenticatable $user, array $credentials)
    {
        $plain = $credentials['password'];

        // Check if password is MD5 (32 characters)
        if (strlen($user->getAuthPassword()) === 32) {
            return md5($plain) === $user->getAuthPassword();
        }

        // Otherwise use default bcrypt validation
        return $this->hasher->check($plain, $user->getAuthPassword());
    }
}
