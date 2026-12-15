<?php

namespace Model;

class Static_content
{
    /**
     * Lit une page statique dans la table t_static_content
     * @param string $key clé de la page (ex. "about", "cgv")
     * @return array|null ['title_sta' => ..., 'html_sta' => ...] ou null si absente
     */
    public static function get_page(string $key): ?array
    {
        $sql = 'SELECT title_sta, html_sta FROM t_static_content WHERE key_sta = :key';

        $stmt = Database::get_pdo()->prepare($sql);
        $stmt->execute(['key' => $key]);
        $page = $stmt->fetch();

        return $page ?: null;
    }
}