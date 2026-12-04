<?php

require_once __DIR__ . '/../Services/DestinationService.php';
require_once __DIR__ . '/../Services/CategoryService.php';

class HomeController
{
    private $destinationService;
    private $categoryService;

    public function __construct($destinationService, $categoryService)
    {
        $this->destinationService = $destinationService;
        $this->categoryService = $categoryService;
    }

    public function index()
    {
        $basePath = rtrim(dirname($_SERVER['SCRIPT_NAME']), '/\\');
        $destinations = $this->destinationService->getAll();
        $categories = $this->categoryService->getAll();

        require __DIR__ . '/../Views/index.php';
    }
}
