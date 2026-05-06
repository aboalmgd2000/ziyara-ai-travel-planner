<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
        require_once app_path('helpers.php');
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        //
    }

    /**
     * Helper function to format price globally
     */
    public static function format_price($amount) 
    {
        $currency = session('currency', 'USD');
        
        $rates = [
            'USD' => 1,
            'EUR' => 0.92,
            'EGP' => 48.50,
            'SAR' => 3.75,
        ];

        $symbols = [
            'USD' => '$',
            'EUR' => '€',
            'EGP' => 'EGP ',
            'SAR' => 'SAR ',
        ];

        $converted = $amount * ($rates[$currency] ?? 1);
        $symbol = $symbols[$currency] ?? '$';

        return $symbol . number_format($converted, 2);
    }
}