<?php

namespace Controller;

class Article
{
    public static function main(): string
    {
        // input : quel article ? (?page=article&article_id=4146)
        $id = (int) ($_GET['article_id'] ?? 0);

        // model
        $menu_a = \Model\Template::get_menu();
        $article = \Model\Press::get_article($id);

        // view
        $body = $article
            ? \View\Article::detail($article)
            : \View\Article::not_found();

        return \Helper::view([
            \View\Template::head($menu_a),
            $body,
            \View\Template::foot(),
        ]);
    }
}