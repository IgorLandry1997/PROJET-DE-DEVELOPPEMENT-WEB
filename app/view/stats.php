<?php

namespace View;

class Stats
{
    /**
     * Titre de la page
     */
    public static function title(): string
    {
        return '<h2 class="news-title">Statistiques</h2>';
    }

    /**
     * Message pour un visiteur qui n'est pas administrateur
     */
    public static function forbidden(): string
    {
        return <<<HTML
            <h2 class="news-title">Statistiques</h2>
            <p class="alert alert-warning">Cette page est réservée à l'administrateur.</p>
        HTML;
    }

    /**
     * Statistique simple : articles consultés pendant la session
     * @param array $viewed_a articles (id_art, title_art, views)
     */
    public static function viewed_table(array $viewed_a): string
    {
        if (!$viewed_a) {
            return '<h3>Articles consultés pendant la session</h3><p>Aucun article consulté pour l\'instant.</p>';
        }

        $rows = '';
        $total = 0;
        foreach ($viewed_a as $art) {
            $id = (int) $art['id_art'];
            $title = htmlspecialchars($art['title_art']);
            $views = (int) $art['views'];
            $total += $views;
            $rows .= "<tr><td><a href=\"?page=article&article_id=$id\">$title</a></td><td class=\"text-end\">$views</td></tr>";
        }

        return <<<HTML
            <h3>Articles consultés pendant la session</h3>
            <table class="table table-striped">
                <thead><tr><th>Article</th><th class="text-end">Consultations</th></tr></thead>
                <tbody>$rows</tbody>
                <tfoot><tr><th>Total</th><th class="text-end">$total</th></tr></tfoot>
            </table>
        HTML;
    }

    /**
     * Statistique avancée : tranches de temps de lecture par catégorie
     * @param array $category_a lignes (name_cat, short_nb, medium_nb, long_nb, total_nb)
     * @param int $short_max limite de la tranche « court » (minutes)
     * @param int $medium_max limite de la tranche « moyen » (minutes)
     */
    public static function readtime_table(array $category_a, int $short_max, int $medium_max): string
    {
        $rows = '';
        foreach ($category_a as $cat) {
            $name = htmlspecialchars($cat['name_cat']);
            $rows .= "<tr><td>$name</td><td class=\"text-end\">{$cat['short_nb']}</td>"
                . "<td class=\"text-end\">{$cat['medium_nb']}</td><td class=\"text-end\">{$cat['long_nb']}</td>"
                . "<td class=\"text-end\"><strong>{$cat['total_nb']}</strong></td></tr>";
        }
        $medium_min = $short_max + 1;
        $long_min = $medium_max + 1;

        return <<<HTML
            <h3 class="mt-4">Temps de lecture par catégorie (10 catégories les plus fournies)</h3>
            <table class="table table-striped">
                <thead><tr>
                    <th>Catégorie</th>
                    <th class="text-end">Court (≤ $short_max min)</th>
                    <th class="text-end">Moyen ($medium_min à $medium_max min)</th>
                    <th class="text-end">Long (≥ $long_min min)</th>
                    <th class="text-end">Total</th>
                </tr></thead>
                <tbody>$rows</tbody>
            </table>
        HTML;
    }
}