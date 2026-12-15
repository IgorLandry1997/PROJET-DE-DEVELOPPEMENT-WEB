<?php

namespace Model;

use Config\App;
use Config\Model;

class Template
{
	    /**
     * Lit le menu dans le fichier XML
     * @return array liste des entrées [libellé, page, sous-page]
     */
    public static function get_menu(): array
    {
        $xml = simplexml_load_file(App::DATABASE_DIR . Model::MENU_DB);
        if ($xml === false) {
            return [];   // fichier absent ou mal formé : menu vide plutôt qu'une erreur
        }

        $menu_a = [];
        foreach ($xml->item as $item) {
            $menu_a[] = [(string) $item->label, (string) $item->page, (string) $item->subpage];
        }
        return $menu_a;
    }

}

