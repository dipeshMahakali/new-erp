<?php

namespace App\Helpers;

use Illuminate\Support\Facades\Auth;

class MenuHelper
{
    /**
     * Check if user can view menu (recursive for submenus)
     */
    public static function canView($menu): bool
    {
        // Check parent permission
        if (isset($menu->permission) && Auth::user()->can($menu->permission)) {
            return true;
        }

        // Check submenu permission recursively
        if (isset($menu->submenu)) {
            foreach ($menu->submenu as $child) {
                if (self::canView($child)) {
                    return true;
                }
            }
        }

        return false;
    }

    public static function isActive($menu, $currentRouteName): bool
    {
        if (isset($menu->slug) && $menu->slug === $currentRouteName) {
            return true;
        }

        if (isset($menu->submenu)) {
            foreach ($menu->submenu as $child) {
                if (self::isActive($child, $currentRouteName)) {
                    return true;
                }
            }
        }

        return false;
    }
}
