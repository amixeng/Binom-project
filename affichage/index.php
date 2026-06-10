 <?php 
    include("fonction.php");
    $liste_departements = get_depatements_manager();
?> 
<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>departement-liste</title>
    <link rel="stylesheet" href="/bootstrap/css/bootstrap.min.css">
    <link rel="stylesheet" href="/bootstrap/font/bootstrap-icons.css">
</head>

<body>
    <header class="bg-dark text-white py-3 px-4">
        <h1><i class="bi bi-building me-2"></i>Liste des Départements</h1>
    </header>
    <div class="container mt-4">
        <table class="table table-bordered table-striped table-hover">
            <tr class="table-dark">
               <th>NOM DU DEPARTEMENTS</th>
               <th>NOM DU MANAGER</th>
               <th>PERNOM DU MANAGER</th>
            </tr>
            <tr>
                <td>
                    <?php foreach ($liste_departements as $depart ) { ?>
            <tr>
                <td><a class="text-decoration-none" href="employee_dept.php?num=<?php echo $depart["dept_no"];?>"><?php echo $depart["dept_name"] ?></a></td>
                <td><?php echo $depart["first_name"]?></td>
                <td><?php echo $depart["last_name"] ?></td>
            </tr>
            <?php } ?>
            </td>
            </tr>
        </table>
    </div>

    <script src="/bootstrap/js/bootstrap.bundle.min.js"></script>
</body>
<!-- tout marche -->
</html>