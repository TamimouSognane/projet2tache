<?php
session_start();
require_once 'function.php';

$stats = calculateStatistics();
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tableau de Bord</title>
    
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <!-- Chart.js pour les graphiques -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    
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
        
        .stat-card {
            border-radius: 15px;
            overflow: hidden;
            transition: transform 0.3s, box-shadow 0.3s;
            border: none;
        }
        
        .stat-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 20px rgba(0,0,0,0.15) !important;
        }
        
        .stat-icon {
            width: 60px;
            height: 60px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 24px;
        }
        
        .chart-container {
            background: white;
            border-radius: 15px;
            padding: 25px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.08);
            height: 100%;
        }
        
        .chart-title {
            color: #2c3e50;
            font-weight: 600;
            margin-bottom: 20px;
            padding-bottom: 10px;
            border-bottom: 2px solid #f8f9fa;
        }
        
        .progress-bar-custom {
            border-radius: 10px;
            overflow: hidden;
            height: 25px;
        }
        
        .info-box {
            background: linear-gradient(135deg, #667eea15 0%, #764ba215 100%);
            border-radius: 10px;
            padding: 20px;
            margin-bottom: 20px;
        }
        
        .legend-item {
            display: inline-flex;
            align-items: center;
            margin-right: 20px;
            margin-bottom: 10px;
        }
        
        .legend-color {
            width: 15px;
            height: 15px;
            border-radius: 3px;
            margin-right: 8px;
        }
        
        .summary-card {
            border-left: 5px solid var(--bs-primary);
            background: #f8f9fa;
        }
        
        @media (max-width: 768px) {
            .chart-container {
                margin-bottom: 20px;
            }
            
            .stat-card {
                margin-bottom: 15px;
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
                            Accueil
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="add_task.php">
                           Ajouter une tâche
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link active" href="dashboard.php">
                           Tableau de bord
                        </a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <div class="container py-4">
        <!-- Titre principal -->
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h1 class="h2 mb-0">
              
                Tableau de Bord
            </h1>
            <div class="text-muted">
                <small>Mis à jour: <?= date('d/m/Y H:i') ?></small>
            </div>
        </div>
        
        <!-- Messages d'alerte -->
        <?php if (isset($_SESSION['message'])): ?>
            <div class="alert alert-success alert-dismissible fade show mb-4" role="alert">
                <i class="fas fa-check-circle me-2"></i>
                <?= $_SESSION['message']; ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                <?php unset($_SESSION['message']); ?>
            </div>
        <?php endif; ?>
        
        <!-- Résumé rapide -->
        <div class="row mb-4">
            <div class="col-12">
                <div class="card summary-card shadow-sm">
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-8">
                                <h5 class="card-title mb-2">
                                    
                                    Aperçu global
                                </h5>
                                <p class="card-text text-muted mb-0">
                                    <?php if ($stats['total'] == 0): ?>
                                        Aucune tâche n'a été créée pour le moment.
                                    <?php elseif ($stats['pourcentage'] == 100): ?>
                                        Félicitations ! Toutes les tâches sont terminées.
                                    <?php elseif ($stats['en_retard'] > 0): ?>
                                        Attention ! <?= $stats['en_retard'] ?> tâche(s) sont en retard.
                                    <?php else: ?>
                                        Progression globale : <?= $stats['pourcentage'] ?>% de tâches terminées.
                                    <?php endif; ?>
                                </p>
                            </div>
                            <div class="col-md-4 text-md-end">
                                <div class="h4 mb-0">
                                    <span class="badge bg-primary fs-6">Total: <?= $stats['total'] ?> tâches</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Cartes de statistiques -->
        <div class="row mb-5">
            <div class="col-md-3 col-sm-6 mb-4">
                <div class="card stat-card shadow-sm border-0">
                    <div class="card-body text-center">
                        <div class="stat-icon bg-primary bg-opacity-10 text-primary mb-3 mx-auto">
                            
                        </div>
                        <h3 class="card-title mb-1"><?= $stats['total'] ?></h3>
                       
                        <small class="text-muted">
                           
                            Nombre total de tâches créées
                        </small>
                    </div>
                </div>
            </div>
            
            <div class="col-md-3 col-sm-6 mb-4">
                <div class="card stat-card shadow-sm border-0">
                    <div class="card-body text-center">
                        <div class="stat-icon bg-success bg-opacity-10 text-success mb-3 mx-auto">
                           
                        </div>
                        <h3 class="card-title mb-1"><?= $stats['terminees'] ?></h3>
                        
                        <small class="text-muted">
                        
                            Tâches avec statut "terminée"
                        </small>
                    </div>
                </div>
            </div>
            
            <div class="col-md-3 col-sm-6 mb-4">
                <div class="card stat-card shadow-sm border-0">
                    <div class="card-body text-center">
                        <div class="stat-icon bg-info bg-opacity-10 text-info mb-3 mx-auto">
                          
                        </div>
                        <h3 class="card-title mb-1"><?= $stats['pourcentage'] ?>%</h3>
                        
                        <small class="text-muted">
                            
                            Pourcentage de tâches terminées
                        </small>
                    </div>
                </div>
            </div>
            
            <div class="col-md-3 col-sm-6 mb-4">
                <div class="card stat-card shadow-sm border-0">
                    <div class="card-body text-center">
                        <div class="stat-icon bg-danger bg-opacity-10 text-danger mb-3 mx-auto">
                            
                        </div>
                        <h3 class="card-title mb-1"><?= $stats['en_retard'] ?></h3>
                       
                        <small class="text-muted">
                          
                            Tâches non terminées après la date limite
                        </small>
                    </div>
                </div>
            </div>
        </div>

        <!-- Graphiques -->
       

        <!-- Tableau détaillé -->
        <div class="row mb-5">
            <div class="col-12">
                <div class="chart-container">
                    <h3 class="chart-title">
                        
                        Vue détaillée par statut
                    </h3>
                    
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead class="table-light">
                                <tr>
                                    <th>Statut</th>
                                    <th>Nombre</th>
                                    <th>Pourcentage</th>
                                    <th>Progression</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($stats['par_statut'] as $statut => $nombre): ?>
                                    <tr>
                                        <td>
                                            <span class="badge 
                                                <?= $statut === 'à faire' ? 'bg-danger' : 
                                                  ($statut === 'en cours' ? 'bg-warning' : 'bg-success') ?>">
                                                <?= $statut ?>
                                            </span>
                                        </td>
                                        <td class="fw-bold"><?= $nombre ?></td>
                                        <td>
                                            <?= $stats['total'] > 0 ? round(($nombre / $stats['total']) * 100, 1) : 0 ?>%
                                        </td>
                                        <td>
                                            <div class="progress" style="height: 8px;">
                                                <div class="progress-bar 
                                                    <?= $statut === 'à faire' ? 'bg-danger' : 
                                                      ($statut === 'en cours' ? 'bg-warning' : 'bg-success') ?>" 
                                                    style="width: <?= $stats['total'] > 0 ? ($nombre / $stats['total'] * 100) : 0 ?>%">
                                                </div>
                                            </div>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <!-- Bouton de retour -->
        <div class="row">
            <div class="col-12 text-center">
                <a href="index.php" class="btn btn-primary btn-lg px-5">
                    Retour à la liste des tâches
                </a>
            </div>
        </div>
    </div>

    <!-- Footer -->
    <footer class="bg-dark text-white py-4 mt-5">
        <div class="container">
            <div class="row">
                <div class="col-md-6">
                    <h5></i>Gestion des Tâches</h5>
                    <p class="text-muted mb-0">Application de gestion des tâches - Projet PHP L2 GL</p>
                </div>
                <div class="col-md-6 text-md-end">
                    <p class="mb-0">
                       
                        <?= date('Y') ?> - 
                        
                        Système de gestion JSON
                    </p>
                </div>
            </div>
        </div>
    </footer>

    <!-- Bootstrap JS Bundle -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>
    
    <!-- Scripts pour les graphiques -->
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Données pour les graphiques
            const statusData = {
                labels: ['À faire', 'En cours', 'Terminée'],
                datasets: [{
                    data: [
                        <?= $stats['par_statut']['à faire'] ?>,
                        <?= $stats['par_statut']['en cours'] ?>,
                        <?= $stats['par_statut']['terminée'] ?>
                    ],
                    backgroundColor: [
                        '#e74c3c', // Rouge pour "À faire"
                        '#f39c12', // Orange pour "En cours"
                        '#2ecc71'  // Vert pour "Terminée"
                    ],
                    borderWidth: 2,
                    borderColor: '#fff'
                }]
            };
            
            const priorityData = {
                labels: ['Haute', 'Moyenne', 'Basse'],
                datasets: [{
                    data: [
                        <?= $stats['par_priorite']['haute'] ?>,
                        <?= $stats['par_priorite']['moyenne'] ?>,
                        <?= $stats['par_priorite']['basse'] ?>
                    ],
                    backgroundColor: [
                        '#e74c3c', // Rouge pour "Haute"
                        '#f39c12', // Orange pour "Moyenne"
                        '#2ecc71'  // Vert pour "Basse"
                    ],
                    borderWidth: 2,
                    borderColor: '#fff'
                }]
            };
            
            // Options communes
            const chartOptions = {
                responsive: true,
                maintainAspectRatio: true,
                plugins: {
                    legend: {
                        position: 'bottom',
                        labels: {
                            padding: 20,
                            usePointStyle: true,
                            font: {
                                size: 12
                            }
                        }
                    },
                    tooltip: {
                        callbacks: {
                            label: function(context) {
                                let label = context.label || '';
                                if (label) {
                                    label += ': ';
                                }
                                label += context.raw;
                                return label;
                            }
                        }
                    }
                }
            };
            
            // Graphique des statuts
            const statusCtx = document.getElementById('statusChart').getContext('2d');
            if (statusCtx) {
                new Chart(statusCtx, {
                    type: 'doughnut',
                    data: statusData,
                    options: {
                        ...chartOptions,
                        plugins: {
                            ...chartOptions.plugins,
                            title: {
                                display: true,
                                text: 'Répartition par statut',
                                font: {
                                    size: 14
                                }
                            }
                        }
                    }
                });
            }
            
            // Graphique des priorités
            const priorityCtx = document.getElementById('priorityChart').getContext('2d');
            if (priorityCtx) {
                new Chart(priorityCtx, {
                    type: 'pie',
                    data: priorityData,
                    options: {
                        ...chartOptions,
                        plugins: {
                            ...chartOptions.plugins,
                            title: {
                                display: true,
                                text: 'Répartition par priorité',
                                font: {
                                    size: 14
                                }
                            }
                        }
                    }
                });
            }
            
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