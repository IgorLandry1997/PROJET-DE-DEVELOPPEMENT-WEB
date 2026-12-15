<?php

namespace View;

class Static_content
{
    /**
     * Affiche une page statique
     * @param string $title titre de la page
     * @param string $html contenu HTML (écrit par nous dans la base)
     */
    public static function page(string $title, string $html): string
    {
        $title = htmlspecialchars($title);

        return <<<HTML
            <article class="static-page">
                <h2 class="news-title">$title</h2>
                $html
            </article>
        HTML;
    }

    /**
     * Message si la page demandée n'existe pas
     */
    public static function not_found(): string
    {
        return <<<HTML
            <p class="alert alert-warning">Cette page n'existe pas.</p>
        HTML;
    }
}