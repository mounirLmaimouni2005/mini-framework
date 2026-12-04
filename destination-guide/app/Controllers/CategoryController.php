<?php

require_once __DIR__ . '/../Services/CategoryService.php';
require_once __DIR__ . '/../Models/Category.php';

class CategoryController
{
    private $categoryService;

    public function __construct($categoryService)
    {
        $this->categoryService = $categoryService;
    }

    // Display categories page
    public function index()
    {
        $basePath = rtrim(dirname($_SERVER['SCRIPT_NAME']), '/\\');
        $categories = $this->categoryService->getAll();

        require __DIR__ . '/../Views/categories.php';
    }

    // Store a new category
    public function store()
    {
        $category = new Category(
            $_POST['name'] ?? '',
            $_POST['description'] ?? ''
        );

        $success = $this->categoryService->create($category);

        if (!$success) {
            http_response_code(400);
            echo 'Category name and description are required.';
            return;
        }

        $basePath = rtrim(dirname($_SERVER['SCRIPT_NAME']), '/\\');
        header('Location: ' . $basePath . '/categories');
        exit;
    }
}
