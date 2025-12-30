<?php
header("Content-Type: application/json");

// Get service & action
$service = $_POST['service'] ?? '';
$action  = $_POST['action'] ?? '';

try {
    switch ($service) {

        case 'diagnostics':
            require_once __DIR__ . '/services/diagnostics/DiagnosticsController.php';
            $controller = new DiagnosticsController();
            break;

        default:
            throw new Exception("Invalid service");
    }

    if (!method_exists($controller, $action)) {
        throw new Exception("Invalid action");
    }

    $response = $controller->$action();
    echo json_encode($response);

} catch (Exception $e) {
    echo json_encode([
        'status' => 'error',
        'message' => $e->getMessage()
    ]);
}
