<?php /** @var ?string $message */ ?>
<section class="not-found">
    <p class="meta">Erreur 403</p>
    <h1>Accès refusé.</h1>
    <p><?= e($message ?? "Votre compte n'a pas les droits nécessaires pour ouvrir cette page.") ?></p>
    <a class="button" href="/">Retour à l'accueil</a>
</section>
