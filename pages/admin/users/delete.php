<?php
if((int) ($_POST['id'] ?? 0) === (int) $_SESSION['auth']){
    flash('danger', 'Vous ne pouvez pas supprimer votre propre compte.');
    redirect(admin_url('users.index'));
}
admin_delete(fn($id) => App\Table\Utilisateur::delete($id), 'users.index', 'Le compte a été supprimé.', 'Ce compte ne peut pas être supprimé.');
