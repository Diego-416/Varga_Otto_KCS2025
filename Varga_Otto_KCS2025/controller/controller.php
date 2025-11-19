<?php 

    function betoltes($class){
        include "../model/" . $class . ".php";
    }

    spl_autoload_register("betoltes");


        function leadasView(): void{
            include_once("../view/termekLeadas.php");
        }

        function osszesitoView(){
            $termekek = AbKezelo::getSzerviz();
            $statuszok = AbKezelo::getStatusz();
            include_once("../view/szervizOsszesito.php");
        }


    function main(): void{

        if(array_key_exists("szeriaszam",$_POST)){
            try{
                $szeriaSzam = new Szeria($_POST["szeriaszam"]);
                $szeriaSzamok = AbKezelo::getSzeria();
                $szerepel = "false";
                for($i = 0; $i < count($szeriaSzamok); $i++){
                    if($szeriaSzam == $szeriaSzamok[$i]){
                        $szerepel = "true";
                    }
                }
                if($szerepel == "false"){
                    AbKezelo::createSzeria($szeriaSzam);
                }
                if(trim($_POST["Unev"]) == ""){
                    $_POST["Unev"] = "N.A.";
                }
                $termek = new Termek($_POST["szeriaszam"], $_POST["gyarto"], $_POST["tipus"]);
                $kapcsolattarto = new Kapcsolattarto($_POST["szeriaszam"],$_POST["Vnev"], $_POST["Knev"], $_POST["Unev"], $_POST["tel"], $_POST["email"]);
                


                AbKezelo::createTermek($termek);
                AbKezelo::createKapcsolattarto($kapcsolattarto);
                

                osszesitoView();
            }
            catch(Exception $e){
                print("<h1 class=text-center style='color: red;'>Hiba történt: " . $e->getMessage() . "</h1>");
            }
        }

        if(!array_key_exists("oldal", $_GET)){

            $oldal = "szervizOsszesito";
        }
        else{
            $oldal = $_GET["oldal"];
        }


        switch($oldal){
            case "termekLeadas":
            leadasView();
            break;

            case "szervizOsszesito":
            osszesitoView();
            break;

            default:
            leadasView();
            break;
        }

    }

    main();