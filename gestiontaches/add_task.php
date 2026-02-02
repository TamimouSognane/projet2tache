<?php
session_start();
require_once 'function.php';

$task = [
    'id' => '',
    'titre' => '',
    'description' => '',
    'priorite' => 'moyenne',
    'date_limite' => date('Y-m-d'),
    'responsable' => ''
];

$isEdit = false;
$errors = [];

// Vérifier si on est en mode édition
if (isset($_GET['edit'])) {
    $task = getTaskById($_GET['edit']);
    if ($task) {
        $isEdit = true;
    } else {
        $_SESSION['message'] = "Tâche non trouvée!";
        header('Location: index.php');
        exit();
    }
}

// Traitement du formulaire
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Validation
    if (empty(trim($_POST['titre']))) {
        $errors['titre'] = "Le titre est obligatoire";
    }
    
    if (empty(trim($_POST['description']))) {
        $errors['description'] = "La description est obligatoire";
    }
    
    if (empty($_POST['date_limite'])) {
        $errors['date_limite'] = "La date limite est obligatoire";
    }
    
    if (empty(trim($_POST['responsable']))) {
        $errors['responsable'] = "Le responsable est obligatoire";
    }
    
    // Si pas d'erreurs
    if (empty($errors)) {
        $taskData = [
            'titre' => trim($_POST['titre']),
            'description' => trim($_POST['description']),
            'priorite' => $_POST['priorite'],
            'date_limite' => $_POST['date_limite'],
            'responsable' => trim($_POST['responsable'])
        ];
        
        if ($isEdit) {
            $taskData['id'] = $task['id'];
            $taskData['statut'] = $task['statut'];
            $taskData['date_creation'] = $task['date_creation'];
        }
        
        if (saveTask($taskData, $isEdit)) {
            $_SESSION['message'] = $isEdit ? 
                "Tâche modifiée avec succès!" : 
                "Tâche ajoutée avec succès!";
            header('Location: index.php');
            exit();
        } else {
            $errors['general'] = "Erreur lors de l'enregistrement!";
        }
    } else {
        // Garder les valeurs saisies
        $task = array_merge($task, $_POST);
        if ($isEdit) {
            $task['id'] = $_GET['edit'];
        }
    }
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $isEdit ? 'Modifier' : 'Ajouter' ?> une Tâche</title>
    
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <style>
        :root {
            --bs-primary: #667eea;
            --bs-secondary: #764ba2;
            --bs-success: #2ecc71;
            --bs-danger: #e74c3c;
            --bs-warning: #f39c12;
            --bs-info: #3498db;
        }
        
        .header-gradient {
            background: linear-gradient(135deg, var(--bs-primary) 0%, var(--bs-secondary) 100%);
        }
        
        .nav-link.active {
            font-weight: 600;
            position: relative;
        }
        
        .nav-link.active::after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 15%;
            width: 70%;
            height: 3px;
            background-color: white;
            border-radius: 2px;
        }
        
        .form-container {
            max-width: 800px;
            margin: 0 auto;
        }
        
        .form-card {
            border-radius: 15px;
            overflow: hidden;
            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
            border: none;
        }
        
        .form-header {
            border-bottom: 1px solid rgba(0,0,0,0.1);
            padding-bottom: 1rem;
        }
        
        .form-label {
            font-weight: 600;
            color: #495057;
            margin-bottom: 0.5rem;
        }
        
        .form-control, .form-select {
            border-radius: 10px;
            padding: 0.75rem 1rem;
            border: 2px solid #e9ecef;
            transition: all 0.3s;
        }
        
        .form-control:focus, .form-select:focus {
            border-color: var(--bs-primary);
            box-shadow: 0 0 0 0.25rem rgba(102, 126, 234, 0.25);
        }
        
        .form-control.is-invalid, .form-select.is-invalid {
            border-color: var(--bs-danger);
        }
        
        .form-control.is-valid, .form-select.is-valid {
            border-color: var(--bs-success);
        }
        
        .invalid-feedback {
            font-size: 0.875rem;
            margin-top: 0.25rem;
        }
        
        .btn-submit {
            padding: 0.75rem 2rem;
            border-radius: 10px;
            font-weight: 600;
            transition: all 0.3s;
        }
        
        .btn-cancel {
            padding: 0.75rem 2rem;
            border-radius: 10px;
            font-weight: 600;
            transition: all 0.3s;
        }
        
        .info-box {
            background-color: #f8f9fa;
            border-left: 4px solid var(--bs-info);
            padding: 1rem;
            border-radius: 8px;
            margin-bottom: 1.5rem;
        }
        
        .info-box p {
            margin-bottom: 0.5rem;
        }
        
        .info-box strong {
            color: var(--bs-info);
        }
        
        .required::after {
            content: " *";
            color: var(--bs-danger);
        }
        
        @media (max-width: 768px) {
            .btn-submit, .btn-cancel {
                width: 100%;
                margin-bottom: 0.5rem;
            }
            
            .d-flex.gap-3 {
                flex-direction: column;
            }
        }
    </style>
