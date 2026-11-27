<?php
use App\App;
use App\Table\Utilisateur;

App::setTitle('Administrateurs');
$users = Utilisateur::getAll();
?>
<div class="page-header">
    <div><h1>Administrateurs</h1><p>Comptes ayant accès au back-office.</p></div>
    <a href="<?= admin_url('users.add') ?>" class="btn btn-primary"><i class="bi bi-plus-lg me-1"></i> Nouvel administrateur</a>
</div>
<div class="panel" style="max-width: 720px">
    <div class="table-responsive">
        <table class="table table-admin table-hover">
            <thead><tr><th>Identifiant</th><th></th></tr></thead>
            <tbody>
                <?php foreach($users as $u): ?>
                    <tr>
                        <td>
                            <div class="d-flex align-items-center gap-2">
                                <span class="avatar"><?= e(mb_strtoupper(mb_substr($u->username, 0, 1))) ?></span>
                                <span class="cell-title"><?= e($u->username) ?></span>
                                <?php if((int) $u->id === (int) $_SESSION['auth']): ?><span class="badge text-bg-secondary">vous</span><?php endif; ?>
                            </div>
                        </td>
                        <td><div class="actions">
                            <a href="<?= admin_url('users.edit', ['id' => $u->id]) ?>" class="btn btn-sm btn-light" title="Modifier"><i class="bi bi-pencil"></i></a>
                            <?php if((int) $u->id !== (int) $_SESSION['auth']): ?>
                                <?= delete_button('users.delete', $u->id, 'Supprimer le compte « '.$u->username.' » ?') ?>
                            <?php endif; ?>
                        </div></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>
