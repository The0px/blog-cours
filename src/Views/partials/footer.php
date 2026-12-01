<?php
// Photos des articles de démonstration : licences libres, le crédit est obligatoire.
$credits = [
    ['Deux programmeuses de l\'ENIAC, 1946', 'Photographe de l\'U.S. Army', 'Domaine public', 'https://commons.wikimedia.org/wiki/File:Two_women_operating_ENIAC_(full_resolution).jpg'],
    ['Salle informatique d\'Oak Ridge, années 1960', 'U.S. Department of Energy', 'CC0', 'https://www.rawpixel.com/image/8736409/computer-room-oak-ridge-1960s'],
    ['Paquets de cartes perforées', 'Arnold Reinhold', 'CC BY-SA 2.5', 'https://commons.wikimedia.org/w/index.php?curid=775176'],
    ['Module électronique Powers-Samas, années 1960', 'Museums Victoria', 'CC BY 4.0', 'https://collections.museumsvictoria.com.au/items/387344'],
];
?>
<footer class="site-footer">
    <div class="container">
        <p>&copy; <?= date('Y') ?> Carnet de code</p>
        <details class="credits">
            <summary>Crédits photographiques</summary>
            <ul>
                <?php foreach ($credits as [$title, $creator, $license, $url]): ?>
                    <li><a href="<?= e($url) ?>"><?= e($title) ?></a>, <?= e($creator) ?>, <?= e($license) ?></li>
                <?php endforeach; ?>
            </ul>
        </details>
    </div>
</footer>
