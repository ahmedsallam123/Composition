<?php

include "Engine.php";

class Car {

    public $engine;

    public function __construct(){
        $this->engine = new Engine();
    }

    public function startCar(){
        $this->engine->start();
    }

}

?>