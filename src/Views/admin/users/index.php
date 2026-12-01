<?php
use App\Models\UserModel;

/** @var list<array<string, mixed>> $users */
$currentId = currentUser()['id'];
?>
<div class="page-head">
    <div>
        <h1>Utilisateurs</h1>
        <p><?= e(plural(count($users), 'compte inscrit', 'comptes inscrits')) ?></p>
    </div>
</div>

<table class="table">
    <thead>
        <tr>
            <th scope="col">Pseudo</th>
            <th scope="col">Email</th>
            <th scope="col">Rôle</th>
            <th scope="col">Statut</th>
            <th scope="col">Inscrit le</th>
            <th scope="col" class="num">Articles</th>
            <th scope="col" class="end">Actions</th>
        </tr>
    </thead>
    <tbody>
        <?php foreach ($users as $user): ?>
            <?php $isSelf = $user['id'] === $currentId; ?>
            <tr>
                <td><strong><?= e($user['username']) ?></strong><?= $isSelf ? ' <span class="muted">(vous)</span>' : '' ?></td>
                <td><?= e($user['email']) ?></td>
                <td>
                    <?php if ($isSelf): ?>
                        <?= e(UserModel::ROLES[$user['role']]) ?>
                    <?php else: ?>
                        <form class="inline-field" method="post" action="/admin/utilisateurs/<?= $user['id'] ?>/role">
                            <?= csrfField() ?>
                            <select name="role" aria-label="Rôle de <?= e($user['username']) ?>">
                                <?php foreach (UserModel::ROLES as $role => $label): ?>
                                    <option value="<?= e($role) ?>"<?= $user['role'] === $role ? ' selected' : '' ?>><?= e($label) ?></option>
                                <?php endforeach; ?>
                            </select>
                            <button class="button button--small button--secondary" type="submit">Changer</button>
                        </form>
                    <?php endif; ?>
                </td>
                <td><?= $user['is_banned'] ? statusMark('Banni', 'danger') : statusMark('Actif', 'success') ?></td>
                <td class="nowrap"><?= e(formatDate($user['created_at'], 'd MMM yyyy')) ?></td>
                <td class="num"><?= $user['article_count'] ?></td>
                <td class="end">
                    <?php if (!$isSelf): ?>
                        <div class="actions">
                            <?= postButton(
                                '/admin/utilisateurs/' . $user['id'] . '/bannissement',
                                $user['is_banned'] ? 'Réactiver' : 'Bannir',
                                'button button--small button--secondary',
                                $user['is_banned'] ? null : 'Bannir ' . $user['username'] . ' ? Ce compte ne pourra plus se connecter.'
                            ) ?>
                            <?= postButton(
                                '/admin/utilisateurs/' . $user['id'] . '/supprimer',
                                'Supprimer',
                                'button button--small button--danger',
                                'Supprimer définitivement le compte de ' . $user['username'] . ' et ses commentaires ?'
                            ) ?>
                        </div>
                    <?php endif; ?>
                </td>
            </tr>
        <?php endforeach; ?>
    </tbody>
</table>
