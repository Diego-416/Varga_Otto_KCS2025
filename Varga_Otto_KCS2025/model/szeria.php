<?php

class Szeria {
private string $szeriaSzam;


public function __construct(string $szeriaSzam){
    $this->setSzeria($szeriaSzam);
}



public function getSzeria():string{
    return $this->szeriaSzam;
}

public function setSzeria($szeriaSzam):void{
    $this->szeriaSzam = $szeriaSzam;
}

}