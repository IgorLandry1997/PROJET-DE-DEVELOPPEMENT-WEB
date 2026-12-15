<?php

namespace Model;

class Press
{
    /**
     * Articles de la page d'accueil : ceux publiés le 16 décembre 2023
     * @param int $max nombre maximum d'articles
     * @return array liste d'articles (tableaux associatifs)
     */
    public static function get_home_articles(int $max = (10)): array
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

        /**
     * Un article complet, avec sa catégorie et son journaliste
     * @param int $id identifiant de l'article (id_art)
     * @return array|null l'article, ou null s'il n'existe pas
     */
    public static function get_article(int $id): ?array
    {
        $sql = <<<SQL
            SELECT a.id_art, a.title_art, a.hook_art, a.content_art, a.image_art,
                   a.date_art, a.readtime_art, c.name_cat, r.name_rep
            FROM t_article a
            JOIN t_category c ON c.id_cat = a.fk_category_art
            LEFT JOIN t_reporter r ON r.id_rep = a.reporter_art
            WHERE a.id_art = :id
        SQL;

        $stmt = Database::get_pdo()->prepare($sql);
        $stmt->execute(['id' => $id]);
        $article = $stmt->fetch();

        return $article ?: null;
    }
}