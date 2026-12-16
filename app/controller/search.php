<?php

namespace Controller;

class Search
{
    public static function main(): string
    {
        // input : critères envoyés par le formulaire (méthode GET)
        $reporter_id = (int) ($_GET['reporter'] ?? 0);
        $keyword = trim($_GET['q'] ?? '');
        $searched_b = isset($_GET['q']) || isset($_GET['reporter']);

        // model
        $menu_a = \Model\Template::get_menu();
        $reporter_a = \Model\Press::get_reporters();
        $result_a = $searched_b ? \Model\Press::search_articles($reporter_id, $keyword) : [];

        // view
        return \Helper::view([
            \View\Template::head($menu_a),
            \View\Search::form($reporter_a, $reporter_id, $keyword),
            \View\Search::results($result_a, $searched_b),
            \View\Template::foot(),
        ]);
    }
}