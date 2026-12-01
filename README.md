# Blog MVC

Moteur de blog en PHP orienté objet, architecture MVC maison, sans framework.

## Installation (DDEV)

```bash
ddev start
cp config/database.example.php config/database.php
ddev import-db --file=database/schema.sql
```

Le site est servi sur https://blog-cours.ddev.site, l'administration sur https://blog-cours.ddev.site/admin.

## Comptes de test

| Rôle | Email | Mot de passe |
| :-- | :-- | :-- |
| ADMIN | admin@blog.fr | Admin1234! |
| AUTHOR | auteur@blog.fr | Auteur1234! |
| USER | membre@blog.fr | Membre1234! |

Conception de la base : [docs/conception-bdd.md](docs/conception-bdd.md).
