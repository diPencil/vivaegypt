<?php

namespace Cms\Themes\Theme4\Src\Services;
use App\Facades\Theme;
use Illuminate\Support\Facades\Cache;

class Theme4Service
{
    /**
     * Get theme-specific settings
     */
    public function getSettings()
    {
        return Cache::remember('theme4_settings', 3600, function () {
            return [
                'colors' => [
                    'primary' => '#3490dc',
                    'secondary' => '#38c172',
                    'dark' => '#343a40',
                    'light' => '#f8f9fa'
                ],
                'fonts' => [
                    'primary' => "'Arial', sans-serif",
                    'secondary' => "'Helvetica', sans-serif"
                ],
                'layout' => [
                    'container_width' => '1200px',
                    'sidebar_width' => '300px'
                ]
            ];
        });
    }

    /**
     * Get theme assets
     */
    public function getAssets()
    {
        return [
            'css' => [
                Theme::asset('css/theme.css'),
                Theme::asset('css/custom.css')
            ],
            'js' => [
                Theme::asset('js/theme.js'),
                Theme::asset('js/custom.js')
            ]
        ];
    }

    /**
     * Get navigation menu
     */
    public function getNavigation()
    {
        return [
            [
                'label' => 'Home',
                'url' => '/',
                'icon' => 'fas fa-home'
            ]
        ];
    }

    /**
     * Get footer widgets
     */
    public function getFooterWidgets()
    {
        return [
            'about' => [
                'title' => 'About VivaEgyptTravel',
                'content' => 'VivaEgyptTravel is your premier tour experience platform, offering memorable tours and professional tour guides.'
            ],
            'quick_links' => [
                'title' => 'Quick Links',
                'items' => [
                    ['label' => 'Home', 'url' => '/'],
                ]
            ],
            'contact' => [
                'title' => 'Contact Us',
                'address' => '123 Travel Street, Adventure City',
                'phone' => '+1 234 567 8901',
                'email' => 'info@vivaegypttravel.com'
            ]
        ];
    }

    /**
     * Get social media links
     */
    public function getSocialLinks()
    {
        return Cache::remember('theme1_social_links', 3600, function () {
            return getContent('social_links.element') ?? [
                ['platform' => 'facebook', 'url' => 'https://www.facebook.com/VivaEgyptTravelExcursions', 'icon' => 'fab fa-facebook'],
                ['platform' => 'twitter', 'url' => 'https://x.com/VivaEgyptTravel', 'icon' => 'fab fa-twitter'],
                ['platform' => 'instagram', 'url' => 'https://www.instagram.com/vivaegypttravel/', 'icon' => 'fab fa-instagram'],
                ['platform' => 'youtube', 'url' => 'https://www.youtube.com/@vivaegypttravel8857', 'icon' => 'fab fa-youtube']
            ];
        });
    }
}
