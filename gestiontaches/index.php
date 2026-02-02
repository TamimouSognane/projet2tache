<?php
session_start();
require_once 'function.php';

// Gérer la suppression
if (isset($_GET['delete'])) {
    if (deleteTask($_GET['delete'])) {
        $_SESSION['message'] = "Tâche supprimée avec succès!";
    }
    header('Location: index.php');
    exit();
}

// Gérer le changement de statut
if (isset($_GET['change_status'])) {
    $taskId = $_GET['change_status'];
    $status = $_GET['status'] ?? '';
    
    if ($status && in_array($status, ['à faire', 'en cours', 'terminée'])) {
        if (changeTaskStatus($taskId, $status)) {
            $_SESSION['message'] = "Statut modifié avec succès!";
        }
        header('Location: index.php');
        exit();
    }
}

// Récupérer les paramètres de filtrage
$search = $_GET['search'] ?? '';
$statusFilter = $_GET['status_filter'] ?? '';
$priorityFilter = $_GET['priority_filter'] ?? '';

// Charger les tâches (filtrées ou toutes)
if ($search || $statusFilter || $priorityFilter) {
    $tasks = searchTasks($search, $statusFilter, $priorityFilter);
} else {
    $tasks = loadTasks();
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestion des Tâches</title>
    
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
        
        .task-card {
            transition: transform 0.3s, box-shadow 0.3s;
            border: none;
            border-radius: 15px;
            overflow: hidden;
        }
        
        .task-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 20px rgba(0,0,0,0.1) !important;
        }
        
        .task-card.late {
            border-left: 5px solid var(--bs-danger) !important;
        }
        
        .status-badge {
            padding: 5px 12px;
            border-radius: 20px;
            font-size: 0.85rem;
            font-weight: 600;
        }
        
        .status-todo {
            background-color: var(--bs-danger);
            color: white;
        }
        
        .status-inprogress {
            background-color: var(--bs-warning);
            color: white;
        }
        
        .status-done {
            background-color: var(--bs-success);
            color: white;
        }
        
        .priority-badge {
            padding: 4px 10px;
            border-radius: 15px;
            font-size: 0.8rem;
            font-weight: 600;
        }
        
        .priority-haute {
            background-color: #fee;
            color: var(--bs-danger);
            border: 1px solid #fcc;
        }
        
        .priority-moyenne {
            background-color: #ffe;
            color: var(--bs-warning);
            border: 1px solid #ffc;
        }
        
        .priority-basse {
            background-color: #eff;
            color: var(--bs-info);
            border: 1px solid #cff;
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
        
        .header-gradient {
            background: linear-gradient(135deg, var(--bs-primary) 0%, var(--bs-secondary) 100%);
        }
        
        .task-description {
            display: -webkit-box;
            -webkit-line-clamp: 3;
            -webkit-box-orient: vertical;
            overflow: hidden;
            text-overflow: ellipsis;
        }
        
        .late-warning {
            animation: pulse 2s infinite;
        }
        
        @keyframes pulse {
            0% { opacity: 1; }
            50% { opacity: 0.7; }
            100% { opacity: 1; }
        }
        
        .btn-status {
            min-width: 120px;
        }
        
        .stat-card {
            border-radius: 15px;
            overflow: hidden;
            transition: all 0.3s;
        }
        
        .stat-card:hover {
            transform: translateY(-3px);
            box-shadow: 0 8px 15px rgba(0,0,0,0.1);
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
                        <a class="nav-link active" href="index.php">
                            <i class="fas fa-home me-1"></i> Accueil
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="add_task.php">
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

    <div class="container py-4">
        <!-- Messages d'alerte -->
        <?php if (isset($_SESSION['message'])): ?>
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <i class="fas fa-check-circle me-2"></i>
                <?= $_SESSION['message']; ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                <?php unset($_SESSION['message']); ?>
            </div>
        <?php endif; ?>

        <!-- Filtres et recherche -->
        <div class="card shadow-sm mb-4">
            <div class="card-body">
                <h5 class="card-title mb-3">
                    Filtres et recherche
                </h5>
                
                <form method="GET" class="row g-3">
                    <div class="col-md-4">
                        <div class="input-group">
                            <span class="input-group-text">
                                <i class="fas fa-search"></i>
                            </span>
                            <input type="text" class="form-control" name="search" 
                                   placeholder="Rechercher par titre ou description..."
                                   value="<?= htmlspecialchars($search) ?>">
                        </div>
                    </div>
                    
                    <div class="col-md-3">
                        <select class="form-select" name="status_filter">
                            <option value="">Tous les statuts</option>
                            <option value="à faire" <?= $statusFilter == 'à faire' ? 'selected' : '' ?>>À faire</option>
                            <option value="en cours" <?= $statusFilter == 'en cours' ? 'selected' : '' ?>>En cours</option>
                            <option value="terminée" <?= $statusFilter == 'terminée' ? 'selected' : '' ?>>Terminée</option>
                        </select>
                    </div>
                    
                    <div class="col-md-3">
                        <select class="form-select" name="priority_filter">
                            <option value="">Toutes les priorités</option>
                            <option value="basse" <?= $priorityFilter == 'basse' ? 'selected' : '' ?>>Basse</option>
                            <option value="moyenne" <?= $priorityFilter == 'moyenne' ? 'selected' : '' ?>>Moyenne</option>
                            <option value="haute" <?= $priorityFilter == 'haute' ? 'selected' : '' ?>>Haute</option>
                        </select>
                    </div>
                    
                    <div class="col-md-2">
                        <div class="d-grid gap-2 d-md-flex">
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-filter me-1"></i> Filtrer
                            </button>
                            <a href="index.php" class="btn btn-outline-secondary">
                                <i class="fas fa-times me-1"></i> Effacer
                            </a>
                        </div>
                    </div>
                </form>
            </div>
        </div>

        <!-- En-tête des tâches -->
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2 class="mb-0">
             
                Liste des Tâches
                <span class="badge bg-primary ms-2"><?= count($tasks) ?></span>
            </h2>
            <a href="add_task.php" class="btn btn-success">
               Nouvelle tâche
            </a>
        </div>

        <!-- Liste des tâches -->
        <?php if (empty($tasks)): ?>
            <div class="card text-center py-5">
                <div class="card-body">
                    <i class="fas fa-tasks fa-4x text-muted mb-3"></i>
                    <h3 class="card-title text-muted">Aucune tâche trouvée</h3>
                    <p class="card-text text-muted mb-4">Commencez par ajouter votre première tâche</p>
                    <a href="add_task.php" class="btn btn-primary btn-lg">
                        <i class="fas fa-plus-circle me-2"></i> Ajouter une tâche
                    </a>
                </div>
            </div>
        <?php else: ?>
            <div class="row row-cols-1 row-cols-md-2 row-cols-lg-3 g-4">
                <?php foreach ($tasks as $task): ?>
                    <?php
                    $isLate = isTaskLate($task);
                    $statusClass = getStatusClass($task['statut']);
                    $priorityClass = 'priority-' . $task['priorite'];
                    ?>
                    
                    <div class="col">
                        <div class="card task-card h-100 shadow-sm <?= $isLate ? 'late' : '' ?>">
                            <div class="card-body">
                                <!-- En-tête de la carte -->
                                <div class="d-flex justify-content-between align-items-start mb-3">
                                    <div class="flex-grow-1 me-3">
                                        <h5 class="card-title mb-1 text-truncate">
                                            <?= htmlspecialchars($task['titre']) ?>
                                        </h5>
                                        <div class="d-flex align-items-center gap-2">
                                            <span class="priority-badge <?= $priorityClass ?>">
                                                <i class="fas fa-flag me-1"></i>
                                                <?= ucfirst($task['priorite']) ?>
                                            </span>
                                            <span class="status-badge <?= $statusClass ?>">
                                                <?= $task['statut'] ?>
                                            </span>
                                        </div>
                                    </div>
                                    
                                    <!-- Actions rapides -->
                                    <div class="dropdown">
                                        <button class="btn btn-sm btn-outline-secondary" type="button" 
                                                data-bs-toggle="dropdown">
                                            
                                        </button>
                                        <ul class="dropdown-menu">
                                            <?php if ($task['statut'] !== 'terminée'): ?>
                                                <li>
                                                    <a class="dropdown-item" href="add_task.php?edit=<?= $task['id'] ?>">
                                                         Modifier
                                                    </a>
                                                </li>
                                            <?php endif; ?>
                                            <li>
                                                <a class="dropdown-item text-danger" 
                                                   href="index.php?delete=<?= $task['id'] ?>"
                                                   onclick="return confirm('Êtes-vous sûr de vouloir supprimer cette tâche ?')">
                                                   Supprimer
                                                </a>
                                            </li>
                                        </ul>
                                    </div>
                                </div>
                                
                                <!-- Description -->
                                <p class="card-text task-description text-muted mb-3">
                                    <?= htmlspecialchars($task['description']) ?>
                                </p>
                                
                                <!-- Informations -->
                                <div class="row g-2 mb-3">
                                    <div class="col-6">
                                        <div class="d-flex align-items-center text-muted">
                                            <i class="fas fa-calendar-alt me-2 text-primary"></i>
                                            <small>Limite: <?= date('d/m/Y', strtotime($task['date_limite'])) ?></small>
                                        </div>
                                    </div>
                                    <div class="col-6">
                                        <div class="d-flex align-items-center text-muted">
                                            <i class="fas fa-user me-2 text-primary"></i>
                                            <small class="text-truncate"><?= htmlspecialchars($task['responsable']) ?></small>
                                        </div>
                                    </div>
                                </div>
                                
                                <!-- Date de création -->
                                <div class="text-muted mb-3">
                                    <small>
                                        
                                        Créée le: <?= date('d/m/Y H:i', strtotime($task['date_creation'])) ?>
                                    </small>
                                </div>
                                
                                <!-- Alerte retard -->
                                <?php if ($isLate): ?>
                                    <div class="alert alert-warning late-warning py-2 mb-3" role="alert">
                                        
                                        <strong>Tâche en retard !</strong>
                                    </div>
                                <?php endif; ?>
                                
                                <!-- Bouton d'action -->
                                <div class="d-grid">
                                    <?php if ($task['statut'] === 'à faire'): ?>
                                        <a href="index.php?change_status=<?= $task['id'] ?>&status=en cours" 
                                           class="btn btn-primary btn-status">
                                           Démarrer
                                        </a>
                                    <?php elseif ($task['statut'] === 'en cours'): ?>
                                        <a href="index.php?change_status=<?= $task['id'] ?>&status=terminée" 
                                           class="btn btn-success btn-status">
                                             Terminer
                                        </a>
                                    <?php else: ?>
                                        <button class="btn btn-secondary btn-status" disabled>
                                            Terminée
                                        </button>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
        
        <!-- Statistiques rapides -->
        <?php if (!empty($tasks)): ?>
            <div class="row mt-5">
                <div class="col-12">
                    <div class="card shadow-sm">
                        <div class="card-body">
                            <h5 class="card-title mb-3">
                                Aperçu des statistiques
                            </h5>
                            <div class="row text-center">
                                <?php
                                $stats = calculateStatistics();
                                $statColors = [
                                    'total' => 'primary',
                                    'terminees' => 'success', 
                                    'pourcentage' => 'info',
                                    'en_retard' => 'danger'
                                ];
                                ?>
                                <div class="col-md-3 mb-3">
                                    <div class="stat-card p-3 bg-light rounded">
                                        <h3 class="text-<?= $statColors['total'] ?>"><?= $stats['total'] ?></h3>
                                        <p class="text-muted mb-0">Total des tâches</p>
                                    </div>
                                </div>
                                <div class="col-md-3 mb-3">
                                    <div class="stat-card p-3 bg-light rounded">
                                        <h3 class="text-<?= $statColors['terminees'] ?>"><?= $stats['terminees'] ?></h3>
                                        <p class="text-muted mb-0">Tâches terminées</p>
                                    </div>
                                </div>
                                <div class="col-md-3 mb-3">
                                    <div class="stat-card p-3 bg-light rounded">
                                        <h3 class="text-<?= $statColors['pourcentage'] ?>"><?= $stats['pourcentage'] ?>%</h3>
                                        <p class="text-muted mb-0">Taux de complétion</p>
                                    </div>
                                </div>
                                <div class="col-md-3 mb-3">
                                    <div class="stat-card p-3 bg-light rounded">
                                        <h3 class="text-<?= $statColors['en_retard'] ?>"><?= $stats['en_retard'] ?></h3>
                                        <p class="text-muted mb-0">Tâches en retard</p>
                                    </div>
                                </div>
                            </div>
                            <div class="text-center mt-2">
                                <a href="dashboard.php" class="btn btn-outline-primary">
                                    <i class="fas fa-chart-bar me-1"></i> Voir le tableau de bord complet
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        <?php endif; ?>
    </div>

    <!-- Footer -->
    <footer class="bg-dark text-white py-4 mt-5">
        <div class="container">
            <div class="row">
                <div class="col-md-6">
                    <h5>Gestion des Tâches</h5>
                    <p class="text-muted">Application de gestion des tâches - Projet PHP L2 GL</p>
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
        // Initialiser les tooltips
        document.addEventListener('DOMContentLoaded', function() {
            var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
            var tooltipList = tooltipTriggerList.map(function (tooltipTriggerEl) {
                return new bootstrap.Tooltip(tooltipTriggerEl);
            });
            
            // Auto-dismiss alerts after 5 seconds
            setTimeout(function() {
                var alerts = document.querySelectorAll('.alert');
                alerts.forEach(function(alert) {
                    var bsAlert = new bootstrap.Alert(alert);
                    bsAlert.close();
                });
            }, 5000);
        });
    </script>
</body>
</html>