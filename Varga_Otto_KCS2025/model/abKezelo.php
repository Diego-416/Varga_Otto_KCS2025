<?php 

include_once("termek.php");

class AbKezelo{

    public static function getSzerviz():array{

        $con = new mysqli("127.0.0.1", "root", "", "VARGA_OTTO_KCS2025");
        $stmt = $con->prepare("SELECT Termek.ID, SzeriaSzam, Gyarto, Tipus, LeadasDatum, Termek.Statusz, StatuszValtozas FROM Termek LEFT JOIN Statusz ON Termek.Statusz = Statusz.Statusz ORDER BY Statusz.ID;");
        $stmt->execute();
        $stmt->bind_result($id, $szeriaSzam, $gyarto, $tipus, $leadasDatum, $statusz, $statuszValtozas);

        $termekek = [];

        while($stmt->fetch()){
            $termek = new Termek($szeriaSzam, $gyarto, $tipus, $id, $leadasDatum, $statusz, $statuszValtozas);
            $termekek[] = $termek;
        }

        $stmt->close();
        $con->close();

        return $termekek;
    }

    public static function getStatusz():array {
        $con = new mysqli("127.0.0.1", "root", "", "VARGA_OTTO_KCS2025");
        $stmt = $con->prepare("SELECT * FROM Statusz ORDER BY ID;");
        $stmt->execute();
        $stmt->bind_result($id, $statusz, $szin);

        $statuszok = [];

        while($stmt->fetch()){
            $statusz = new Statusz($id, $statusz, $szin);
            $statuszok[] = $statusz;
        }

        $stmt->close();
        $con->close();

        return $statuszok;
    }

    public static function getSzeria():array {
        $con = new mysqli("127.0.0.1", "root", "", "VARGA_OTTO_KCS2025");
        $stmt = $con->prepare("SELECT * FROM Szeria;");
        $stmt->execute();
        $stmt->bind_result($szeriaSzam);

        $szeriaSzamok = [];

        while($stmt->fetch()){
            $szeriaSzam = new Szeria($szeriaSzam);
            $szeriaSzamok[] = $szeriaSzam;
        }

        $stmt->close();
        $con->close();

        return $szeriaSzamok;
    }

    public static function createTermek(Termek $termek){
        $con = new mysqli("127.0.0.1", "root", "", "VARGA_OTTO_KCS2025");
        $stmt = $con->prepare("INSERT INTO Termek (SzeriaSzam, Gyarto, Tipus) VALUES (?, ?, ?);");
        
        $szeriaSzam = $termek->getSzeriaSzam();
        $gyarto = $termek->getGyarto();
        $tipus = $termek->getTipus();

        $stmt->bind_param("sss", $szeriaSzam, $gyarto, $tipus);
        $stmt->execute();

        $stmt->close();
        $con->close();
    }

    public static function createKapcsolattarto(Kapcsolattarto $kapcsolattarto){
        $con = new mysqli("127.0.0.1", "root", "", "VARGA_OTTO_KCS2025");
        $stmt = $con->prepare("INSERT INTO Kapcsolattarto (TermekAzonosito, Vnev, Knev, Unev, Telefon, Email) VALUES (?, ?, ?, ?, ?, ?);");

        $termekAzonosito = $kapcsolattarto->getTermekAzonosito();
        $vNev = $kapcsolattarto->getVnev();
        $kNev = $kapcsolattarto->getKnev();
        $uNev = $kapcsolattarto->getUnev();
        $tel = $kapcsolattarto->getTel();
        $email = $kapcsolattarto->getEmail();

        $stmt->bind_param("ssssss", $termekAzonosito, $vNev, $kNev, $uNev, $tel, $email);
        $stmt->execute();

        $stmt->close();
        $con->close();
    }

    public static function createSzeria(Szeria $szeria){
        $con = new mysqli("127.0.0.1", "root", "", "VARGA_OTTO_KCS2025");
        $stmt = $con->prepare("INSERT INTO Szeria  (SzeriaSzam) VALUES (?);");

        $szeriaSzam = $szeria->getSzeria();
        

        $stmt->bind_param("s", $szeriaSzam);
        $stmt->execute();

        $stmt->close();
        $con->close();
    }


}