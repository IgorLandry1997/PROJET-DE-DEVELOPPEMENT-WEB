<?php

namespace Controller;

class Article
{
    public static function main(): string
    {
        // input : quel article ? (?page=article&article_id=4146)
        $id = (int) ($_GET['article_id'] ?? 0);

        // model
       
        $article = \Model\Press::get_article($id);

        // view
        $body = $article
            ? \View\Article::detail($article)
            : \View\Article::not_found();

        return \Helper::view([
            Layout::head(),
            $body,
            \View\Template::foot(),
        ]);
    }
}