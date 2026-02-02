<?php
// Définir le chemin public
$dossierPublic = "http://localhost/L2/Gestion_tachesV3/public/";

// Inclure d'abord le fichier avec les fonctions
require_once "traitements/requete.php";

// Maintenant vous pouvez appeler les fonctions
$Utilisateurs = getUsers();

// Pour les tâches, vérifiez si la fonction existe
if(function_exists('getTaches')) {
    $taches = getTaches();
} else {
    $taches = []; // Tableau vide si la fonction n'existe pas
}

// Vérifier si on modifie une tâche
$tache_a_modifier = null;
if(isset($_GET['modifier']) && function_exists('getTacheById')) {
    $tache_a_modifier = getTacheById($_GET['modifier']);
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Gestion de Tâches</title>

    <!-- BOOTSTRAP -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <!-- VOTRE CSS PERSONNALISÉ -->
    <link rel="stylesheet" href="<?php echo $dossierPublic; ?>css/style.css">
    
</head>
<body class="bg-light">

    <?php 
    // Inclure les parties du site
    include_once "includes/header.php";
    include_once "includes/navbar.php";
    include_once "includes/sidebar.php";
    ?>

    <div class="container mt-5">
        <h1 class="text-center mb-4">Gestion des Tâches</h1>

        <!-- ==== FORMULAIRE AJOUT / MODIFICATION ==== -->
        <div class="card mb-4 col-md-6 offset-3">
            <div class="card-header bg-primary text-white">
                <?php echo isset($tache_a_modifier) ? "Modifier une tâche" : "Ajouter une tâche"; ?>
            </div>

            <div class="card-body">
                <form method="POST" action="actions.php">
                    <input type="hidden" name="action" value="<?php echo isset($tache_a_modifier) ? "modifier" : "ajouter"; ?>">

                    <?php if (isset($tache_a_modifier)): ?>
                        <input type="hidden" name="id" value="<?php echo $tache_a_modifier['id']; ?>">
                    <?php endif; ?>

                    <div class="mb-3">
                        <label class="form-label">Titre</label>
                        <input type="text" class="form-control" name="titre" required
                            value="<?php echo isset($tache_a_modifier) ? htmlspecialchars($tache_a_modifier['titre']) : ''; ?>">
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Description</label>
                        <textarea class="form-control" name="description" rows="3"><?php echo isset($tache_a_modifier) ? htmlspecialchars($tache_a_modifier['description']) : ''; ?></textarea>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Statut</label>
                        <select class="form-select" name="statut">
                            <option value="en cours" <?php echo (isset($tache_a_modifier) && $tache_a_modifier['statut'] == "en cours") ? "selected" : ""; ?>>En cours</option>
                            <option value="terminée" <?php echo (isset($tache_a_modifier) && $tache_a_modifier['statut'] == "terminée") ? "selected" : ""; ?>>Terminée</option>
                        </select>
                    </div>

                    <button type="submit" class="btn btn-success">
                        <?php echo isset($tache_a_modifier) ? "Enregistrer les modifications" : "Ajouter la tâche"; ?>
                    </button>

                    <?php if (isset($tache_a_modifier)): ?>
                        <a href="index.php" class="btn btn-secondary">Annuler</a>
                    <?php endif; ?>
                </form>
            </div>
        </div>

        <!-- ==== LISTE DES TÂCHES ==== -->
        <h2 class="mb-3">Liste des tâches</h2>

        <div class="row">
            <?php 
            if (!empty($taches)): 
                foreach ($taches as $tache): ?>
                    <div class="col-md-4">
                        <div class="card mb-3 shadow-sm">
                            <div class="card-body">
                                <h5 class="card-title"><?php echo htmlspecialchars($tache['titre']); ?></h5>
                                <p class="card-text"><?php echo htmlspecialchars($tache['description']); ?></p>
                                <span class="badge bg-<?php echo $tache['statut'] == "terminée" ? "success" : "warning"; ?>">
                                    <?php echo $tache['statut']; ?>
                                </span>
                                <hr>
                                <a href="index.php?modifier=<?php echo $tache['id']; ?>" class="btn btn-sm btn-primary">
                                    Modifier
                                </a>
                                <a href="actions.php?supprimer=<?php echo $tache['id']; ?>" 
                                   class="btn btn-sm btn-danger"
                                   onclick="return confirm('Supprimer cette tâche ?');">
                                    Supprimer
                                </a>
                            </div>
                        </div>
                    </div>
                <?php endforeach; 
            else: ?>
                <div class="col-12">
                    <div class="alert alert-info">Aucune tâche trouvée.</div>
                </div>
            <?php endif; ?>
        </div>
    </div>

    <?php 
    // Gestion des pages dynamiques
    $page = isset($_GET['page']) ? $_GET['page'] : 'accueil';
    if(file_exists("pages/$page.php")){
        include_once "pages/$page.php";
    } else {
        include_once "pages/erreur404.php";
    }
    
    include_once "includes/footer.php"; 
    ?>

    <!-- BOOTSTRAP JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>