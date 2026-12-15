<?php

namespace View;

class Home
{
    /**
     * Liste des articles de la page d'accueil, en cartes Bootstrap
     * @param array $article_a articles venant du Model
     * @return string code HTML de la liste
     */
    public static function article_list(array $article_a): string
    {
        $cards = '';
        foreach ($article_a as $art) {
            $cards .= self::article_card($art);
        }

        return <<<HTML
            <section>
                <h2 class="news-title">À la une — 16 décembre 2023</h2>
                <div class="row">$cards</div>
            </section>
        HTML;
    }

    /**
     * Une carte = un article (image + titre cliquable + accroche)
     * @param array $art un article (id_art, title_art, hook_art, image_art)
     * @return string code HTML de la carte
     */
    private static function article_card(array $art): string
    {
        $id    = (int) $art['id_art'];
        $title = htmlspecialchars($art['title_art']);
        $hook  = htmlspecialchars(trim(preg_replace('/\s+/', ' ', $art['hook_art'])));
        $image = htmlspecialchars($art['image_art'] ?? '');
        $img   = $image ? "<img src=\"./assets/media/article/$image\" class=\"card-img-top news-img\" alt=\"\">" : '';

        return <<<HTML
            <div class="col-md-6 col-lg-4 mb-4">
                <div class="card h-100">
                    $img
                    <div class="card-body">
                        <h5 class="card-title">
                            <a href="?page=article&article_id=$id">$title</a>
                        </h5>
                        <p class="card-text">$hook</p>
                    </div>
                </div>
            </div>
        HTML;
    }
}