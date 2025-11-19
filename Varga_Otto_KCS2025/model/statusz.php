<?php 

class Statusz{
    private int $id;
    private string $statusz;
    private string $szin;

    public function __construct(int $id,string $statusz, string $szin){
        $this->setID($id);
        $this->setStatusz($statusz);
        $this->setSzin($szin);
    }
    



    public function getStatusz(): string{
        return $this->statusz;
    }
    public function getID(): string{
        return $this->id;
    }
    public function getSzin(): string{
        return $this->szin;
    }
    

    public function setID($id): void{
            $this->id = $id;
    }

    public function setStatusz($statusz): void{
        if(strlen(trim($statusz)) > 0){
            $this->statusz = $statusz;
        }
        else{
            throw new InvalidArgumentException("A státusz megadasa kotelezo!");
        }

    }

    public function setSzin($szin): void{
        if(strlen(trim($szin)) > 0){
            $this->szin = $szin;
        }
        else{
            throw new InvalidArgumentException("A státusz megadasa kotelezo!");
        }

    }

}