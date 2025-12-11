<?php

use Illuminate\Support\Facades\Request;

if (!function_exists('generate_breadcrumbs')) {
    function generate_breadcrumbs()
    {
        $segments = Request::segments();
        $breadcrumbs = [];

        // Always add Home
        $breadcrumbs[] = [
            'name' => 'Home',
            'url'  => url('/')
        ];

        $url = '';
        foreach ($segments as $index => $segment) {
            $url .= '/' . $segment;
            $breadcrumbs[] = [
                'name' => ucfirst(str_replace('-', ' ', $segment)),
                'url'  => $index < count($segments) - 1 ? url($url) : '' // last item = active
            ];
        }

        return $breadcrumbs;
    }
}
