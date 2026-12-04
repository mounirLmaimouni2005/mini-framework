<?php

class DestinationDAO {
  private $pdo;

  public function __construct($pdo){
      $this->pdo = $pdo;
  }

  public function getAll(){
       $sql = 'SELECT
                    destinations.id,
                    destinations.name,
                    destinations.description,
                    categories.name AS category_name
                FROM destinations
                INNER JOIN categories
                    ON destinations.category_id = categories.id';

      $preparedData = $this->pdo->prepare($sql);
      $preparedData->execute();
      $data = $preparedData->fetchAll(PDO::FETCH_ASSOC);
      return $data;
  }


  
  public function create($Destination){
       $sql = 'INSERT INTO destinations(name ,  description ,category_id  )
                VALUES(:name , :description , :category_id)';

        $prepareddata = $this->pdo->prepare($sql);
        return $prepareddata->execute([
           ':name' => $Destination->getname(),
           ':description' => $Destination->getdescription(),
           ':category_id' =>$Destination->getcategory_id()
        ]);
  }

}






































?>