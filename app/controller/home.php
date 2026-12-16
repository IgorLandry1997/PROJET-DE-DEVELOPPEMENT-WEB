<?php

namespace Controller;

class Home
{
    public static function main(): string
    {
        // model
        $article_a = \Model\Press::get_home_articles(10);

        // view
        return \Helper::view([
            Layout::head(),
            \View\Home::article_list($article_a),
            \View\Template::foot(),
        ]);
    }
}