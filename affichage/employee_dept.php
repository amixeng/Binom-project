<?php
    include("fonction.php");
    $employee_departement = get_par_depatements($_GET["num"]);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="/bootstrap/css/bootstrap.min.css">
    <link rel="stylesheet" href="/bootstrap/font/bootstrap-icons.css">
    <link rel="stylesheet" href="/bootstrap/js/bootstrap.bundle.min.js">
</head>
<body>
    <header class="bg-dark text-white py-3 px-4">
        <h1><i class="bi bi-people me-2"></i>LES EMPLOYEES DANS LE DEPARTEMENTS NUMERO <?php echo $_GET["num"]; ?></h1>
        <a class="text-decoration-none" href="index.php"><i class="bi bi-house">retour</i></a>
    </header>
    <div class="container mt-4">
        <table class="table table-bordered table-striped table-hover">
            <tr class="class="table-dark">
                <th >NOM</th>
                <th>PRENOM</th>
            </tr>
            <?php foreach ($employee_departement as $employee) { ?>
            <tr>
                <a href=""><td><?php echo $employee["first_name"]?></td></a>
                <td><?php echo $employee["last_name"]?></td>
            </tr>
            <?php } ?>
        </table>
    </div>
    <script src="/bootstrap/js/bootstrap.bundle.min.js"></script>
</body>
</html>