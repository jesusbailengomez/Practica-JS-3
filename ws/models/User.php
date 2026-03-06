<?php
    class User implements ItoJson{
        public $nombre;
        public $apellidos;
        public $pass;
        public $telefono;
        public $email;
        public $sexo;

        public function __construct($nombre,$apellidos,$pass,$telefono,$email,$sexo)
        {
            $this->nombre = $nombre;
            $this->apellidos = $apellidos;
            $this->pass = $pass;
            $this->telefono = $telefono;
            $this->email = $email;
            $this->sexo = $sexo;
            
        }

        public function toJson()
        {
            return json_encode(get_object_vars($this));
        }

        public function getNombre(){
            return $this->nombre;
        }
        public function getApellidos(){
            return $this->apellidos;
        }
        public function getPass(){
            return $this->pass;
        }
        public function getTelefono(){
            return $this->telefono;
        }
        public function getEmail(){
            return $this->email;
        }
        public function getSexo(){
            return $this->sexo;
        }

        public function setNombre($nombre){
            $this->nombre = $nombre;
        }
        public function setApellidos($apellidos){
            $this->apellidos = $apellidos;
        }
        public function setPass($pass){
            $this->pass = $pass;
        }
        public function setTelefono($telefono){
            $this->telefono = $telefono;
        }
        public function setEmail($email){
            $this->email = $email;
        }
        public function setSexo($sexo){
            $this->sexo = $sexo;
        }
    }