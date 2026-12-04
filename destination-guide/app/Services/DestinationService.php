<?php
   require_once __DIR__ . '/../Models/DAO/DestinationDAO.php';
class DestinationService{
    private $destinationDAO;
    public function __construct($destinationsDAO){
       $this->destinationDAO = $destinationsDAO;
    }

    public function getAll(){
         $destinations = $this->destinationDAO->getAll();
         $validDestination = [];

         foreach($destinations as $destination){
             if(
                !empty($destination['id']) &&
                !empty($destination['name']) &&
                !empty($destination['description'])&&
                !empty($destination['category_name'])
             ){
                $validDestination[] = $destination;
             }

         }
           return $validDestination; 
    }



    public function create($destination){
        if(
            empty($destination->getname()) ||
            empty($destination->getdescription()) ||
            empty($destination->getcategory_id())
        ){
            return false;
        }

        return $this->destinationDAO->create($destination);
    }

}