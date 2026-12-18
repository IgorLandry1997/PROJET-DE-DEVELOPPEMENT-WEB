<?php

namespace View;

class Article
{
    /**
     * @param bool $is_fav_b true si l'article est déjà dans les favoris
     * @param bool $logged_b true si un utilisateur est identifié
     */

    public static function detail(array $art, bool $is_fav_b = false, bool $logged_b = false): string
    {
        $fav_button = self::fav_button((int) $art['id_art'], $is_fav_b, $logged_b);
        
        $title    = htmlspecialchars($art['title_art']);
        $hook     = htmlspecialchars(trim(preg_replace('/\s+/', ' ', $art['hook_art'])));
        $category = htmlspecialchars($art['name_cat']);
        $reporter = htmlspecialchars($art['name_rep'] ?? 'Rédaction');
        $date     = date('d/m/Y', strtotime($art['date_art']));
        $readtime = (int) $art['readtime_art'];
        $image    = self::image($art['image_art'] ?? '');
        $content  = $art['content_art'];   // HTML fourni par la base du professeur

        return <<<HTML
            <article class="row">
                <div class="col-lg-8">
                    <p class="text-primary fw-bold">Catégorie : $category</p>
                    <h1 class="article-title">$title</h1>
                    <p class="article-meta">$date · Par <strong>$reporter</strong> · $readtime min de lecture</p>
                    $image
                    $fav_button
                    <p class="article-lead">$hook</p>
                    <div class="article-content">$content</div>
                    <p><a href="?page=home">← Retour à l'accueil</a></p>
                </div>
            </article>
        HTML;
    }

        /**
     * Bouton favoris : actif si l'article n'est pas encore favori, désactivé sinon
     */
        /**
     * Bouton favoris : invitation à se connecter, actif, ou désactivé si déjà favori
     */
    private static function fav_button(int $id, bool $is_fav_b, bool $logged_b): string
    {
        if (!$logged_b) {
            return '<p class="text-muted"><a href="?page=login">Connectez-vous</a> pour ajouter cet article à vos favoris.</p>';
        }
        if ($is_fav_b) {
            return '<p><button type="button" class="btn btn-secondary" disabled>★ Dans vos favoris</button> '
                . '<a href="?page=favorite" class="ms-2">Voir mes favoris</a></p>';
        }

        return <<<HTML
            <form method="post" action="?page=article&article_id=$id" class="mb-3">
                <button type="submit" name="fav_action" value="add" class="btn btn-primary">☆ Ajouter aux favoris</button>
            </form>
        HTML;
    }

    /**
     * Image d'illustration, ou rien si l'article n'en a pas
     */
    private static function image(string $file): string
    {
        if ($file === '') {
            return '';
        }
        $file = htmlspecialchars($file);
        return "<img src=\"./assets/media/article/$file\" class=\"img-fluid rounded-4 mb-4\" alt=\"\">";
    }

    /**
     * Message si l'article demandé n'existe pas
     */
    public static function not_found(): string
    {
        return <<<HTML
            <p class="alert alert-warning">Cet article n'existe pas.</p>
            <p><a href="?page=home">← Retour à l'accueil</a></p>
        HTML;
    }
}