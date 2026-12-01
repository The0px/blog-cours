# Conception de la base de données

## Règles de gestion

- Un utilisateur possède **un seul rôle** : `ADMIN`, `AUTHOR` ou `USER` (membre). Il peut être banni.
- Un article est écrit par **un et un seul** auteur ; un utilisateur peut écrire 0 à n articles.
- Un article appartient à **0 ou 1** catégorie ; une catégorie regroupe 0 à n articles.
- Un article est soit en **brouillon**, soit **publié** (date de publication renseignée à la publication).
- Un commentaire est rédigé par **un** utilisateur connecté sur **un** article.
- Un commentaire est **en attente**, **approuvé** ou **rejeté** ; seuls les approuvés sont affichés.
- Supprimer un article supprime ses commentaires ; supprimer une catégorie laisse ses articles sans catégorie.

## MCD (Modèle Conceptuel de Données)

```mermaid
erDiagram
    UTILISATEUR ||--o{ ARTICLE : "écrit (1,1)-(0,n)"
    CATEGORIE |o--o{ ARTICLE : "classe (0,1)-(0,n)"
    UTILISATEUR ||--o{ COMMENTAIRE : "rédige (1,1)-(0,n)"
    ARTICLE ||--o{ COMMENTAIRE : "reçoit (1,1)-(0,n)"

    UTILISATEUR {
        string pseudo
        string email
        string mot_de_passe
        string role
        bool banni
        datetime date_inscription
    }
    CATEGORIE {
        string nom
        string slug
    }
    ARTICLE {
        string titre
        string slug
        text extrait
        text contenu
        string image
        string statut
        datetime date_publication
    }
    COMMENTAIRE {
        text contenu
        string statut
        datetime date_creation
    }
```

| Association | Cardinalités |
| :-- | :-- |
| UTILISATEUR — *écrit* — ARTICLE | (0,n) — (1,1) |
| CATEGORIE — *classe* — ARTICLE | (0,n) — (0,1) |
| UTILISATEUR — *rédige* — COMMENTAIRE | (0,n) — (1,1) |
| ARTICLE — *reçoit* — COMMENTAIRE | (0,n) — (1,1) |

## MLD (Modèle Logique de Données)

Les associations en (1,1) / (0,1) deviennent des clés étrangères côté « 1 ».

- **users** (<u>id</u>, username, email, password, role, is_banned, created_at, updated_at)
- **categories** (<u>id</u>, name, slug, created_at)
- **articles** (<u>id</u>, title, slug, excerpt, content, cover_image, status, published_at, created_at, updated_at, *#user_id*, *#category_id*)
- **comments** (<u>id</u>, content, status, created_at, *#user_id*, *#article_id*)

| Clé étrangère | Référence | À la suppression |
| :-- | :-- | :-- |
| `articles.user_id` | `users.id` | `RESTRICT` (on ne perd pas d'articles en supprimant un auteur) |
| `articles.category_id` | `categories.id` | `SET NULL` |
| `comments.user_id` | `users.id` | `CASCADE` |
| `comments.article_id` | `articles.id` | `CASCADE` |

Contraintes d'unicité : `users.email`, `users.username`, `categories.slug`, `articles.slug`.
Le script physique correspondant est [`database/schema.sql`](../database/schema.sql).
