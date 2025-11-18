<?php

require_once __DIR__. '/../helpers/logger.php';

class Database{

    private $host = 'localhost';
    private $user = 'root';
    private $pass = 'kaizen';
    private $db = 'prueba_tecnica';
    private $conn;

    public function __construct(){
        $this->connect();
    }

    private function connect(){
        try{

            $this->conn = new PDO("mysql:host={$this->host};dbname={$this->db};charset=utf8", $this->user, $this->pass);
            $this->conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);


        } catch(PDOException $e){
            log_errors("Problema en conexión a BD". $e->getMessage());
        }
    }


    public function getConnection(){
        return $this->conn;
    }


}


?>