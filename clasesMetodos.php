<?php
    class Calculadora {
        public $num1;
        public $num2;

        public function __construct($num1, $num2){
            $this->num1 = $num1;
            $this->num2 = $num2;
            /* Versión 2:
            if($this->num2 > $this->num1){
                $aux=$this->num2;
                $this->num2=$this->num1;
                $this->num1=$aux;
            } */
        }

        function ordenar(){
            if($this->num2 > $this->num1){
                $aux=$this->num2;
                $this->num2=$this->num1;
                $this->num1=$aux;
            }    
        }

        function suma(){
            return $this->num1 + $this->num2;
        }

        function resta(){
            $this->ordenar();
            return $this->num1 - $this->num2;
        }

        function multiplicacion(){
            return $this->num1 * $this->num2;
        }

        function division(){
            $this->ordenar();
            return $this->num1 / $this->num2;
        }
    }
?>