<?php

namespace View;

class Search
{
    /**
     * Formulaire de recherche : journaliste (liste déroulante) + mot-clé
     * @param array $reporter_a liste des journalistes
     * @param int $reporter_id journaliste choisi (0 = tous)
     * @param string $keyword mot-clé saisi
     */
    public static function form(array $reporter_a, int $reporter_id, string $keyword): string
    {
        $options = self::reporter_options($reporter_a, $reporter_id);
        $keyword = htmlspecialchars($keyword);

        return <<<HTML
            <h2 class="news-title">Rechercher un article</h2>
            <form method="get" class="row g-3 mb-4">
                <input type="hidden" name="page" value="search">
                <div class="col-md-5">
                    <label for="reporter" class="form-label">Journaliste</label>
                    <select id="reporter" name="reporter" class="form-select">$options</select>
                </div>
                <div class="col-md-5">
                    <label for="q" class="form-label">Mot-clé (titre ou accroche)</label>
                    <input type="text" id="q" name="q" value="$keyword" class="form-control">
                </div>
                <div class="col-md-2 d-flex align-items-end">
                    <button type="submit" class="btn btn-primary w-100">Rechercher</button>
                </div>
            </form>
        HTML;
    }

    /**
     * Les <option> de la liste des journalistes, avec le choix courant sélectionné
     */
    private static function reporter_options(array $reporter_a, int $reporter_id): string
    {
        $html = '<option value="0">Tous les journalistes</option>';
        foreach ($reporter_a as $rep) {
            $id = (int) $rep['id_rep'];
            $name = htmlspecialchars($rep['name_rep']);
            $selected = ($id === $reporter_id) ? ' selected' : '';
            $html .= "<option value=\"$id\"$selected>$name</option>";
        }
        return $html;
    }

    /**
     * Résultats : cartes d'articles, ou message si rien n'est trouvé
     * @param array $result_a articles trouvés
     * @param bool $searched_b true si une recherche a été lancée
     */
    public static function results(array $result_a, bool $searched_b): string
    {
        if (!$searched_b) {
            return '';
        }
        if (!$result_a) {
            return '<p class="alert alert-info">Aucun article ne correspond à votre recherche.</p>';
        }

        $count = count($result_a);
        $cards = '';
        foreach ($result_a as $art) {
            $cards .= Home::article_card($art);
        }
        return "<p>$count article(s) trouvé(s), du plus récent au plus ancien.</p><div class=\"row\">$cards</div>";
    }
}