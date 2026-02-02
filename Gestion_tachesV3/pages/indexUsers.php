<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Initialiser la variable si elle n'existe pas
if(!isset($utilisateur_a_modifier)) {
    $utilisateur_a_modifier = null;
}

// Récupérer la liste des utilisateurs
if(!isset($Utilisateurs)) {
    require_once "../traitements/requete.php";
    
    if(function_exists('getUsers')) {
        $Utilisateurs = getUsers();
        
        // Vérifier si getUsers retourne quelque chose
        if($Utilisateurs === false || $Utilisateurs === null) {
            $Utilisateurs = [];
            error_log("getUsers() a retourné une valeur invalide");
        }
    } else {
        $Utilisateurs = [];
        error_log("Fonction getUsers() non trouvée");
    }
}

// Si $Utilisateurs n'est pas un tableau, le convertir
if(!is_array($Utilisateurs)) {
    $Utilisateurs = [];
}

// Débogage pour voir ce que contient $Utilisateurs
$debug_data = [];
if(!empty($Utilisateurs) && isset($Utilisateurs[0])) {
    $debug_data = $Utilisateurs[0];
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestion des Utilisateurs</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <!-- Debug info cachée -->
    <div style="display: none;">
        <pre>Debug: <?php echo htmlspecialchars(print_r($debug_data, true)); ?></pre>
        <pre>Total users: <?php echo count($Utilisateurs); ?></pre>
    </div>
    
    <div class="container mt-5">
        <h1 class="text-center mb-4">Gestion des Utilisateurs</h1>

        <!-- Formulaire Ajout/Modification -->
        <div class="card mb-4">
            <div class="card-header bg-primary text-white">
                <?php echo isset($utilisateur_a_modifier) ? "Modifier un utilisateur" : "Ajouter un utilisateur"; ?>
            </div>
            <div class="card-body">
                <form method="POST" action="../actions.php">
                    <input type="hidden" name="action" value="<?php echo isset($utilisateur_a_modifier) ? 'modifier_user' : 'ajouter_user'; ?>">
                    
                    <?php if(isset($utilisateur_a_modifier)): ?>
                        <input type="hidden" name="id" value="<?php echo $utilisateur_a_modifier['id'] ?? ''; ?>">
                    <?php endif; ?>

                    <div class="mb-3">
                        <label class="form-label">Prénom</label>
                        <input type="text" class="form-control" name="prenom" required 
                               value="<?php echo isset($utilisateur_a_modifier) ? htmlspecialchars($utilisateur_a_modifier['prenom'] ?? '') : ''; ?>">
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Nom</label>
                        <input type="text" class="form-control" name="nom" required
                               value="<?php echo isset($utilisateur_a_modifier) ? htmlspecialchars($utilisateur_a_modifier['nom'] ?? '') : ''; ?>">
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Login</label>
                        <input type="text" class="form-control" name="login" required
                               value="<?php echo isset($utilisateur_a_modifier) ? htmlspecialchars($utilisateur_a_modifier['login'] ?? $utilisateur_a_modifier['username'] ?? $utilisateur_a_modifier['email'] ?? '') : ''; ?>">
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Rôle</label>
                        <select class="form-select" name="role" required>
                            <option value="admin" <?php echo (isset($utilisateur_a_modifier) && ($utilisateur_a_modifier['role'] ?? '') == 'admin') ? 'selected' : ''; ?>>Administrateur</option>
                            <option value="user" <?php echo (isset($utilisateur_a_modifier) && ($utilisateur_a_modifier['role'] ?? '') == 'user') ? 'selected' : ''; ?>>Utilisateur</option>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Mot de passe</label>
                        <input type="password" class="form-control" name="password" <?php echo isset($utilisateur_a_modifier) ? '' : 'required'; ?>>
                        <?php if(isset($utilisateur_a_modifier)): ?>
                            <small class="text-muted">Laissez vide pour garder l'actuel</small>
                        <?php endif; ?>
                    </div>

                    <button type="submit" class="btn btn-success">
                        <?php echo isset($utilisateur_a_modifier) ? "Modifier" : "Ajouter"; ?>
                    </button>
                    
                    <?php if(isset($utilisateur_a_modifier)): ?>
                        <a href="?page=indexUsers" class="btn btn-secondary">Annuler</a>
                    <?php endif; ?>
                </form>
            </div>
        </div>

        <!-- Liste des utilisateurs -->
        <h2>Liste des utilisateurs</h2>
        <?php if(empty($Utilisateurs)): ?>
            <div class="alert alert-info">
                Aucun utilisateur trouvé dans la base de données.
            </div>
        <?php else: ?>
            <table class="table table-striped">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Prénom</th>
                        <th>Nom</th>
                        <th>Login/Email</th>
                        <th>Rôle</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach($Utilisateurs as $user): ?>
                        <?php 
                        // Normaliser les données pour éviter les erreurs
                        $id = $user['id'] ?? $user['ID'] ?? $user['Id'] ?? 'N/A';
                        $prenom = $user['prenom'] ?? $user['Prenom'] ?? $user['first_name'] ?? $user['firstName'] ?? $user['nom'] ?? 'N/A';
                        $nom = $user['nom'] ?? $user['Nom'] ?? $user['last_name'] ?? $user['lastName'] ?? $user['name'] ?? 'N/A';
                        $login = $user['login'] ?? $user['Login'] ?? $user['username'] ?? $user['Username'] ?? $user['email'] ?? $user['Email'] ?? 'N/A';
                        $role = $user['role'] ?? $user['Role'] ?? $user['type'] ?? $user['Type'] ?? 'user';
                        ?>
                        <tr>
                            <td><?php echo htmlspecialchars($id); ?></td>
                            <td><?php echo htmlspecialchars($prenom); ?></td>
                            <td><?php echo htmlspecialchars($nom); ?></td>
                            <td><?php echo htmlspecialchars($login); ?></td>
                            <td>
                                <span class="badge bg-<?php echo ($role == 'admin' || $role == 'Admin' || $role == 'administrator') ? 'danger' : 'info'; ?>">
                                    <?php echo htmlspecialchars($role); ?>
                                </span>
                            </td>
                            <td>
                                <a href="?page=indexUsers&modifier=<?php echo urlencode($id); ?>" class="btn btn-sm btn-warning">Modifier</a>
                                <a href="../actions.php?supprimer_user=<?php echo urlencode($id); ?>" 
                                   class="btn btn-sm btn-danger" 
                                   onclick="return confirm('Supprimer cet utilisateur ?')">Supprimer</a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        <?php endif; ?>
    </div>
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>