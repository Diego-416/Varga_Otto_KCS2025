<!DOCTYPE html>
<html lang="hu">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Szervíz összesítő</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
        <link rel="stylesheet" href="../css/style.css">
      
</head>
<body>
    <?php 
        include_once("base/navbar.html");
    ?>

    <div class="container">
        <div class="row">
            <div class="col-12">
                <h1 class="text-center">Szervíz összesítő</h1>
                    <table class="table my-5 text-center">
                        <thead class="table-dark">
                            <tr>
                                <th>ID</th>
                                <th>Szériaszám</th>
                                <th>Gyártó</th>
                                <th>Típus</th>
                                <th>Leadás dátuma</th>
                                <th>Státusz</th>
                                <th>Státusz változás időpontja</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php

                                for($i = 0; $i < count($termekek); $i++){
                                    $szin = "";

                                    for($j = 0; $j < count($statuszok); $j++){
                                        if($termekek[$i]->getStatusz() == $statuszok[$j]->getStatusz()){
                                            $szin = $statuszok[$j]->getSzin();
                                        }
                                    }

                                    if($termekek[$i]->getStatusz() == "Kész" && $termekek[$i]->getStatuszValtozas() != date("Y-m-d")){
                                        
                                    }
                                    else{
                                        print("<tr style='background-color:" . $szin . ";'>");
                                        print("<td style='background-color:" . $szin . ";'>" . $termekek[$i]->getId() . "</td>");
                                        print("<td style='background-color:" . $szin . ";'>" . $termekek[$i]->getSzeriaSzam() . "</td>");
                                        print("<td style='background-color:" . $szin . ";'>" . $termekek[$i]->getGyarto() . "</td>");
                                        print("<td style='background-color:" . $szin . ";'>" . $termekek[$i]->getTipus() . "</td>");
                                        print("<td style='background-color:" . $szin . ";'>" . $termekek[$i]->getLeadasDatum() . "</td>");
                                        print("<td  style='background-color:" . $szin . ";'>" . $termekek[$i]->getStatusz() . "</td>");
                                        print("<td style='background-color:" . $szin . ";'>" . $termekek[$i]->getStatuszValtozas() . "</td>");
                                        print("</tr>");
                                    }
                                    
                                }

                            ?>
                        </tbody>
                    </table>

            </div>
        </div>
        <?php 
        include_once("base/footer.html");
        ?>
    </div>


    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI"
        crossorigin="anonymous"></script>

        
</body>
</html>