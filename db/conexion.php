<?php
    include_once "../../config/config.php";
    class Conexion{
        private $db;
        public function __construct(){
            
            try {
                $dns="mysql:host=".HOST."; dbname=".DB.";".CHARSET;
                $this->db= new PDO($dns, USER, PASS);
                $this->db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            }catch(PDOException $e){
                echo "Conexión fallida por: ".$e->getMessage();
            }
        }
        public function get_conexion(){
            return $this->db;
        }
    }
?>