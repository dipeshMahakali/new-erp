<?php

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Str;
use Carbon\Carbon;

/**
 * ------------------------------------------------------------
 * Company & Financial Year Helpers
 * ------------------------------------------------------------
 */

if (!function_exists('company_id')) {
    function company_id() {
        return app()->bound('company_id') ? app('company_id') : session('company_id');
    }
}

if (!function_exists('financial_year_id')) {
    function financial_year_id() {
        return app()->bound('financial_year_id') ? app('financial_year_id') : session('financial_year_id');
    }
}

if (!function_exists('company_name')) {
    function company_name() {
        return app()->bound('company_name') ? app('company_name') : session('company_name');
    }
}

if (!function_exists('financial_year_name')) {
    function financial_year_name() {
        return app()->bound('financial_year_name') ? app('financial_year_name') : session('financial_year_name');
    }
}

if (!function_exists('financial_year_start')) {
    function financial_year_start() {
        return app()->bound('financial_year_start') ? app('financial_year_start') : session('financial_year_start');
    }
}

if (!function_exists('financial_year_end')) {
    function financial_year_end() {
        return app()->bound('financial_year_end') ? app('financial_year_end') : session('financial_year_end');
    }
}

if (!function_exists('company_state_id')) {
    function company_state_id() {
        return app()->bound('company_state_id') ? app('company_state_id') : session('company_state_id');
    }
}

if (!function_exists('company_uuid')) {
    function company_uuid() {
        return app()->bound('company_uuid') ? app('company_uuid') : session('company_uuid');
    }
}

/**
 * ------------------------------------------------------------
 * Auth & User Helpers
 * ------------------------------------------------------------
 */
if (!function_exists('current_user')) {
    function current_user() {
        return Auth::user();
    }
}

if (!function_exists('current_user_id')) {
    function current_user_id() {
        return Auth::id();
    }
}

/**
 * ------------------------------------------------------------
 * Route / URL Helpers
 * ------------------------------------------------------------
 */
if (!function_exists('is_route')) {
    function is_route($name) {
        return Route::currentRouteName() === $name;
    }
}

if (!function_exists('is_route_prefix')) {
    function is_route_prefix($prefix) {
        return Str::startsWith(Route::currentRouteName(), $prefix);
    }
}

/**
 * ------------------------------------------------------------
 * Number / Currency / Date Helpers
 * ------------------------------------------------------------
 */
if (!function_exists('format_currency')) {
    function format_currency($amount, $symbol = '₹') {
        return $symbol . number_format($amount, 2);
    }
}

if (!function_exists('format_number')) {
    function format_number($number, $decimals = 2) {
        return number_format($number, $decimals);
    }
}

if (!function_exists('format_date')) {
    function format_date($date, $format = 'd-m-Y') {
        return $date ? Carbon::parse($date)->format($format) : null;
    }
}

if (!function_exists('format_datetime')) {
    function format_datetime($date, $format = 'd-m-Y H:i:s') {
        return $date ? Carbon::parse($date)->format($format) : null;
    }
}

/**
 * ------------------------------------------------------------
 * Permission / Access Helpers
 * ------------------------------------------------------------
 */
if (!function_exists('has_permission')) {
    function has_permission($permission) {
        $user = current_user();
        return $user && $user->can($permission);
    }
}

/**
 * ------------------------------------------------------------
 * Misc / Utility Helpers
 * ------------------------------------------------------------
 */
if (!function_exists('uuid')) {
    function uuid() {
        return (string) Str::uuid();
    }
}

if (!function_exists('asset_url')) {
    function asset_url($path) {
        return URL::asset($path);
    }
}

if (!function_exists('is_ajax')) {
    function is_ajax($request) {
        return $request->ajax() || $request->wantsJson();
    }
}
