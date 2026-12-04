<?php

class CategoryDAO{
    private $pdo;
    
    public function __construct($pdo){
        $this->pdo = $pdo;
    }


    // get all data ;
    public function getAll(){
        $sql = 'SELECT * FROM categories';
        $preparedData = $this->pdo->prepare($sql);
        $preparedData->execute();
        $categoriesData = $preparedData->fetchAll(PDO::FETCH_ASSOC);
        return $categoriesData;
    }



   // add new category
    public function create($Category){
       $sql = 'INSERT INTO categories( name , description) VALUES(:name , :description )';
       $preparedData  = $this->pdo->prepare($sql);

       return $preparedData->execute([
        ':name' => $Category->getName(),
        ':description' => $Category->getDescription()
       ]);

    }

}