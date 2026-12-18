<?php

namespace View;

class Favorite
{
    /**
     * Page Favoris : nombre total + tableau, ou message si aucun favori
     * @param array $article_a articles favoris (id_art, title_art, date_art, rating)
     */
    public static function table(array $article_a): string
    {
        $count = count($article_a);
        if ($count === 0) {
            return <<<HTML
                <h2 class="news-title">Mes favoris</h2>
                <p class="alert alert-info">Vous n'avez encore aucun article favori. Ajoutez-en depuis la page d'un article.</p>
            HTML;
        }

        $rows = '';
        foreach ($article_a as $art) {
            $rows .= self::row($art);
        }

        return <<<HTML
            <h2 class="news-title">Mes favoris</h2>
            <p>Nombre total d'articles favoris : <strong>$count</strong></p>
            <table class="table table-striped align-middle">
                <thead><tr><th>Date</th><th>Titre</th><th>Note</th><th></th></tr></thead>
                <tbody>$rows</tbody>
            </table>
        HTML;
    }


        /**
     * Message pour un visiteur non identifié
     */
    public static function login_required(): string
    {
        return <<<HTML
            <h2 class="news-title">Mes favoris</h2>
            <p class="alert alert-info">Les favoris sont réservés aux utilisateurs identifiés. <a href="?page=login">Connectez-vous</a> pour gérer vos articles favoris.</p>
        HTML;
    }

    /**
     * Une ligne : date, titre cliquable, note avec - et +, bouton Retirer
     */
    private static function row(array $art): string
    {
        $id = (int) $art['id_art'];
        $title = htmlspecialchars($art['title_art']);
        $date = date('d/m/Y', strtotime($art['date_art']));
        $rating = self::rating_form($id, (int) $art['rating']);
        $remove = self::remove_form($id);

        return "<tr><td>$date</td><td><a href=\"?page=article&article_id=$id\">$title</a></td><td>$rating</td><td>$remove</td></tr>";
    }

    /**
     * Note de 1 à 5 avec les boutons - et + (désactivés aux limites)
     */
    private static function rating_form(int $id, int $rating): string
    {
        $minus_off = $rating <= 1 ? 'disabled' : '';
        $plus_off = $rating >= 5 ? 'disabled' : '';

        return <<<HTML
            <form method="post" action="?page=favorite" class="d-flex align-items-center gap-2">
                <input type="hidden" name="article_id" value="$id">
                <button type="submit" name="fav_action" value="minus" class="btn btn-sm btn-outline-secondary" $minus_off>−</button>
                <span>$rating / 5</span>
                <button type="submit" name="fav_action" value="plus" class="btn btn-sm btn-outline-secondary" $plus_off>+</button>
            </form>
        HTML;
    }

    /**
     * Bouton qui retire l'article des favoris
     */
    private static function remove_form(int $id): string
    {
        return <<<HTML
            <form method="post" action="?page=favorite">
                <input type="hidden" name="article_id" value="$id">
                <button type="submit" name="fav_action" value="remove" class="btn btn-sm btn-outline-danger">Retirer</button>
            </form>
        HTML;
    }
}