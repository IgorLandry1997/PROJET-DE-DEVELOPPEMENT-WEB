<?php

namespace Controller;

class Layout
{
    /**
     * Haut de page commun à toutes les pages : menu + utilisateur connecté
     * C'est un Controller, car il lit la superglobale $_SESSION.
     * @param bool $include_vuejs_b true = charger Vue.js (page Compteur)
     */
    public static function head(bool $include_vuejs_b = false): string
    {
        $menu_a = self::filter_menu(\Model\Template::get_menu());
        
        $user_name = $_SESSION['user']['name'] ?? '';
        $option_a = $_SESSION['options'] ?? \Model\Options::DEFAULTS;

        return \View\Template::head($menu_a, $include_vuejs_b, $user_name, $option_a);
    }

        /**
     * Retire du menu le lien « Statistiques » si l'utilisateur n'est pas administrateur
     */
    private static function filter_menu(array $menu_a): array
    {
        if (Stats::is_admin()) {
            return $menu_a;
        }
        return array_values(array_filter($menu_a, fn($item) => $item[1] !== 'stats'));
    }

    /**
     * Si quelqu'un tape ?page=layout, on affiche simplement l'accueil
     */
    public static function main(): string
    {
        return Home::main();
    }
}