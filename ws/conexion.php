<?php

require("config.php");
class Conexion{
	
	protected $conexion_db;
	
	public function __construct(){
		
		try{
			//se crea el objeto de tipo conexión
			$this->conexion_db = new PDO(
                "mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=" . DB_CHARSET, DB_USER, DB_PASS
            );
			
            $this->conexion_db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
			
			}catch(Exception $e){
				
				die("Error en la conexión: " . $e->getMessage() . 
                " en la línea " . $e->getLine());
				
			}
			
		}

        public function getConection (){
            return $this ->conexion_db;
        }
}
?>