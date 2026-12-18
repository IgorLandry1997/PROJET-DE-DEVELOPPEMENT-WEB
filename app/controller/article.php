<?php

namespace Controller;

class Article
{
    public static function main(): string
    {
        // input : quel article ? (?page=article&article_id=4146)
        $id = (int) ($_GET['article_id'] ?? 0);
        $fav_a = Favorite::read_cookie();
        $logged_b = Favorite::is_allowed();

        // model
        $article = \Model\Press::get_article($id);

        // input : clic sur « Ajouter aux favoris » (seulement si l'article existe)
        if ($article && $logged_b && ($_POST['fav_action'] ?? '') === 'add') {
            $fav_a = \Model\Favorite::add($fav_a, $id);
            Favorite::save_cookie($fav_a);
        }

        // model : bannière du sponsor (seulement sous un article existant)
        $banner_a = $article ? \Model\Banner::get() : null;

        // view
        $body = $article
            ? \View\Article::detail($article, isset($fav_a[$id]), $logged_b) . \View\Banner::show($banner_a)
            : \View\Article::not_found();

        return \Helper::view([
            Layout::head(),
            $body,
            \View\Template::foot(),
        ]);
    }
}