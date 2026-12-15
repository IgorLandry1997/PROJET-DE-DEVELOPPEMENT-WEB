CREATE TABLE t_static_content (
  key_sta     VARCHAR(32)  NOT NULL COMMENT 'clé de la page (about, cgv)',
  title_sta   VARCHAR(128) NOT NULL COMMENT 'titre affiché',
  html_sta    MEDIUMTEXT   NOT NULL COMMENT 'contenu HTML de la page',
  updated_sta TIMESTAMP    DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (key_sta)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

INSERT INTO t_static_content (key_sta, title_sta, html_sta) VALUES
('about', 'À propos',
 '<p>Site de presse réalisé par Le Groupe FullStackers dans le cadre du cours 4IPW3 à l''ISFCE, sur le framework MVC AWebWiz.</p>
  <h3>Journal des modifications</h3>
  <ul>
    <li><strong>16/12/2026</strong> – Pages statiques (À propos, CGV) stockées dans la table t_static_content. Page article (catégorie, journaliste, image).</li>
    <li><strong>15/12/2026</strong> – Import de la base press_2026_v11. Page d''accueil : articles du 16/12/2023 (max 10). Intégration de la maquette dans le template. Menu en XML.</li>
  </ul>
  <h3>Pas encore implanté</h3>
  <p>Recherche, temps de lecture, connexion, favoris, options de présentation, bannière, statistiques.</p>'),
('cgv', 'Conditions générales d''utilisation',
 '<p>WebISFCE Info est un site de presse fictif réalisé à des fins pédagogiques.</p>
  <p>Les articles proviennent de la base de données fournie par le professeur. Aucune donnée personnelle n''est collectée, hormis les préférences enregistrées dans votre navigateur (cookies) et votre session.</p>');