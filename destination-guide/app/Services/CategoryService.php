<?php



require_once __DIR__ . '/../Models/DAO/CategoryDAO.php';

class CategoryService
{
    private $categoryDAO;

    public function __construct($categoryDAO)
    {
        $this->categoryDAO = $categoryDAO;
    }

    // Get all categories
    public function getAll()
    {
        $categories = $this->categoryDAO->getAll();

        $validCategories = [];

        foreach ($categories as $category) {

            if (
                !empty($category['id']) &&
                !empty($category['name']) &&
                !empty($category['description'])
            ) {
                $validCategories[] = $category;
            }
        }

        return $validCategories;
    }

    // Create a new category
    public function create($category)
    {
        if (
            empty($category->getName()) ||
            empty($category->getDescription())
        ) {
            return false;
        }

        return $this->categoryDAO->create($category);
    }
}
