<?php

namespace Controller;

class Options
{
    public static function main(): string
    {
        // input : options actuelles (SESSION), puis formulaire envoyé (POST)
        $current_a = $_SESSION['options'] ?? \Model\Options::DEFAULTS;
        $saved_b = false;

        if (isset($_POST['save_options'])) {
            $current_a = \Model\Options::validate($_POST, $current_a);
            $_SESSION['options'] = $current_a;
            $saved_b = true;
        }

        // view
        return \Helper::view([
            Layout::head(),
            \View\Options::form(\Model\Options::CHOICES, $current_a, $saved_b),
            \View\Template::foot(),
        ]);
    }
}