</head>
<body class="bg-light">
    <!-- Navigation -->
    <nav class="navbar navbar-expand-lg navbar-dark header-gradient shadow-sm">
        <div class="container">
            <a class="navbar-brand fw-bold" href="index.php">
                <i class="fas fa-tasks me-2"></i>Gestion des Tâches
            </a>
            
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                        <a class="nav-link" href="index.php">
                            <i class="fas fa-home me-1"></i> Accueil
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link active" href="add_task.php">
                            <i class="fas fa-plus-circle me-1"></i> Ajouter une tâche
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="dashboard.php">
                            <i class="fas fa-chart-bar me-1"></i> Tableau de bord
                        </a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <div class="container py-5">
        <div class="form-container">
            <!-- Messages d'alerte -->
            <?php if (isset($_SESSION['message'])): ?>
                <div class="alert alert-success alert-dismissible fade show mb-4" role="alert">
                    <i class="fas fa-check-circle me-2"></i>
                    <?= $_SESSION['message']; ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    <?php unset($_SESSION['message']); ?>
                </div>
            <?php endif; ?>
            
            <?php if (isset($errors['general'])): ?>
                <div class="alert alert-danger alert-dismissible fade show mb-4" role="alert">
                    <i class="fas fa-exclamation-circle me-2"></i>
                    <?= $errors['general'] ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            <?php endif; ?>

            <div class="card form-card">
                <div class="card-body p-4 p-md-5">
                    <!-- En-tête du formulaire -->
                    <div class="form-header mb-4">
                        <h2 class="card-title text-center mb-3">
                           
                            <?= $isEdit ? 'Modifier une Tâche' : 'Ajouter une Nouvelle Tâche' ?>
                        </h2>
                       
                    </div>
                    
                    <?php if ($isEdit): ?>
                        <div class="info-box">
                            <p><strong>Date de création :</strong> <?= date('d/m/Y H:i', strtotime($task['date_creation'])) ?></p>
                            <p><strong>Statut actuel :</strong> 
                                <span class="badge 
                                    <?= $task['statut'] === 'à faire' ? 'bg-danger' : 
                                      ($task['statut'] === 'en cours' ? 'bg-warning' : 'bg-success') ?>">
                                    <?= $task['statut'] ?>
                                </span>
                            </p>
                        </div>
                    <?php endif; ?>

                    <!-- Formulaire -->
                    <form method="POST" novalidate>
                        <!-- Champ Titre -->
                        <div class="mb-4">
                            <label for="titre" class="form-label required">
                                Titre
                            </label>
                            <input type="text" 
                                   id="titre" 
                                   name="titre" 
                                   class="form-control <?= isset($errors['titre']) ? 'is-invalid' : '' ?>"
                                   value="<?= htmlspecialchars($task['titre']) ?>"
                                   placeholder="Entrez le titre de la tâche"
                                   required>
                            <?php if (isset($errors['titre'])): ?>
                                <div class="invalid-feedback">
                                    <i class="fas fa-exclamation-circle me-1"></i>
                                    <?= $errors['titre'] ?>
                                </div>
                            <?php else: ?>
                                <div class="form-text">
                                    Donnez un titre clair 
                                </div>
                            <?php endif; ?>
                        </div>
                        
                        <!-- Champ Description -->
                        <div class="mb-4">
                            <label for="description" class="form-label required">
                                Description
                            </label>
                            <textarea id="description" 
                                      name="description" 
                                      class="form-control <?= isset($errors['description']) ? 'is-invalid' : '' ?>"
                                      rows="5"
                                      placeholder="Décrivez la tâche en détail"
                                      required><?= htmlspecialchars($task['description']) ?></textarea>
                            <?php if (isset($errors['description'])): ?>
                                <div class="invalid-feedback">
                                    <i class="fas fa-exclamation-circle me-1"></i>
                                    <?= $errors['description'] ?>
                                </div>
                            <?php else: ?>
                                <div class="form-text">
                                    Décrivez précisément 
                                </div>
                            <?php endif; ?>
                        </div>
                        
                        <!-- Ligne avec Priorité et Date limite -->
                        <div class="row mb-4">
                            <div class="col-md-6 mb-3 mb-md-0">
                                <label for="priorite" class="form-label">
                                    Priorité
                                </label>
                                <select id="priorite" 
                                        name="priorite" 
                                        class="form-select">
                                    <option value="basse" <?= $task['priorite'] == 'basse' ? 'selected' : '' ?>>Basse</option>
                                    <option value="moyenne" <?= $task['priorite'] == 'moyenne' ? 'selected' : '' ?>>Moyenne</option>
                                    <option value="haute" <?= $task['priorite'] == 'haute' ? 'selected' : '' ?>>Haute</option>
                                </select>
                                <div class="form-text">
                                    Définissez l'importance de cette tâche
                                </div>
                            </div>
                            
                            <div class="col-md-6">
                                <label for="date_limite" class="form-label required">
                                    Date limite
                                </label>
                                <input type="date" 
                                       id="date_limite" 
                                       name="date_limite" 
                                       class="form-control <?= isset($errors['date_limite']) ? 'is-invalid' : '' ?>"
                                       value="<?= $task['date_limite'] ?>"
                                       min="<?= date('Y-m-d') ?>"
                                       required>
                                <?php if (isset($errors['date_limite'])): ?>
                                    <div class="invalid-feedback">
                                        <i class="fas fa-exclamation-circle me-1"></i>
                                        <?= $errors['date_limite'] ?>
                                    </div>
                                <?php else: ?>
                                    <div class="form-text">
                                        Date à laquelle la tâche doit être terminée
                                    </div>
                                <?php endif; ?>
                            </div>
                        </div>
                        
                        <!-- Champ Responsable -->
                        <div class="mb-5">
                            <label for="responsable" class="form-label required">
                               Responsable
                            </label>
                            <input type="text" 
                                   id="responsable" 
                                   name="responsable" 
                                   class="form-control <?= isset($errors['responsable']) ? 'is-invalid' : '' ?>"
                                   value="<?= htmlspecialchars($task['responsable']) ?>"
                                   placeholder="Nom et prénom de la personne responsable"
                                   required>
                            <?php if (isset($errors['responsable'])): ?>
                                <div class="invalid-feedback">
                                    <i class="fas fa-exclamation-circle me-1"></i>
                                    <?= $errors['responsable'] ?>
                                </div>
                            <?php else: ?>
                                <div class="form-text">
                                    Personne en charge de cette tâche
                                </div>
                            <?php endif; ?>
                        </div>
                        
                        <!-- Boutons d'action -->
                        <div class="d-flex gap-3 justify-content-center">
                            <button type="submit" class="btn btn-primary btn-submit">
                                <i class="fas <?= $isEdit ? 'fa-save' : 'fa-plus-circle' ?> me-2"></i>
                                <?= $isEdit ? 'Mettre à jour' : 'Créer la tâche' ?>
                            </button>
                            <a href="index.php" class="btn btn-outline-secondary btn-cancel">
                                Annuler
                            </a>
                        </div>
                    </form>
                </div>
            </div>
            
          
        </div>
    </div>

    <!-- Footer -->
    <footer class="bg-dark text-white py-4 mt-5">
        <div class="container">
            <div class="row">
                <div class="col-md-6">
                    <h5>Gestion des Tâches</h5>
                    <p class="text-muted mb-0">Application de gestion des tâches - Projet PHP L2 GL</p>
                </div>
                <div class="col-md-6 text-md-end">
                    <p class="mb-0">
                        
                        <?= date('Y') ?> - Système de gestion JSON
                    </p>
                </div>
            </div>
        </div>
    </footer>

    <!-- Bootstrap JS Bundle -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>
    
    <script>
        // Validation côté client
        document.addEventListener('DOMContentLoaded', function() {
            const form = document.querySelector('form');
            const today = new Date().toISOString().split('T')[0];
            
            // Définir la date minimale
            const dateInput = document.getElementById('date_limite');
            if (dateInput) {
                dateInput.min = today;
            }
            
            // Validation en temps réel
            const inputs = form.querySelectorAll('input[required], textarea[required]');
            inputs.forEach(input => {
                input.addEventListener('blur', function() {
                    validateField(this);
                });
                
                input.addEventListener('input', function() {
                    if (this.classList.contains('is-invalid')) {
                        validateField(this);
                    }
                });
            });
            
            function validateField(field) {
                if (field.value.trim() === '') {
                    field.classList.add('is-invalid');
                    field.classList.remove('is-valid');
                } else {
                    field.classList.remove('is-invalid');
                    field.classList.add('is-valid');
                }
            }
            
            // Validation à la soumission
            form.addEventListener('submit', function(event) {
                let isValid = true;
                
                inputs.forEach(input => {
                    if (input.value.trim() === '') {
                        input.classList.add('is-invalid');
                        isValid = false;
                    }
                });
                
                if (!isValid) {
                    event.preventDefault();
                    event.stopPropagation();
                    
                    // Faire défiler jusqu'au premier champ invalide
                    const firstInvalid = form.querySelector('.is-invalid');
                    if (firstInvalid) {
                        firstInvalid.scrollIntoView({
                            behavior: 'smooth',
                            block: 'center'
                        });
                        firstInvalid.focus();
                    }
                }
            });
            
            // Auto-dismiss alerts
            setTimeout(function() {
                const alerts = document.querySelectorAll('.alert');
                alerts.forEach(alert => {
                    const bsAlert = new bootstrap.Alert(alert);
                    bsAlert.close();
                });
            }, 5000);
        });
    </script>
</body>
</html>