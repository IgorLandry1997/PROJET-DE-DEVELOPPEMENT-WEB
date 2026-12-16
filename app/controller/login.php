<?php

namespace Controller;

class Login
{
    public static function main(): string
    {
        // input : déconnexion (lien) ou connexion (formulaire POST)
        if (($_GET['action'] ?? '') === 'logout') {
            unset($_SESSION['user']);
        }
        if (isset($_POST['login'], $_POST['password'])) {
            self::try_login(trim($_POST['login']), $_POST['password']);
        }

        // view : message de bienvenue si identifié, sinon le formulaire
        $user = $_SESSION['user'] ?? null;
        $body = $user
            ? \View\Login::welcome($user['name'], $user['role'])
            : \View\Login::form();

        return \Helper::view([
            Layout::head(),
            $body,
            \View\Template::foot(),
        ]);
    }

    /**
     * Demande au Model de vérifier les identifiants ; si OK, mémorise l'utilisateur en SESSION
     */
    private static function try_login(string $login, string $password): void
    {
        $user = \Model\Login::check($login, $password);
        if ($user) {
            $_SESSION['user'] = $user;
        }
    }
}