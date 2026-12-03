<?php
 class connectdatabase{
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

    public function connection(){
       $dsn = "mysql:host={$this->host};dbname={$this->dbname};charset=utf8mb4";
       try{
           $pdo = new PDO($dsn,$this->root,$this->password);
           $pdo->setAttribute(PDO::ATTR_ERRMODE , PDO::ERRMODE_EXCEPTION);
       }catch(Exception $ers){
        $err =  $ers->getMessage();
        echo $err;
       }

    }
 }


 $password = getenv('DB_PASSWORD');
 if ($password === false) {
    throw new RuntimeException('DB_PASSWORD environment variable is not set.');
 }

 $connect = new connectdatabase('destination_guide','localhost','root',$password);
 $connect->connection();