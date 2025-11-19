<?php 

class Kapcsolattarto{

    private ?int $id;
    private string $termekAzonosito;
    private string $vNev;
    private string $kNev;
    private string $uNev;
    private string $tel;
    private string $email;


    public function __construct(string $termekAzonosito, string $vNev, string $kNev, string $uNev, string $tel, string $email){
        $this->setTermekAzonosito($termekAzonosito);
        $this->setVnev($vNev);
        $this->setKnev($kNev);
        $this->setUnev($uNev);
        $this->setTel($tel);
        $this->setEmail($email);

    }



    public function getId(): ?int{
        return $this->id;
    }
    public function getTermekAzonosito(): string{
        return $this->termekAzonosito;
    }
    public function getVnev(): string{
        return $this->vNev;
    }
    public function getKnev(): string{
        return $this->kNev;
    }
    public function getUnev(): string{
        return $this->uNev;
    }
    public function getTel(): string{
        return $this->tel;
    }
    public function getEmail(): string{
        return $this->email;
    }
        

    public function setId($id): void{
            $this->id = $id;
    }


    public function setTermekAzonosito($termekAzonosito): void{
            $this->termekAzonosito = $termekAzonosito;
    }

    public function setVnev($vNev): void{
        if(strlen(trim($vNev)) > 0){
            $this->vNev = $vNev;
        }
        else{
            throw new InvalidArgumentException("A vezetéknév megadása kötelező!");
        }
    }

    public function setKnev($kNev): void{
        if(strlen(trim($kNev)) > 0){
            $this->kNev = $kNev;
        }
        else{
            throw new InvalidArgumentException("A keresztnév megadása kötelező!");
        }
    }

    public function setUnev($uNev): void{
            $this->uNev = $uNev;
    }

    public function setTel($tel): void{
        if(strlen(trim($tel)) > 0){
            $this->tel = $tel;
        }
        else{
            throw new InvalidArgumentException("A telefonszám megadása kötelező!");
        }
    }
    
    public function setEmail($email): void{
        if(strlen(trim($email)) > 0){
            $this->email = $email;
        }
        else{
            throw new InvalidArgumentException("Az e-mail cím megadása kötelező!");
        }
    }
}