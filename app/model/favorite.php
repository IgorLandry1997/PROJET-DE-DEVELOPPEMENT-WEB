<?php

namespace Model;

class Favorite
{
    public const MIN_RATING = 1;
    public const MAX_RATING = 5;
    public const DEFAULT_RATING = 3;

    /**
     * Nettoie les favoris lus dans le cookie (le navigateur peut les avoir modifiés)
     * @param array $fav_a [id_article => note] tel que décodé du cookie
     * @return array favoris valides : id entier > 0, note entre 1 et 5
     */
    public static function clean(array $fav_a): array
    {
        $clean_a = [];
        foreach ($fav_a as $id => $rating) {
            $id = (int) $id;
            if ($id > 0) {
                $clean_a[$id] = self::clamp((int) $rating);
            }
        }
        return $clean_a;
    }

    /**
     * Ajoute un article aux favoris (note par défaut), s'il n'y est pas déjà
     */
    public static function add(array $fav_a, int $id): array
    {
        if (!isset($fav_a[$id])) {
            $fav_a[$id] = self::DEFAULT_RATING;
        }
        return $fav_a;
    }

    /**
     * Retire un article des favoris
     */
    public static function remove(array $fav_a, int $id): array
    {
        unset($fav_a[$id]);
        return $fav_a;
    }

    /**
     * Change la note d'un favori de +1 ou -1, sans sortir de l'intervalle 1 à 5
     */
    public static function rate(array $fav_a, int $id, int $delta): array
    {
        if (isset($fav_a[$id])) {
            $fav_a[$id] = self::clamp($fav_a[$id] + $delta);
        }
        return $fav_a;
    }

    /**
     * Les articles favoris lus dans la base, chacun avec sa note
     * @param array $fav_a [id_article => note]
     * @return array articles (id_art, title_art, date_art, rating), du plus récent au plus ancien
     */
    public static function get_articles(array $fav_a): array
    {
        if (!$fav_a) {
            return [];
        }

        $id_a = array_keys($fav_a);
        $marks = implode(',', array_fill(0, count($id_a), '?'));
        $sql = "SELECT id_art, title_art, date_art
                FROM t_article
                WHERE id_art IN ($marks)
                ORDER BY date_art DESC";

        $stmt = Database::get_pdo()->prepare($sql);
        $stmt->execute($id_a);
        $article_a = $stmt->fetchAll();

        foreach ($article_a as $i => $art) {
            $article_a[$i]['rating'] = $fav_a[(int) $art['id_art']];
        }
        return $article_a;
    }

    /**
     * Ramène une note dans l'intervalle autorisé
     */
    private static function clamp(int $rating): int
    {
        return max(self::MIN_RATING, min(self::MAX_RATING, $rating));
    }
}