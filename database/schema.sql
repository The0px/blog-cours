-- Schéma du blog MVC + jeu de données de test.
-- Rejouable : supprime puis recrée les tables.
-- Comptes : admin@blog.fr / Admin1234!, auteur@blog.fr / Auteur1234!, membre@blog.fr / Membre1234!

SET NAMES utf8mb4;
SET FOREIGN_KEY_CHECKS = 0;

DROP TABLE IF EXISTS comments;
DROP TABLE IF EXISTS articles;
DROP TABLE IF EXISTS categories;
DROP TABLE IF EXISTS users;

SET FOREIGN_KEY_CHECKS = 1;

CREATE TABLE users (
    id          INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    username    VARCHAR(50)  NOT NULL,
    email       VARCHAR(180) NOT NULL,
    password    VARCHAR(255) NOT NULL,
    role        ENUM('ADMIN', 'AUTHOR', 'USER') NOT NULL DEFAULT 'USER',
    is_banned   TINYINT(1)   NOT NULL DEFAULT 0,
    created_at  DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at  DATETIME     NULL ON UPDATE CURRENT_TIMESTAMP,
    CONSTRAINT uq_users_email    UNIQUE (email),
    CONSTRAINT uq_users_username UNIQUE (username)
) ENGINE = InnoDB DEFAULT CHARSET = utf8mb4 COLLATE = utf8mb4_unicode_ci;

CREATE TABLE categories (
    id          INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    name        VARCHAR(100) NOT NULL,
    slug        VARCHAR(120) NOT NULL,
    created_at  DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT uq_categories_slug UNIQUE (slug)
) ENGINE = InnoDB DEFAULT CHARSET = utf8mb4 COLLATE = utf8mb4_unicode_ci;

CREATE TABLE articles (
    id            INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    user_id       INT UNSIGNED NOT NULL,
    category_id   INT UNSIGNED NULL,
    title         VARCHAR(200) NOT NULL,
    slug          VARCHAR(220) NOT NULL,
    excerpt       TEXT         NULL,
    content       MEDIUMTEXT   NOT NULL,
    cover_image   VARCHAR(255) NULL,
    status        ENUM('draft', 'published') NOT NULL DEFAULT 'draft',
    published_at  DATETIME     NULL,
    created_at    DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at    DATETIME     NULL ON UPDATE CURRENT_TIMESTAMP,
    CONSTRAINT uq_articles_slug UNIQUE (slug),
    CONSTRAINT fk_articles_user FOREIGN KEY (user_id)
        REFERENCES users (id) ON DELETE RESTRICT ON UPDATE CASCADE,
    CONSTRAINT fk_articles_category FOREIGN KEY (category_id)
        REFERENCES categories (id) ON DELETE SET NULL ON UPDATE CASCADE,
    -- Liste publique : filtre sur le statut puis tri par date.
    INDEX idx_articles_status_published (status, published_at),
    FULLTEXT INDEX ft_articles_search (title, content)
) ENGINE = InnoDB DEFAULT CHARSET = utf8mb4 COLLATE = utf8mb4_unicode_ci;

CREATE TABLE comments (
    id          INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    article_id  INT UNSIGNED NOT NULL,
    user_id     INT UNSIGNED NOT NULL,
    content     TEXT         NOT NULL,
    status      ENUM('pending', 'approved', 'rejected') NOT NULL DEFAULT 'pending',
    created_at  DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_comments_article FOREIGN KEY (article_id)
        REFERENCES articles (id) ON DELETE CASCADE ON UPDATE CASCADE,
    CONSTRAINT fk_comments_user FOREIGN KEY (user_id)
        REFERENCES users (id) ON DELETE CASCADE ON UPDATE CASCADE,
    INDEX idx_comments_article_status (article_id, status)
) ENGINE = InnoDB DEFAULT CHARSET = utf8mb4 COLLATE = utf8mb4_unicode_ci;

-- ---------------------------------------------------------------------------
-- Jeu de données
-- ---------------------------------------------------------------------------

INSERT INTO users (id, username, email, password, role) VALUES
(1, 'admin',  'admin@blog.fr',  '$2y$12$tw7FLHleDS3BxwuggkeQx.VV8lhwM6brPIhNNKMPYIoSciCr5azre', 'ADMIN'),
(2, 'auteur', 'auteur@blog.fr', '$2y$12$uYTUcLKYlvPP7/mMA/ehUOKlpSHi56uEPhsegTc16onNvlYOxF0iW', 'AUTHOR'),
(3, 'membre', 'membre@blog.fr', '$2y$12$KqN7b2tWrGosgtnT9RWhw.NLEVRHbW5chd7bSVTOioXMMnA/Znmyu', 'USER');

