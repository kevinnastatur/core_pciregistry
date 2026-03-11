<?php

use Illuminate\Support\Facades\Route;

if (! function_exists('prepare_main_menu')) {
    function prepare_main_menu() {
        $reservedKeywords = [
          '.index', '.create-sub', '.create', '.dokumen',
          '.position-sub', '.position', '.meta-sub',
          '.edit-sub', '.sub-menu', '.edit', '.show',
          '.detail', '.view', '.meta',
        ];

        $main_menu = collect(config('main-menu.menu'));
        $currentRoute = str_replace_multiple($reservedKeywords, '', Route::currentRouteName() ?? '');

        $main_menu->transform(function ($menu) use ($currentRoute, $reservedKeywords) {
            if ($menu['type'] === 'menu') {
                if (empty($menu['children'])) {
                    $menu['active'] = str_replace_multiple($reservedKeywords, '', $menu['route']) === $currentRoute;
                } else {
                    $child = collect($menu['children'])->map(function ($item) use ($reservedKeywords, $currentRoute) {
                        $item['route'] = str_replace_multiple($reservedKeywords, '', $item['route']);
                        $item['check'] = is_array($item['route'])
                            ? in_array($currentRoute, $item['route'])
                            : false;
                        return $item;
                    });

                    $exist = $child->where('check', true)->first()
                          ?? $child->where('route', $currentRoute)->first();

                    if ($exist) {
                        $menu['active'] = true;
                        $menu['open'] = true;
                        $menu['children'] = collect($menu['children'])->transform(function ($submenu) use ($currentRoute, $reservedKeywords) {
                            if ($submenu['type'] === 'menu') {
                                if (is_array($submenu['route'])) {
                                    $route = str_replace_multiple($reservedKeywords, '', $submenu['route']);
                                    $submenu['active'] = in_array($currentRoute, $route);
                                    $submenu['open'] = in_array($currentRoute, $route);
                                } else {
                                    $submenu['active'] = str_replace_multiple($reservedKeywords, '', $submenu['route']) === $currentRoute;
                                    $submenu['open'] = str_replace_multiple($reservedKeywords, '', $submenu['route']) === $currentRoute;
                                }
                            }

                            if (!empty($submenu['children'])) {
                                $submenu['children'] = collect($submenu['children'])->transform(function ($subsubmenu) use ($currentRoute, $reservedKeywords) {
                                    if ($subsubmenu['type'] === 'menu') {
                                        $subsubmenu['active'] = str_replace_multiple($reservedKeywords, '', $subsubmenu['route']) === $currentRoute;
                                        $subsubmenu['open'] = str_replace_multiple($reservedKeywords, '', $subsubmenu['route']) === $currentRoute;
                                    }
                                    return $subsubmenu;
                                });
                            }

                            return $submenu;
                        });
                    }
                }
            }
            return $menu;
        });

        return $main_menu;
    }
}

if (! function_exists('str_replace_multiple')) {
    function str_replace_multiple(array $search, string $replace, $string) {
        if (is_array($string)) {
            return array_map(fn ($s) => str_replace_multiple($search, $replace, $s), $string);
        }
        foreach ($search as $term) {
            $string = str_replace($term, $replace, $string);
        }
        return $string;
    }
}

if (! function_exists('response_json')) {
    function response_json(bool $success = false, $error = null, string $message = '', $data = null, array $misc = [])
    {
        $response = collect([
            'success' => $success,
            'error' => $error,
            'message' => $message,
            'data' => $data,
        ])->merge($misc);

        return response()->json($response);
    }
}

if (! function_exists('format_money')) {
    function format_money($value = 0, bool $showZero = true)
    {
        if ($showZero) {
            return number_format($value, 0, ',', '.');
        }
        return $value > 0 ? number_format($value, 0, ',', '.') : null;
    }
}

if (! function_exists('encryptID')) {
    /**
     * Encrypt an ID using Laravel's built-in encryption (uses APP_KEY).
     * Refactored: No hardcoded keys — uses APP_KEY from .env
     */
    function encryptID($id): string
    {
        return base64_encode(\Illuminate\Support\Facades\Crypt::encryptString((string) $id));
    }
}

if (! function_exists('decryptID')) {
    /**
     * Decrypt an ID using Laravel's built-in encryption (uses APP_KEY).
     * Refactored: No hardcoded keys — uses APP_KEY from .env
     */
    function decryptID($id): string
    {
        return \Illuminate\Support\Facades\Crypt::decryptString(base64_decode($id));
    }
}

if (! function_exists('hasAccess')) {
    function hasAccess($access, array $userAccess = []): bool
    {
        if (is_array($access)) {
            foreach ($access as $menuAccess) {
                if (in_array($menuAccess, $userAccess)) {
                    return true;
                }
            }
            return false;
        }
        return $access === true || in_array($access, $userAccess);
    }
}
