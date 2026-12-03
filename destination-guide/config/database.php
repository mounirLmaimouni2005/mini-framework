<?php

//properties;
class DatabaseConfig{
  private $dbname;
    private $host;
    private $root;
    private $password;

    public function __construct($dbname , $host , $root , $password){
      $this->dbname = $dbname;
      $this->host = $host;
      $this->root = $root;
      $this->password = $password;
    }

     public function getdbname(){
        return $this->dbname;
     }
     public function gethost(){
      return $this->host;
     }
    public function getroot(){
      return $this->root;
    }
    public function getpassword(){
      return $this->password;
    }

}





//connection;
 class DatabaseConnection{
    public $info;

    public function __construct(){
       $this->info = new DatabaseConfig('destination_guide','localhost','root','13737115');
    }

    public function connection(){
       $dsn = "mysql:host={$this->info->gethost()};dbname={$this->info->getdbname()};charset=utf8mb4";
       try{
           $pdo = new PDO($dsn,$this->info->getroot(),$this->info->getpassword());
           $pdo->setAttribute(PDO::ATTR_ERRMODE , PDO::ERRMODE_EXCEPTION);
           return $pdo;
       }catch(Exception $ers){
        $err =  $ers->getMessage();
        echo $err;
       }

    }
 }


 $connect = new DatabaseConnection();
 $connect->connection();


 