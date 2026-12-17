<?php

namespace View;

class Banner
{
    /**
     * Bannière publicitaire du sponsor (rien si elle est indisponible)
     * @param array|null $banner_a données venant du Model
     */
    public static function show(?array $banner_a): string
    {
        if ($banner_a === null) {
            return '';
        }

        $link  = htmlspecialchars($banner_a['link']);
        $image = htmlspecialchars($banner_a['image']);
        $bg    = htmlspecialchars($banner_a['background_image']);
        $color = htmlspecialchars($banner_a['color']);
        $text  = htmlspecialchars($banner_a['text']);

        return <<<HTML
            <aside class="sponsor-banner my-4" style="border-color: $color; background-image: url('$bg');">
                <a href="$link" target="_blank" rel="noopener" class="d-flex align-items-center gap-3 text-decoration-none">
                    <img src="$image" alt="Sponsor" class="sponsor-img" onerror="this.style.display='none'">
                    <span class="sponsor-text" style="border-left-color: $color;">$text</span>
                </a>
                <small class="sponsor-label" style="background: $color;">Sponsor</small>
            </aside>
        HTML;
    }
}