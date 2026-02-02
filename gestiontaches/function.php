<?php
// function.php - Version JSON pour gestion des tâches

/**
 * Charge toutes les tâches depuis le fichier JSON
 * @return array Tableau des tâches
 */
function loadTasks() {
    $filename = 'data/tasks.json';
    
    // Créer le dossier s'il n'existe pas
    if (!is_dir('data')) {
        mkdir('data', 0777, true);
    }
    
    // Créer le fichier s'il n'existe pas
    if (!file_exists($filename)) {
        file_put_contents($filename, '[]');
        return [];
    }
    
    // Lire et décoder le JSON
    $json = file_get_contents($filename);
    $tasks = json_decode($json, true);
    
    // Retourner un tableau vide si le JSON est invalide
    if (!is_array($tasks)) {
        return [];
    }
    
    return $tasks;
}

/**
 * Sauvegarde une tâche (ajout ou modification)
 * @param array $taskData Données de la tâche
 * @param bool $isEdit True si modification, False si ajout
 * @return bool True si succès, False sinon
 */
function saveTask($taskData, $isEdit = false) {
    $tasks = loadTasks();
    
    if ($isEdit) {
        // Modification d'une tâche existante
        foreach ($tasks as &$task) {
            if ($task['id'] == $taskData['id']) {
                $task = $taskData;
                break;
            }
        }
    } else {
        // Ajout d'une nouvelle tâche
        $taskData['id'] = uniqid(); // ID unique
        $taskData['statut'] = 'à faire'; // Statut initial
        $taskData['date_creation'] = date('Y-m-d H:i:s'); // Date automatique
        
        $tasks[] = $taskData;
    }
    
    // Sauvegarde dans le fichier JSON
    $filename = 'data/tasks.json';
    return file_put_contents($filename, json_encode($tasks, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE)) !== false;
}

/**
 * Supprime une tâche par son ID
 * @param string $taskId ID de la tâche à supprimer
 * @return bool True si succès, False sinon
 */
function deleteTask($taskId) {
    $tasks = loadTasks();
    
    // Filtrer pour retirer la tâche
    $newTasks = array_filter($tasks, function($task) use ($taskId) {
        return $task['id'] !== $taskId;
    });
    
    // Réindexer le tableau
    $newTasks = array_values($newTasks);
    
    // Sauvegarder
    $filename = 'data/tasks.json';
    return file_put_contents($filename, json_encode($newTasks, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE)) !== false;
}

/**
 * Change le statut d'une tâche
 * @param string $taskId ID de la tâche
 * @param string $newStatus Nouveau statut
 * @return bool True si succès, False sinon
 */
function changeTaskStatus($taskId, $newStatus) {
    $tasks = loadTasks();
    $changed = false;
    
    foreach ($tasks as &$task) {
        if ($task['id'] == $taskId) {
            $task['statut'] = $newStatus;
            $changed = true;
            break;
        }
    }
    
    if ($changed) {
        $filename = 'data/tasks.json';
        return file_put_contents($filename, json_encode($tasks, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE)) !== false;
    }
    
    return false;
}

/**
 * Récupère une tâche par son ID
 * @param string $taskId ID de la tâche
 * @return array|null La tâche ou null si non trouvée
 */
function getTaskById($taskId) {
    $tasks = loadTasks();
    
    foreach ($tasks as $task) {
        if ($task['id'] == $taskId) {
            return $task;
        }
    }
    
    return null;
}

/**
 * Vérifie si une tâche est en retard
 * @param array $task La tâche à vérifier
 * @return bool True si en retard, False sinon
 */
function isTaskLate($task) {
    // Une tâche terminée n'est jamais en retard
    if ($task['statut'] === 'terminée') {
        return false;
    }
    
    // Comparer la date limite avec aujourd'hui
    $today = date('Y-m-d');
    $dueDate = $task['date_limite'];
    
    return $dueDate < $today;
}

/**
 * Retourne la classe CSS selon le statut
 * @param string $status Le statut de la tâche
 * @return string La classe CSS
 */
function getStatusClass($status) {
    switch ($status) {
        case 'à faire':
            return 'status-todo';
        case 'en cours':
            return 'status-inprogress';
        case 'terminée':
            return 'status-done';
        default:
            return '';
    }
}

/**
 * Calcule les statistiques des tâches
 * @return array Tableau de statistiques
 */
function calculateStatistics() {
    $tasks = loadTasks();
    
    $stats = [
        'total' => count($tasks),
        'terminees' => 0,
        'en_retard' => 0,
        'par_statut' => [
            'à faire' => 0,
            'en cours' => 0,
            'terminée' => 0
        ],
        'par_priorite' => [
            'basse' => 0,
            'moyenne' => 0,
            'haute' => 0
        ]
    ];
    
    foreach ($tasks as $task) {
        // Tâches terminées
        if ($task['statut'] === 'terminée') {
            $stats['terminees']++;
        }
        
        // Tâches en retard
        if (isTaskLate($task)) {
            $stats['en_retard']++;
        }
        
        // Par statut
        if (isset($stats['par_statut'][$task['statut']])) {
            $stats['par_statut'][$task['statut']]++;
        }
        
        // Par priorité
        if (isset($stats['par_priorite'][$task['priorite']])) {
            $stats['par_priorite'][$task['priorite']]++;
        }
    }
    
    // Pourcentage de tâches terminées
    $stats['pourcentage'] = $stats['total'] > 0 
        ? round(($stats['terminees'] / $stats['total']) * 100, 1)
        : 0;
    
    return $stats;
}

/**
 * Recherche et filtre les tâches
 * @param string $search Terme de recherche
 * @param string $statusFilter Filtre par statut
 * @param string $priorityFilter Filtre par priorité
 * @return array Tâches filtrées
 */
function searchTasks($search, $statusFilter, $priorityFilter) {
    $tasks = loadTasks();
    
    $filteredTasks = array_filter($tasks, function($task) use ($search, $statusFilter, $priorityFilter) {
        // Filtre par recherche
        if (!empty($search)) {
            $inTitle = stripos($task['titre'], $search) !== false;
            $inDescription = stripos($task['description'], $search) !== false;
            if (!$inTitle && !$inDescription) {
                return false;
            }
        }
        
        // Filtre par statut
        if (!empty($statusFilter) && $task['statut'] !== $statusFilter) {
            return false;
        }
        
        // Filtre par priorité
        if (!empty($priorityFilter) && $task['priorite'] !== $priorityFilter) {
            return false;
        }
        
        return true;
    });
    
    return array_values($filteredTasks);
}
?>