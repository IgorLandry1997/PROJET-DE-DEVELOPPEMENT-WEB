<?php

namespace Controller;

class Favorite
{
    private const COOKIE_PREFIX = 'favorites_';
    private const COOKIE_DAYS = 30;

    public static function main(): string
    {
        // favoris réservés aux utilisateurs identifiés (réponse du professeur, 17/12/2026)
        if (!self::is_allowed()) {
            return \Helper::view([
                Layout::head(),
                \View\Favorite::login_required(),
                \View\Template::foot(),
            ]);
        }

        // input : action sur un favori (formulaire POST de la page Favoris)
        $fav_a = self::read_cookie();
        $action = $_POST['fav_action'] ?? '';
        $id = (int) ($_POST['article_id'] ?? 0);

        if ($action !== '' && $id > 0) {
            $fav_a = self::apply_action($fav_a, $action, $id);
            self::save_cookie($fav_a);
        }

        // model
        $article_a = \Model\Favorite::get_articles($fav_a);

        // view
        return \Helper::view([
            Layout::head(),
            \View\Favorite::table($article_a),
            \View\Template::foot(),
        ]);
    }

    /**
     * Applique l'action demandée : retirer, note +1, note -1
     */
    private static function apply_action(array $fav_a, string $action, int $id): array
    {
        return match ($action) {
            'remove' => \Model\Favorite::remove($fav_a, $id),
            'plus'   => \Model\Favorite::rate($fav_a, $id, 1),
            'minus'  => \Model\Favorite::rate($fav_a, $id, -1),
            default  => $fav_a,
        };
    }

    /**
     * Les favoris sont-ils autorisés ? Oui seulement si un utilisateur est identifié
     */
    public static function is_allowed(): bool
    {
        return isset($_SESSION['user']['name']);
    }

    /**
     * Nom du cookie propre à l'utilisateur connecté, ex. "favorites_Mercator"
     */
    private static function cookie_name(): string
    {
        $name = preg_replace('/[^A-Za-z0-9_]/', '_', $_SESSION['user']['name'] ?? '');
        return self::COOKIE_PREFIX . $name;
    }

    /**
     * Lit les favoris de l'utilisateur connecté : JSON {"id": note, ...} -> tableau PHP nettoyé
     */
    public static function read_cookie(): array
    {
        if (!self::is_allowed()) {
            return [];
        }
        $fav_a = json_decode($_COOKIE[self::cookie_name()] ?? '{}', true);
        return is_array($fav_a) ? \Model\Favorite::clean($fav_a) : [];
    }

    /**
     * Enregistre les favoris de l'utilisateur connecté, pour 30 jours
     */
    public static function save_cookie(array $fav_a): void
    {
        if (!self::is_allowed()) {
            return;
        }
        $json = json_encode($fav_a, JSON_FORCE_OBJECT);
        setcookie(self::cookie_name(), $json, time() + self::COOKIE_DAYS * 24 * 3600);
    }
}