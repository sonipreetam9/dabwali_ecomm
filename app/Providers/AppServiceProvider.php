<?php

namespace App\Providers;

use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        Paginator::useBootstrapFive();

        $company = [
            'name'           => 'Asees Natural Agro',
            'short_name'     => 'Asees Agro',
            'tagline'        => 'Pure • Organic • Ayurvedic',
            'slogan'         => 'For a Healthier Life',
            'intro_line'     => 'We offer traditional organic and Ayurvedic products.',
            'logo'           => 'assets/images/asees-logo.png', // Apna logo public/assets/images/ mein rakhein

            // Contact & WhatsApp
            'mobile'         => '6239945219',
            'mobile_display' => '+91 62399 45219',
            'whatsapp'       => '916239945219',
            'email'          => 'info@aseesnaturalagro.com',

            // Office & Branch Addresses
            'office_address' => 'Village Odhan, District Sirsa, Haryana',
            'branch_address' => 'Village Gatwali, District Bathinda, Punjab',

            // Manufacturing, Marketing & FSSAI
            'manufactured_by'=> 'Asees Agro',
            'marketed_by'    => 'Asees Agro',
            'fssai_no'       => '20825019000129',

            // Google Map Embed & Direct Links (Contact Page ke liye)
            'office_map_embed' => 'https://maps.google.com/maps?q=Village+Odhan,+District+Sirsa,+Haryana&t=&z=13&ie=UTF8&iwloc=&output=embed',
            'office_map_link'  => 'https://www.google.com/maps/search/?api=1&query=Village+Odhan,+District+Sirsa,+Haryana',
            'branch_map_embed' => 'https://maps.google.com/maps?q=Village+Gatwali,+District+Bathinda,+Punjab&t=&z=13&ie=UTF8&iwloc=&output=embed',
            'branch_map_link'  => 'https://www.google.com/maps/search/?api=1&query=Village+Gatwali,+District+Bathinda,+Punjab',
        ];

        // Sabhi Blade views mein $company global variable available hoga
        View::share('company', $company);

        // CartController aur existing config('shop.*') calls ke liye sync
        config([
            'shop.name'            => $company['name'],
            'shop.tagline'         => $company['tagline'],
            'shop.whatsapp_number' => $company['whatsapp'],
            'shop.phone_display'   => $company['mobile_display'],
            'shop.email'           => $company['email'],
            'shop.address'         => $company['office_address'],
        ]);
    }
}
