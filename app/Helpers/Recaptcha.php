<?php

namespace App\Helpers;

use Illuminate\Support\Facades\Http;

class ReCaptcha
{
    public static function validate($token)
    {
        $secret = config('services.recaptcha.secret');

        $response = Http::asForm()->post('https://www.google.com/recaptcha/api/siteverify', [
            'secret'   => $secret,
            'response' => $token,
        ]);

        $result = $response->json();

        return $result['success'] ?? false;
    }
}
