<?php
/**
 * Router API - Gestion des routes REST
 */

namespace Core;

class Router
{
    private array $routes = [];
    private array $middleware = [];

    /**
     * Enregistre une route GET
     */
    public function get(string $path, callable $handler): self
    {
        $this->routes['GET'][$path] = $handler;
        return $this;
    }

    /**
     * Enregistre une route POST
     */
    public function post(string $path, callable $handler): self
    {
        $this->routes['POST'][$path] = $handler;
        return $this;
    }

    /**
     * Enregistre une route PUT
     */
    public function put(string $path, callable $handler): self
    {
        $this->routes['PUT'][$path] = $handler;
        return $this;
    }

    /**
     * Enregistre une route DELETE
     */
    public function delete(string $path, callable $handler): self
    {
        $this->routes['DELETE'][$path] = $handler;
        return $this;
    }

    /**
     * Ajoute un middleware global
     */
    public function use(callable $middleware): self
    {
        $this->middleware[] = $middleware;
        return $this;
    }

    /**
     * Dispatch la requête
     */
    public function dispatch(): void
    {
        $method = $_SERVER['REQUEST_METHOD'];
        $uri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);

        // Supprimer le préfixe /api si présent
        $uri = preg_replace('#^/api#', '', $uri);

        // Headers JSON
        header('Content-Type: application/json; charset=utf-8');
        header('X-Content-Type-Options: nosniff');
        header('X-Frame-Options: DENY');

        // CORS (ajuster selon besoin)
        header('Access-Control-Allow-Origin: ' . SITE_URL);
        header('Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS');
        header('Access-Control-Allow-Headers: Content-Type, Authorization, X-CSRF-Token');

        if ($method === 'OPTIONS') {
            http_response_code(200);
            exit;
        }

        // Exécuter les middlewares
        foreach ($this->middleware as $middleware) {
            $result = $middleware();
            if ($result === false) {
                return;
            }
        }

        // Chercher la route correspondante
        $handler = null;
        $params = [];

        if (isset($this->routes[$method])) {
            foreach ($this->routes[$method] as $route => $routeHandler) {
                $pattern = $this->convertRouteToRegex($route);
                if (preg_match($pattern, $uri, $matches)) {
                    $handler = $routeHandler;
                    // Extraire les paramètres nommés
                    array_shift($matches);
                    $params = $matches;
                    break;
                }
            }
        }

        if ($handler) {
            try {
                $response = call_user_func_array($handler, $params);
                $this->sendResponse($response);
            } catch (\Exception $e) {
                $this->sendError(500, DEBUG_MODE ? $e->getMessage() : 'Erreur interne du serveur');
            }
        } else {
            $this->sendError(404, 'Route non trouvée');
        }
    }

    /**
     * Convertit une route en regex
     */
    private function convertRouteToRegex(string $route): string
    {
        $pattern = preg_replace('/\{([a-zA-Z_]+)\}/', '([^/]+)', $route);
        return '#^' . $pattern . '$#';
    }

    /**
     * Envoie une réponse JSON
     */
    public function sendResponse(array $data, int $code = 200): void
    {
        http_response_code($code);
        echo json_encode($data, JSON_UNESCAPED_UNICODE);
        exit;
    }

    /**
     * Envoie une erreur JSON
     */
    public function sendError(int $code, string $message): void
    {
        http_response_code($code);
        echo json_encode(['error' => true, 'message' => $message], JSON_UNESCAPED_UNICODE);
        exit;
    }

    /**
     * Récupère les données JSON de la requête
     */
    public static function getJsonInput(): array
    {
        $input = file_get_contents('php://input');
        $data = json_decode($input, true);
        return is_array($data) ? $data : [];
    }

    /**
     * Middleware d'authentification
     */
    public static function authMiddleware(): bool
    {
        if (!Auth::check()) {
            http_response_code(401);
            echo json_encode(['error' => true, 'message' => 'Non authentifié']);
            exit;
            return false;
        }
        return true;
    }

    /**
     * Middleware admin
     */
    public static function adminMiddleware(): bool
    {
        if (!Auth::isAdmin()) {
            http_response_code(403);
            echo json_encode(['error' => true, 'message' => 'Accès refusé']);
            exit;
            return false;
        }
        return true;
    }

    /**
     * Middleware rate limiting
     */
    public static function rateLimitMiddleware(): bool
    {
        if (!Security::checkRateLimit('api')) {
            http_response_code(429);
            echo json_encode(['error' => true, 'message' => 'Trop de requêtes']);
            exit;
            return false;
        }
        return true;
    }
}
