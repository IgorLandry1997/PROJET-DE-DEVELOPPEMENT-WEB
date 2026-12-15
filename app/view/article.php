<?php

namespace View;

class Article
{
    /**
     * Page complète d'un article
     * @param array $art article venant du Model (avec name_cat et name_rep)
     */
    public static function detail(array $art): string
    {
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
                    <p class="article-lead">$hook</p>
                    <div class="article-content">$content</div>
                    <p><a href="?page=home">← Retour à l'accueil</a></p>
                </div>
            </article>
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