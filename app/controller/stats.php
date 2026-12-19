<?php

namespace Controller;

class Stats
{
    public static function main(): string
    {
        // accès réservé à l'administrateur (rôle renvoyé par l'API de connexion)
        if (!self::is_admin()) {
            return \Helper::view([
                Layout::head(),
                \View\Stats::forbidden(),
                \View\Template::foot(),
            ]);
        }

        // model
        $viewed_a = \Model\Stats::get_viewed_articles($_SESSION['views'] ?? []);
        $category_a = \Model\Stats::get_readtime_by_category(10);

        // view
        return \Helper::view([
            Layout::head(),
            \View\Stats::title(),
            \View\Stats::viewed_table($viewed_a),
            \View\Stats::readtime_table($category_a, \Model\Stats::SHORT_MAX, \Model\Stats::MEDIUM_MAX),
            \View\Template::foot(),
        ]);
    }

    /**
     * L'utilisateur connecté est-il administrateur ?
     */
    public static function is_admin(): bool
    {
        return ($_SESSION['user']['role'] ?? '') === 'admin';
    }

    /**
     * Compte une consultation d'article dans la session (appelé par Controller\Article)
     */
    public static function record_view(int $id): void
    {
        $_SESSION['views'] = \Model\Stats::count_view($_SESSION['views'] ?? [], $id);
    }
}