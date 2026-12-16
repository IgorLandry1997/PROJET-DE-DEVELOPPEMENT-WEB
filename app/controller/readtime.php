<?php

namespace Controller;

class Readtime
{
    public static function main(): string
    {
        // input : temps de lecture choisi (?page=readtime&minutes=5), 0 = aucun
        $minutes = (int) ($_GET['minutes'] ?? 0);

        // model
        
        $readtime_a = \Model\Press::get_readtimes();
        $article_a = $minutes > 0 ? \Model\Press::get_articles_by_readtime($minutes) : [];

        // view
        return \Helper::view([
            Layout::head(),
            \View\Readtime::readtime_list($readtime_a, $minutes),
            \View\Readtime::article_list($article_a, $minutes),
            \View\Template::foot(),
        ]);
    }
}