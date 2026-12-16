<?php

namespace View;

class Login
{
    /**
     * Formulaire de connexion (login + mot de passe)
     */
    public static function form(): string
    {
        return <<<HTML
            <h2 class="news-title">Connexion</h2>
            <form method="post" action="?page=login" class="col-md-6 col-lg-4">
                <div class="mb-3">
                    <label for="login" class="form-label">Login</label>
                    <input type="text" id="login" name="login" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label for="password" class="form-label">Mot de passe</label>
                    <input type="password" id="password" name="password" class="form-control" required>
                </div>
                <button type="submit" class="btn btn-primary">Login</button>
            </form>
        HTML;
    }

    /**
     * Message affiché quand le serveur a identifié l'utilisateur
     * @param string $name nom renvoyé par l'API
     * @param string $role rôle renvoyé par l'API
     */
    public static function welcome(string $name, string $role): string
    {
        $name = htmlspecialchars($name);
        $role = htmlspecialchars($role);

        return <<<HTML
            <h2 class="news-title">Connexion</h2>
            <p class="alert alert-success">
                Vous êtes identifié par le serveur comme <strong>$name</strong> (rôle : $role).
            </p>
            <p><a href="?page=login&action=logout" class="btn btn-outline-secondary">Se déconnecter</a></p>
        HTML;
    }
}