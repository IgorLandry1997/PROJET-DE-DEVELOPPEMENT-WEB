<?php

namespace Model;

class Options
{
    /** Valeurs autorisées pour chaque option : valeur => libellé affiché */
    public const CHOICES = [
        'color'  => ['violet' => 'Violet', 'purple' => 'Pourpre (purple)', 'cyan' => 'Cyan'],
        'border' => ['none' => 'Aucune', 'thin' => 'Fine', 'thick' => 'Épaisse'],
        'text'   => ['black' => 'Noir', 'grey' => 'Gris', 'blue' => 'Bleu'],
    ];

    /** Options utilisées tant que l'utilisateur n'a rien choisi */
    public const DEFAULTS = ['color' => 'purple', 'border' => 'thin', 'text' => 'black'];

    /**
     * Garde seulement les valeurs autorisées ; sinon conserve la valeur actuelle
     * @param array $input_a valeurs envoyées par le formulaire
     * @param array $current_a options actuelles
     * @return array options valides ['color' => ..., 'border' => ..., 'text' => ...]
     */
    public static function validate(array $input_a, array $current_a): array
    {
        $result_a = [];
        foreach (self::CHOICES as $name => $choice_a) {
            $value = is_string($input_a[$name] ?? null) ? $input_a[$name] : '';
            $result_a[$name] = isset($choice_a[$value])
                ? $value
                : ($current_a[$name] ?? self::DEFAULTS[$name]);
        }
        return $result_a;
    }
}