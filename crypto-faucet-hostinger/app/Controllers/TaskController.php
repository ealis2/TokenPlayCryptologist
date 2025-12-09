<?php
/**
 * Contrôleur Tasks - Tâches rémunérées
 */

namespace Controllers;

use Core\Auth;
use Core\Security;
use Models\Task;

class TaskController
{
    private Task $task;

    public function __construct()
    {
        $this->task = new Task();
    }

    /**
     * Liste des tâches disponibles
     */
    public function index(): array
    {
        $userId = Auth::id();
        $tasks = $this->task->getActive($userId);

        // Grouper par type (selon le schéma DB)
        $grouped = [
            'video_ad' => [],
            'ptc' => [],
            'survey' => [],
            'quiz' => [],
            'mini_game' => []
        ];

        foreach ($tasks as $task) {
            if (isset($grouped[$task['type']])) {
                $grouped[$task['type']][] = $task;
            }
        }

        return [
            'success' => true,
            'tasks' => $grouped
        ];
    }

    /**
     * Compléter une tâche
     */
    public function complete(string $id): array
    {
        $userId = Auth::id();
        $taskId = (int) $id;
        $ip = Security::getClientIp();

        $result = $this->task->complete($userId, $taskId, $ip);

        return $result;
    }

    /**
     * Historique des tâches
     */
    public function history(): array
    {
        $userId = Auth::id();
        $limit = min((int) ($_GET['limit'] ?? 50), 100);

        return [
            'success' => true,
            'completions' => $this->task->getHistory($userId, $limit)
        ];
    }
}
