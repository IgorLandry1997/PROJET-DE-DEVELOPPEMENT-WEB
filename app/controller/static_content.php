<?php

namespace Controller;

class Static_content
{
    public static function main(): string
    {
        // input : quelle page ? (?page=static_content&subpage=about)
        $key = $_GET['subpage'] ?? 'about';

        // model
        $menu_a = \Model\Template::get_menu();
        $page = \Model\Static_content::get_page($key);

        // view
        $body = $page
            ? \View\Static_content::page($page['title_sta'], $page['html_sta'])
            : \View\Static_content::not_found();

        return \Helper::view([
            \View\Template::head($menu_a),
            $body,
            \View\Template::foot(),
        ]);
    }
}