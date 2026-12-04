<?php



// 1. Load files
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../core/Router.php';

require_once __DIR__ . '/../app/Models/DAO/CategoryDAO.php';
require_once __DIR__ . '/../app/Models/DAO/DestinationDAO.php';

require_once __DIR__ . '/../app/Services/CategoryService.php';
require_once __DIR__ . '/../app/Services/DestinationService.php';

require_once __DIR__ . '/../app/Controllers/HomeController.php';
require_once __DIR__ . '/../app/Controllers/CategoryController.php';
require_once __DIR__ . '/../app/Controllers/DestinationController.php';


// 2. Database connection
$database = new DatabaseConnection();
$pdo = $database->connection();


// 3. Create DAO objects
$categoryDAO = new CategoryDAO($pdo);
$destinationDAO = new DestinationDAO($pdo);


// 4. Create Service objects
$categoryService = new CategoryService($categoryDAO);
$destinationService = new DestinationService($destinationDAO);


// 5. Create Controller objects
$homeController = new HomeController(
    $destinationService,
    $categoryService
);

$categoryController = new CategoryController($categoryService);
$destinationController = new DestinationController($destinationService);


// 6. Create Router
$router = new Router();


// 7. Register routes
$router->get('/', [$homeController, 'index']);
$router->get('/categories', [$categoryController, 'index']);

$router->post('/categories', [$categoryController, 'store']);
$router->post('/destinations', [$destinationController, 'store']);


// 8. Run Router
$router->dispatch();
