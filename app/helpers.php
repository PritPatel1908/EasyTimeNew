<?php

if (!function_exists('isActiveRoute')) {
    /**
     * Check if current route matches the given route pattern
     *
     * @param string $route
     * @param string $class
     * @return string
     */
    function isActiveRoute($route, $class = 'active')
    {
        return request()->routeIs($route) ? $class : '';
    }
}

if (!function_exists('isActiveUrl')) {
    /**
     * Check if current URL matches the given URL
     *
     * @param string $url
     * @param string $class
     * @return string
     */
    function isActiveUrl($url, $class = 'active')
    {
        return request()->is($url) ? $class : '';
    }
}

if (!function_exists('isActivePattern')) {
    /**
     * Check if current URL matches the given pattern
     *
     * @param string $pattern
     * @param string $class
     * @return string
     */
    function isActivePattern($pattern, $class = 'active')
    {
        return request()->is($pattern) ? $class : '';
    }
}
