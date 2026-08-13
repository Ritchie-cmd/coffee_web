<?php

class Db{
    private $host = "localhost";
    private $user = "root";
    private $dbpassword = "";
    private $database = "coffee_shop_db";

    public function connect(){
        try{
            $dsn = "mysql:host={$this->host};dbname={$this->database};charset=utf8mb4";
            return new PDO($dsn, $this->user, $this->dbpassword);
        }catch(PDOEcxeption $e){
            echo 'Connection error' . $e->getMessage();
        }
    }
}
?>

