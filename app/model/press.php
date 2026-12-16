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

        /**
     * Liste des journalistes, pour la liste déroulante de recherche
     * @return array [['id_rep' => ..., 'name_rep' => ...], ...]
     */
    public static function get_reporters(): array
    {
        $sql = 'SELECT id_rep, name_rep FROM t_reporter ORDER BY name_rep';
        return Database::get_pdo()->query($sql)->fetchAll();
    }

    /**
     * Recherche d'articles par journaliste et/ou mot-clé (titre ou accroche)
     * @param int $reporter_id 0 = tous les journalistes
     * @param string $keyword '' = pas de mot-clé
     * @param int $max nombre maximum de résultats
     * @return array articles trouvés, du plus récent au plus ancien
     */
    public static function search_articles(int $reporter_id, string $keyword, int $max = 10): array
    {
        $where_a = [];
        $param_a = [];

        if ($reporter_id > 0) {
            $where_a[] = 'reporter_art = :reporter';
            $param_a['reporter'] = $reporter_id;
        }
        if ($keyword !== '') {
            $where_a[] = '(title_art LIKE :kw1 OR hook_art LIKE :kw2)';
            $param_a['kw1'] = "%$keyword%";
            $param_a['kw2'] = "%$keyword%";
        }

        $where = $where_a ? 'WHERE ' . implode(' AND ', $where_a) : '';
        $sql = "SELECT id_art, title_art, hook_art, image_art, date_art
                FROM t_article $where
                ORDER BY date_art DESC, id_art DESC
                LIMIT $max";

        $stmt = Database::get_pdo()->prepare($sql);
        $stmt->execute($param_a);
        return $stmt->fetchAll();
    }

        /**
     * Les temps de lecture existants, avec le nombre d'articles pour chacun
     * @return array [['readtime_art' => 1, 'nb' => 1482], ...]
     */
    public static function get_readtimes(): array
    {
        $sql = 'SELECT readtime_art, COUNT(*) AS nb
                FROM t_article
                GROUP BY readtime_art
                ORDER BY readtime_art';
        return Database::get_pdo()->query($sql)->fetchAll();
    }

    /**
     * Tous les articles d'un temps de lecture donné
     * @param int $minutes temps de lecture en minutes
     * @return array articles, du plus récent au plus ancien
     */
    public static function get_articles_by_readtime(int $minutes): array
    {
        $sql = 'SELECT id_art, title_art, date_art
                FROM t_article
                WHERE readtime_art = :minutes
                ORDER BY date_art DESC, id_art DESC';

        $stmt = Database::get_pdo()->prepare($sql);
        $stmt->execute(['minutes' => $minutes]);
        return $stmt->fetchAll();
    }
}