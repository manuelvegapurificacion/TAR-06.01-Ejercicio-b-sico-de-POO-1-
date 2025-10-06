<?php
    class Calculadora {
        public $num1;
        public $num2;

        public function __construct($num1, $num2){
            $this->num1 = $num1;
            $this->num2 = $num2;
        }

        private function ordenar($num1, $num2){
            if($num2 > $num1){
                $aux=$num2;
                $this->num2=$num1;
                $this->num1=$aux;
            }    
        }

        public function suma(){
            return $this->num1 + $this->num2;
        }

        public function resta(){
            $this->ordenar($this->num1, $this->num2);
            return $this->num1 - $this->num2;
        }

        public function multiplicacion(){
            return $this->num1 * $this->num2;
        }

        public function division(){
            $this->ordenar($this->num1, $this->num2);
            return $this->num1 / $this->num2;
        }
    }
?>