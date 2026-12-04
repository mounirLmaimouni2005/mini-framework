
<?php

// class properties

class Destination{
    private $id;
    private $name;
    private $description;
    private $category_id;
    
    public function __construct($id,$name,$description,$category_id){
        $this->id = $id;
        $this->name= $name;
        $this->description = $description;
        $this->category_id = $category_id;
    }

        public function getid(){
            return $this->id;
        } 
        public function getname(){
            return $this->name;
        }
        public function getdescription(){
            return $this->description;
        }

       public function getcategory_id(){
         return $this->category_id;
       }
 }






























?>
