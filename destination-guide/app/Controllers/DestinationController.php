<?php

require_once __DIR__ . '/../Services/DestinationService.php';
require_once __DIR__ . '/../Models/Destination.php';

class DestinationController
{
    private $destinationService;

    public function __construct($destinationService)
    {
        $this->destinationService = $destinationService;
    }

    public function store()
    {
        $destination = new Destination(
            null,
            $_POST['name'] ?? '',
            $_POST['description'] ?? '',
            $_POST['category_id'] ?? ''
        );

        $success = $this->destinationService->create($destination);

        if (!$success) {
            http_response_code(400);
            echo 'Destination name, description, and category are required.';
            return;
        }

        $basePath = rtrim(dirname($_SERVER['SCRIPT_NAME']), '/\\');
        header('Location: ' . $basePath . '/');
        exit;
    }
}
