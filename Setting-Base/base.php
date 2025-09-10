<?php

class Connexion {
    public $localhost = 'localhost';
    public $base_name = 'fashion_fusion';
    public $username = 'root';
    public $password = '';

    private $pdo;

    public function BaseConnexion(){
        try {
            $this->pdo = new PDO("mysql:dbname=". $this->base_name .";host=". $this->localhost, $this->username, $this->password);
            $this->pdo->setAttribute(PDO:: ATTR_ERRMODE, PDO:: ERRMODE_EXCEPTION);
            // echo "Connecter";
        } catch (PDOException $e) {
            echo "ERROR : ".$e->getMessage();
        }
    }

    public function __construct()
    {
        $this->BaseConnexion();
    }

    public function getPDO(){
        return $this->pdo;
    }
}

// $connexion = new Connexion();

?>