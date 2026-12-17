<?php

namespace Model;

use Config\Model as DbConfig;

class Banner
{
    /**
     * Lit la bannière du sponsor sur le serveur distant (JSON), sans la recopier
     * @return array|null [link, image, background_image, color, text], ou null si indisponible
     */
    public static function get(): ?array
    {
        $context = stream_context_create(['http' => ['timeout' => 3]]);
        $json = @file_get_contents(DbConfig::BANNER_API_URL, false, $context);
        if ($json === false) {
            return null;   // serveur injoignable : pas de bannière, pas d'erreur
        }

        $data_a = json_decode($json, true);
        $banner_a = $data_a['banner_4IPDW'] ?? null;   // les 5 champs sont rangés sous cette clé
        return is_array($banner_a) ? self::validate($banner_a) : null;
    }

    /**
     * Vérifie les données reçues avant de les afficher
     * @return array|null la bannière, ou null si un champ est absent ou invalide
     */
    private static function validate(array $data_a): ?array
    {
        foreach (['link', 'image', 'background_image'] as $key) {
            if (!filter_var($data_a[$key] ?? '', FILTER_VALIDATE_URL)) {
                return null;
            }
        }
        if (!preg_match('/^#[0-9a-f]{6}$/i', $data_a['color'] ?? '') || empty($data_a['text'])) {
            return null;
        }

        return [
            'link' => $data_a['link'],
            'image' => $data_a['image'],
            'background_image' => $data_a['background_image'],
            'color' => $data_a['color'],
            'text' => $data_a['text'],
        ];
    }
}