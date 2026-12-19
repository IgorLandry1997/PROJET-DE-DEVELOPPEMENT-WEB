<?php

namespace Model;

class Stats
{
    /** Tranches de temps de lecture (en minutes) : court <= 2, moyen 3 à 5, long >= 6 */
    public const SHORT_MAX = 2;
    public const MEDIUM_MAX = 5;

    /**
     * Ajoute une consultation d'article au compteur
     * @param array $view_a [id_article => nombre de consultations]
     * @param int $id article consulté
     * @return array compteur mis à jour
     */
    public static function count_view(array $view_a, int $id): array
    {
        $view_a[$id] = ($view_a[$id] ?? 0) + 1;
        return $view_a;
    }

    /**
     * Les articles consultés pendant la session, avec leur nombre de consultations
     * @param array $view_a [id_article => nombre de consultations]
     * @return array articles (id_art, title_art, views), du plus consulté au moins consulté
     */
    public static function get_viewed_articles(array $view_a): array
    {
        if (!$view_a) {
            return [];
        }

        $id_a = array_keys($view_a);
        $marks = implode(',', array_fill(0, count($id_a), '?'));
        $sql = "SELECT id_art, title_art FROM t_article WHERE id_art IN ($marks)";

        $stmt = Database::get_pdo()->prepare($sql);
        $stmt->execute($id_a);
        $article_a = $stmt->fetchAll();

        foreach ($article_a as $i => $art) {
            $article_a[$i]['views'] = $view_a[(int) $art['id_art']];
        }
        usort($article_a, fn($a, $b) => $b['views'] <=> $a['views']);
        return $article_a;
    }

    /**
     * Répartition des articles par tranche de temps de lecture, pour les catégories les plus fournies
     * @param int $max_cat nombre de catégories (10 selon l'énoncé)
     * @return array [['name_cat', 'short_nb', 'medium_nb', 'long_nb', 'total_nb'], ...]
     */
    public static function get_readtime_by_category(int $max_cat = 10): array
    {
        $short = self::SHORT_MAX;
        $medium = self::MEDIUM_MAX;
        $sql = <<<SQL
            SELECT c.name_cat,
                   SUM(a.readtime_art <= $short) AS short_nb,
                   SUM(a.readtime_art > $short AND a.readtime_art <= $medium) AS medium_nb,
                   SUM(a.readtime_art > $medium) AS long_nb,
                   COUNT(*) AS total_nb
            FROM t_article a
            JOIN t_category c ON c.id_cat = a.fk_category_art
            GROUP BY c.id_cat, c.name_cat
            ORDER BY total_nb DESC
            LIMIT $max_cat
        SQL;

        return Database::get_pdo()->query($sql)->fetchAll();
    }
}