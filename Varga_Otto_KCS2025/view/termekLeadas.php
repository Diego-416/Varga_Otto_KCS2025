<!DOCTYPE html>
<html lang="hu">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Termék leadása</title>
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
                <h1 class="text-center">Termék leadása</h1>

                <form action="../controller/controller.php" method="post">
                    <div class="form-group my-5">
                        <label class="form-label" for="szeriaszam"><h5>Szériaszám:</h5></label>
                        <input required class="form-control" type="text" name="szeriaszam" id="szeriaszam">
                    </div>
                    <div class="form-group my-5">
                        <label class="form-label" for="gyarto"><h5>Gyártó:</h5></label>
                        <input required class="form-control" type="text" name="gyarto" id="gyarto">
                    </div>
                    <div class="form-group my-5">
                        <label class="form-label" for="tipus"><h5>Típus:</h5></label>
                        <input required class="form-control" type="text" name="tipus" id="tipus">
                    </div>
                    <div class="form-group my-5">
                        <div class="row">
                            <div class="col-4">
                                <label class="form-label" for="Vnev"><h5>Vezetéknév:</h5></label>
                                <input required class="form-control" type="text" name="Vnev" id="Vnev">
                            </div>
                            <div class="col-4">
                                <label class="form-label" for="Knev"><h5>Keresztnév:</h5></label>
                                <input required class="form-control" type="text" name="Knev" id="Knev">
                            </div>
                            <div class="col-4">
                                <label class="form-label" for="Unev"><h5>Utónév:</h5></label>
                                <input class="form-control" type="text" name="Unev" id="Unev">
                            </div>
                        </div>
                    </div>
                    <div class="form-group my-5">
                        <label class="form-label" for="tel"><h5>Telefon:</h5></label>
                        <input required class="form-control" type="tel" name="tel" id="tel">
                    </div>
                    <div class="form-group my-5">
                        <label class="form-label" for="email"><h5>E-mail cím:</h5></label>
                        <input required class="form-control" type="email" name="email" id="email">
                    </div>

                    <input class="form-control mb-5 btn btn-success" type="submit" value="Felvitel">
                </form>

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