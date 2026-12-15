<?php

namespace Controller;

class Home
{
    public static function main(): string
    {
        // model
        $menu_a = \Model\Template::get_menu();
        $article_a = \Model\Press::get_home_articles(10);

        // view
        return \Helper::view([
            \View\Template::head($menu_a),
            \View\Home::article_list($article_a),
            \View\Template::foot(),
        ]);
    }
}