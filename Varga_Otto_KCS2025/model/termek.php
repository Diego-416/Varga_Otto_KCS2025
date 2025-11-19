<?php 

class Termek{

    private ?int $id;
    private string $szeriaSzam;
    private string $gyarto;
    private string $tipus;
    private ?string $leadasDatum;
    private ?string $statusz;
    private ?string $statuszValtozas;

    public function __construct( string $szeriaSzam, string $gyarto, string $tipus,?int $id = null, ?string $leadasDatum = null, ?string $statusz = null, ?string $statuszValtozas = null){
        $this->setId($id);
        $this->setSzeriaSzam($szeriaSzam);
        $this->setGyarto($gyarto);
        $this->setTipus($tipus);
        $this->setLeadasDatum($leadasDatum);
        $this->setStatusz($statusz);
        $this->setStatuszValtozas($statuszValtozas);
    }
    


    public function getId(): ?int{
        return $this->id;
    }

    public function getSzeriaSzam(): string{
        return $this->szeriaSzam;
    }
    public function getGyarto(): string{
        return $this->gyarto;
    }
    public function getTipus(): string{
        return $this->tipus;
    }
    public function getLeadasDatum(): string{
        return $this->leadasDatum;
    }
    public function getStatusz(): string{
        return $this->statusz;
    }
    public function getStatuszValtozas(): string{
        return $this->statuszValtozas;
    }
    
    public function setId($id):void {
        $this->id = $id;
    }
   
    public function setSzeriaSzam($szeriaSzam): void{
        if(strlen(trim($szeriaSzam)) > 0){
            $this->szeriaSzam = $szeriaSzam;
        }
        else{
            throw new InvalidArgumentException("A szériaszám megadása kötelező!");
        }
    }

    public function setGyarto($gyarto): void{
        if(strlen(trim($gyarto)) > 0){
            $this->gyarto = $gyarto;
        }
        else{
            throw new InvalidArgumentException("A gyártó megadása kötelező!");
        }
    }

    public function setTipus($tipus): void{
        if(strlen(trim($tipus)) > 0){
            $this->tipus = $tipus;
        }
        else{
            throw new InvalidArgumentException("A típus megadása kötelező!");
        }
    }

    public function setLeadasDatum($leadasDatum): void{
        $this->leadasDatum = $leadasDatum;
    }

    public function setStatusz($statusz): void{
        $this->statusz = $statusz;
    }

    public function setStatuszValtozas($statuszValtozas): void{
        $this->statuszValtozas = $statuszValtozas;
    }

}