INSERT INTO categories (id, name, slug) VALUES
(1, 'Développement web', 'developpement-web'),
(2, 'Base de données',   'base-de-donnees'),
(3, 'Sécurité',          'securite');

INSERT INTO articles (id, user_id, category_id, title, slug, excerpt, content, cover_image, status, published_at) VALUES
(1, 1, 1, 'Comprendre le pattern MVC', 'comprendre-le-pattern-mvc',
 'Modèle, Vue, Contrôleur : trois rôles séparés pour qu''une application reste lisible quand elle grandit.',
 'Quand on écrit sa première application PHP, tout tient souvent dans un seul fichier : la connexion à la base, la requête SQL, la boucle qui affiche le HTML. Ça fonctionne, jusqu''au jour où il faut modifier quelque chose.

Le pattern MVC découpe ce fichier en trois rôles. Le Modèle parle à la base de données et ne sait rien du HTML. La Vue affiche des données qu''on lui donne, sans savoir d''où elles viennent. Le Contrôleur reçoit la requête, demande les données au Modèle et choisit la Vue.

Dans ce blog, chaque URL passe d''abord par public/index.php, le point d''entrée unique. Le routeur compare l''adresse à sa table de routes et appelle la bonne méthode du bon contrôleur. Aucune requête SQL n''apparaît ailleurs que dans les modèles.

Le bénéfice se voit vite : pour changer l''apparence d''une page, on ne touche qu''à sa vue ; pour changer une requête, on ne touche qu''au modèle.',
 'fixtures/salle-ordinateurs-2.webp', 'published', '2026-11-01 09:00:00'),
(2, 2, 2, 'PDO et les requêtes préparées', 'pdo-et-les-requetes-preparees',
 'La meilleure défense contre les injections SQL tient en deux méthodes : prepare() puis execute().',
 'Une injection SQL survient quand une valeur saisie par l''utilisateur est collée directement dans une requête. Si quelqu''un tape une apostrophe suivie de code SQL dans un champ de recherche, ce code est exécuté par la base.

Avec PDO, on écrit d''abord la requête avec des marqueurs nommés, comme :slug, puis on envoie les valeurs séparément avec execute(). Le moteur SQL reçoit la structure de la requête et les données par deux chemins différents : une valeur ne peut plus devenir du code.

Ce blog désactive aussi l''émulation des requêtes préparées (PDO::ATTR_EMULATE_PREPARES à false), pour que la préparation se fasse réellement côté serveur MariaDB.

Dernier réflexe : une seule connexion PDO pour toute la requête HTTP, partagée par tous les modèles grâce à la classe Database.',
 'fixtures/cartes-perforees.webp', 'published', '2026-11-08 14:30:00'),
(3, 2, 3, 'Se protéger des failles XSS', 'se-proteger-des-failles-xss',
 'Toute donnée qui vient d''un utilisateur doit être échappée avant d''être affichée dans une page.',
 'Une faille XSS permet à un visiteur d''injecter du JavaScript dans une page lue par les autres. Un commentaire qui contient une balise script, affiché tel quel, s''exécute chez chaque lecteur.

La parade est simple et doit devenir automatique : échapper chaque donnée au moment de l''afficher. En PHP, htmlspecialchars() transforme les caractères spéciaux du HTML en entités inoffensives.

Dans ce projet, toutes les vues passent par une petite fonction e(), qui appelle htmlspecialchars() avec ENT_QUOTES et l''encodage UTF-8. Un titre, un pseudo, un extrait : rien n''est affiché sans elle.

L''échappement se fait à l''affichage, pas à l''enregistrement : la base garde le texte exact saisi, et chaque contexte de sortie applique sa propre protection.',
 'fixtures/module-electronique.webp', 'published', '2026-11-15 10:15:00'),
(4, 1, 3, 'Les jetons CSRF expliqués', 'les-jetons-csrf-expliques',
 'Brouillon en cours de rédaction.',
 'Un jeton CSRF garantit qu''un formulaire a bien été envoyé depuis notre site.',
 'fixtures/eniac.webp', 'draft', NULL);

INSERT INTO comments (article_id, user_id, content, status) VALUES
(1, 3, 'Article très clair, merci !', 'approved'),
(2, 3, 'Est-ce que ça marche aussi avec SQLite ?', 'approved'),
(3, 3, 'Commentaire en attente de modération.', 'pending');
