<?php

namespace View;

class Readtime
{
    /**
     * Liste des temps de lecture : un lien par durée, avec le nombre d'articles
     * @param array $readtime_a [['readtime_art' => ..., 'nb' => ...], ...]
     * @param int $current temps de lecture sélectionné (0 = aucun)
     */
    public static function readtime_list(array $readtime_a, int $current): string
    {
        $links = '';
        foreach ($readtime_a as $rt) {
            $min = (int) $rt['readtime_art'];
            $nb = (int) $rt['nb'];
            $class = ($min === $current) ? 'btn-primary' : 'btn-outline-secondary';
            $links .= "<a href=\"?page=readtime&minutes=$min\" class=\"btn btn-sm $class m-1\">$min min <span class=\"badge bg-light text-dark\">$nb</span></a>";
        }

        return <<<HTML
            <h2 class="news-title">Articles par temps de lecture</h2>
            <p>Choisissez une durée pour voir tous les articles correspondants.</p>
            <div class="mb-4">$links</div>
        HTML;
    }

    /**
     * Tableau des articles d'un temps de lecture
     * @param array $article_a articles (id_art, title_art, date_art)
     * @param int $minutes temps de lecture choisi (0 = rien à afficher)
     */
    public static function article_list(array $article_a, int $minutes): string
    {
        if ($minutes === 0) {
            return '';
        }
        if (!$article_a) {
            return '<p class="alert alert-info">Aucun article pour ce temps de lecture.</p>';
        }

        $count = count($article_a);
        $rows = '';
        foreach ($article_a as $art) {
            $rows .= self::article_row($art);
        }

        return <<<HTML
            <h3>$minutes min de lecture : $count article(s)</h3>
            <table class="table table-striped">
                <thead><tr><th>Date</th><th>Titre</th></tr></thead>
                <tbody>$rows</tbody>
            </table>
        HTML;
    }

    /**
     * Une ligne du tableau : date + titre cliquable
     */
    private static function article_row(array $art): string
    {
        $id = (int) $art['id_art'];
        $title = htmlspecialchars($art['title_art']);
        $date = date('d/m/Y', strtotime($art['date_art']));

        return "<tr><td>$date</td><td><a href=\"?page=article&article_id=$id\">$title</a></td></tr>";
    }
}