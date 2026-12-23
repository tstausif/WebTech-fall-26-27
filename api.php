<?php
// Every AJAX call: api.php?action=meal_list. The list of actions is in routes/, one file per member.
// Reply: {"success": true, "data": ...} or {"success": false, "errors": {"field": "message"}}
ini_set('display_errors', '0'); // a PHP warning would break the JSON
require __DIR__ . '/core/bootstrap.php';

function reply(int $status, array $body): never
{
    http_response_code($status);
    header('Content-Type: application/json; charset=utf-8');
    echo json_encode($body, JSON_THROW_ON_ERROR);
    exit;
}

function refuse(int $status, string $message): never
{
    reply($status, ['success' => false, 'errors' => ['form' => $message]]);
}

try {
    $routes = routes('api');
    $action = $_GET['action'] ?? '';
    if (!is_string($action) || !isset($routes[$action])) {
        refuse(404, 'Unknown action');
    }
    [$httpMethod, $controller, $method, $access] = $routes[$action];
    if ($_SERVER['REQUEST_METHOD'] !== $httpMethod) {
        refuse(405, "Use $httpMethod for this action");
    }
    if ($access !== 'all' && !current_user()) {
        refuse(401, 'Please log in first');
    }
    if (!can_access($access)) {
        refuse(403, "Only a user with the role $access can do this");
    }
    reply(200, ['success' => true, 'data' => (new $controller())->$method()]);
} catch (ValidationError $error) {
    reply(422, ['success' => false, 'errors' => $error->errors]);
} catch (Throwable $error) {
    error_log((string) $error);
    refuse(500, 'Something went wrong on the server. Please try again.');
}
