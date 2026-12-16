<?php

namespace Model;

use Config\Model as DbConfig;

class Login
{
    /**
     * Vérifie le login et le mot de passe auprès de l'API du professeur
     * @param string $login login saisi
     * @param string $password mot de passe saisi
     * @return array|null ['name' => ..., 'role' => ...] si identifié, sinon null
     */
    public static function check(string $login, string $password): ?array
    {
        $json = self::call_api($login, $password);
        if ($json === null) {
            return null;   // serveur injoignable : on considère l'utilisateur non identifié
        }

        $auth_a = json_decode($json, true);
        if (empty($auth_a['identified'])) {
            return null;   // réponse {"identified": false}
        }

        return [
            'name' => $auth_a['name'] ?? $login,
            'role' => $auth_a['role'] ?? 'user',
        ];
    }

    /**
     * Envoie login + mot de passe en POST à l'API, renvoie la réponse JSON brute
     * @return string|null le JSON, ou null si le serveur ne répond pas
     */
    private static function call_api(string $login, string $password): ?string
    {
        $body = http_build_query(['login' => $login, 'passwd' => $password]);
        $context = stream_context_create([
            'http' => [
                'method'  => 'POST',
                'header'  => "Content-Type: application/x-www-form-urlencoded\r\n",
                'content' => $body,
                'timeout' => 5,
            ],
        ]);

        $json = @file_get_contents(DbConfig::LOGIN_API_URL, false, $context);
        

        return $json === false ? null : $json;
    }
}