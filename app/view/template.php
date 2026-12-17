<?php

namespace View;

use Config\App;

class Template
{
        /**
     * Haut de chaque page : <head>, header, menu
     * @param array $menu_a liste des entrées du menu [libellé, page, sous-page]
     * @param bool $include_vuejs_b true = charger les scripts Vue.js
     * @param string $user_name nom de l'utilisateur connecté ('' = non identifié)
     * @param array $option_a options de présentation ['color' => ..., 'border' => ..., 'text' => ...]
     */
    public static function head(array $menu_a = [], bool $include_vuejs_b = false, string $user_name = '', array $option_a = []): string
    {
        $body_class = self::body_class($option_a);
        $vuejs = $include_vuejs_b ? self::vuejs_scripts() : '';
        $menu = self::menu($menu_a);
        $user_box = self::user_box($user_name);

        return <<<HTML
            <!DOCTYPE html>
            <html lang="fr">
            <head>
                <meta charset="UTF-8">
                <meta name="viewport" content="width=device-width, initial-scale=1">
                <title>WebISFCE Info</title>
                <link rel="stylesheet" href="./vendor/bootstrap/bootstrap.min.css">
                <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">
                <link rel="stylesheet" href="./assets/css/main.css">
                <link rel="icon" href="./assets/media/press16x16.ico" type="image/x-icon">
                $vuejs
            </head>
            <body class="$body_class">
            <div class="top-info">
                <div class="container">Toute l'actualité, en toute simplicité</div>
            </div>
            <header class="site-header">
                <div class="container d-flex justify-content-between align-items-center">
                    <a href="?page=home" class="logo text-white text-decoration-none fs-2 fw-bold">WebISFCE Info</a>
                    <div class="text-white">$user_box</div>
                </div>
            </header>
            $menu
            <main class="container mt-4">
        HTML;
    }

        /**
     * Classes CSS du <body> selon les options, ex. "opt-color-cyan opt-border-thin opt-text-blue"
     */
    private static function body_class(array $option_a): string
    {
        if (!$option_a) {
            return '';
        }
        return htmlspecialchars("opt-color-{$option_a['color']} opt-border-{$option_a['border']} opt-text-{$option_a['text']}");
    }

        /**
     * Zone utilisateur du header : non identifié + bouton, ou bonjour + déconnexion
     */
    private static function user_box(string $user_name): string
    {
        if ($user_name === '') {
            return '<span class="me-3">Utilisateur non identifié</span>'
                . '<a href="?page=login" class="btn btn-outline-light">Se connecter</a>';
        }
        $user_name = htmlspecialchars($user_name);
        return "<span class=\"me-3\">Bonjour, <strong>$user_name</strong></span>"
            . '<a href="?page=login&action=logout" class="btn btn-outline-light">Déconnexion</a>';
    }

    /**
     * Barre de navigation, construite à partir des données du menu
     */
    private static function menu(array $menu_a): string
    {
        $links = '';
        foreach ($menu_a as $item) {
            $label = htmlspecialchars($item[0]);
            $href = '?page=' . urlencode($item[1]);
            if (!empty($item[2])) {
                $href .= '&subpage=' . urlencode($item[2]);
            }
            $links .= "<a href=\"$href\">$label</a>";
        }

        return <<<HTML
            <nav class="main-nav py-2">
                <div class="container">$links</div>
            </nav>
        HTML;
    }

    /**
     * Scripts Vue.js (utilisés seulement par la page "counter" du framework)
     */
    private static function vuejs_scripts(): string
    {
        return <<<HTML
            <script src="./assets/js/counter.js"></script>
            <script type="importmap">{ "imports": { "vue": "./vendor/vuejs/vue.esm-browser.js" } }</script>
            <script type="module" src="./assets/components/app.js"></script>
        HTML;
    }

    /**
     * Bas de chaque page : footer
     */
    public static function foot(): string
    {
        $version = App::AWEBWIZ_VERSION;

        return <<<HTML
            </main>
            <footer class="text-light pt-4 pb-3 mt-5">
                <div class="container">
                    <div class="row">
                        <div class="col-md-6">
                            <h5 class="footer-title">WebISFCE Info</h5>
                            <p>Site de presse réalisé dans le cadre du cours 4IPW3 (ISFCE).</p>
                        </div>
                        <div class="col-md-6 fs-4 text-md-end">
                            <a href="#" class="text-light me-3" aria-label="Facebook"><i class="bi bi-facebook"></i></a>
                            <a href="#" class="text-light me-3" aria-label="X"><i class="bi bi-twitter-x"></i></a>
                            <a href="#" class="text-light" aria-label="Instagram"><i class="bi bi-instagram"></i></a>
                        </div>
                    </div>
                    <hr class="border-light">
                    <div class="text-center small">
                        © 2026 WebISFCE Info · Réalisé avec le framework AWebWiz version $version
                    </div>
                </div>
            </footer>
            </body>
            </html>
        HTML;
    }
}