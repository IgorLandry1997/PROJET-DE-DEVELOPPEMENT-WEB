<?php

namespace View;

class Options
{
    /**
     * Formulaire des options de présentation
     * @param array $choice_a valeurs autorisées et leurs libellés
     * @param array $current_a options actuelles
     * @param bool $saved_b true juste après un enregistrement
     */
    public static function form(array $choice_a, array $current_a, bool $saved_b): string
    {
        $message = $saved_b ? '<p class="alert alert-success">Options enregistrées : elles s\'appliquent à toutes les pages.</p>' : '';
        $colors = self::color_radios($choice_a['color'], $current_a['color']);
        $borders = self::select('border', 'Bordures', $choice_a['border'], $current_a['border']);
        $texts = self::select('text', 'Couleur du texte', $choice_a['text'], $current_a['text']);

        return <<<HTML
            <h2 class="news-title">Options de présentation</h2>
            $message
            <form method="post" action="?page=options" class="col-md-6">
                <fieldset class="mb-3">
                    <legend class="form-label fs-6">Couleur dominante</legend>
                    $colors
                </fieldset>
                $borders
                $texts
                <button type="submit" name="save_options" class="btn btn-primary">Enregistrer</button>
            </form>
        HTML;
    }

    /**
     * Boutons radio pour la couleur dominante, avec un aperçu de chaque couleur
     */
    private static function color_radios(array $choice_a, string $current): string
    {
        $html = '';
        foreach ($choice_a as $value => $label) {
            $checked = ($value === $current) ? ' checked' : '';
            $html .= <<<HTML
                <div class="form-check form-check-inline">
                    <input class="form-check-input" type="radio" name="color" id="color-$value" value="$value"$checked>
                    <label class="form-check-label" for="color-$value">
                        <span class="color-swatch" style="background: $value"></span> $label
                    </label>
                </div>
            HTML;
        }
        return $html;
    }

    /**
     * Liste déroulante (select/option) avec la valeur actuelle sélectionnée
     */
    private static function select(string $name, string $label, array $choice_a, string $current): string
    {
        $options = '';
        foreach ($choice_a as $value => $text) {
            $selected = ($value === $current) ? ' selected' : '';
            $options .= "<option value=\"$value\"$selected>$text</option>";
        }

        return <<<HTML
            <div class="mb-3">
                <label for="$name" class="form-label">$label</label>
                <select id="$name" name="$name" class="form-select">$options</select>
            </div>
        HTML;
    }
}