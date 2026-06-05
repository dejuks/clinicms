<?php

use Illuminate\Support\Facades\Request;

if (!function_exists('isActiveRoute')) {

    function isActiveRoute($routeName)
    {
        return Request::routeIs($routeName) ? 'active' : '';
    }

}
