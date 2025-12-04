<?php

use Illuminate\Support\Facades\Facade;
use Illuminate\Support\ServiceProvider;

return [

    'email' => env('MAIL_FROM_ADDRESS', ''),

    'stripe_publish_key' => env('STRIPE_PUBLISHABLE_KEY', ''),

    'stripe_secret_key' => env('STRIPE_SECRET_KEY', ''),

    'TWILIO_SID' => env('TWILIO_SID'),

    'TWILIO_AUTH_TOKEN' => env('TWILIO_AUTH_TOKEN'),

    'TWILIO_NUMBER' => env('TWILIO_NUMBER'),

    'base_url' => env('BASE_URL', 'http://localhost'),

    'redirect_url_google' => env('REDIRECT_URL_GOOGLE', 'http://localhost:8000/auth/google/callback'),

    'redirect_url_facebook' => env('REDIRECT_URL_FB', 'http://localhost:8000/auth/facebook/callback'),

    'providers' => ServiceProvider::defaultProviders()->merge([
        /*

         * Laravel Framework Service Providers...

         */

        Mews\Captcha\CaptchaServiceProvider::class,

        Laravel\Socialite\SocialiteServiceProvider::class,

        /*

         * Package Service Providers...

         */

        /*

         * Application Service Providers...

         */

        App\Providers\AppServiceProvider::class,

        App\Providers\AuthServiceProvider::class,

        // App\Providers\BroadcastServiceProvider::class,

        App\Providers\EventServiceProvider::class,

        App\Providers\RouteServiceProvider::class,
    ])->toArray(),

    'aliases' => Facade::defaultAliases()->merge([

        // ...

        'Captcha' => Mews\Captcha\Facades\Captcha::class,

        'Socialite' => Laravel\Socialite\Facades\Socialite::class,

        'ExchangeRateHelper' => App\Helpers\ExchangeRateHelper::class,

    ])->toArray(),

];
