<?php

namespace App\Auth;

use Illuminate\Auth\EloquentUserProvider;

class DossierUserProvider extends EloquentUserProvider
{
    public function retrieveByCredentials(array $credentials)
    {
        if (isset($credentials['email'])) {
            $credentials['Mail'] = $credentials['email'];
            unset($credentials['email']);
        }

        return parent::retrieveByCredentials($credentials);
    }
}
