<?php

return [

    'google' => [

        'client_id' => env('GOOGLE_ID'),

        'client_secret' => env('GOOGLE_SECRET'),

        'redirect' => config('app.redirect_url_google', 'https://sumo.tgastaging.com/auth/google/callback'),

        // 'redirect' => 'http://localhost:8000/auth/google/callback',

    ],

    'facebook' => [

        'client_id' => env('FACEBOOK_ID'),

        'client_secret' => env('FACEBOOK_SECRET'),

        // 'redirect' => config('app.redirect_url_facebook','https://sumo.tgastaging.com/auth/facebook/callback'),

        'redirect' => 'http://localhost:8000/auth/facebook/callback',

    ],

    'stripe' => [
        'secret' => env('STRIPE_SECRET_KEY'),
    ],

    'mailgun' => [
        'domain' => env('MAILGUN_DOMAIN'),
        'secret' => env('MAILGUN_SECRET'),
        'endpoint' => env('MAILGUN_ENDPOINT', 'api.mailgun.net'),
        'scheme' => 'https',
    ],

];
