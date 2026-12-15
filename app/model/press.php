<?php

namespace Model;

class Press
{
    /**
     * Articles de la page d'accueil : ceux publiés le 16 décembre 2023
     * @param int $max nombre maximum d'articles
     * @return array liste d'articles (tableaux associatifs)
     */
    public static function get_home_articles(int $max = 10): array
    {
        $sql = <<<SQL
            SELECT id_art, title_art, hook_art, image_art, date_art
            FROM t_article
            WHERE date_art = :day
            ORDER BY id_art DESC
            LIMIT $max
        SQL;

        $stmt = Database::get_pdo()->prepare($sql);
        $stmt->execute(['day' => '2023-12-16']);
        return $stmt->fetchAll();
    }
}