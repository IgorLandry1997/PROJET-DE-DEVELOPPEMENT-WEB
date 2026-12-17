<?php

namespace Controller;

class Article
{
    public static function main(): string
    {
        // input : quel article ? (?page=article&article_id=4146)
        $id = (int) ($_GET['article_id'] ?? 0);
        $fav_a = Favorite::read_cookie();

        // model
        $article = \Model\Press::get_article($id);

        // input : clic sur « Ajouter aux favoris » (seulement si l'article existe)
        if ($article && ($_POST['fav_action'] ?? '') === 'add') {
            $fav_a = \Model\Favorite::add($fav_a, $id);
            Favorite::save_cookie($fav_a);
        }

        // view
        // model : bannière du sponsor (seulement sous un article existant)
        $banner_a = $article ? \Model\Banner::get() : null;

        // view
        $body = $article
            ? \View\Article::detail($article, isset($fav_a[$id])) . \View\Banner::show($banner_a)
            : \View\Article::not_found();

        return \Helper::view([
            Layout::head(),
            $body,
            \View\Template::foot(),
        ]);
    }
}