<?php
    include("db.php");
    session_start();

    $ens = "SELECT * FROM enseignant where access='visible'";
    $enseignants = mysqli_query($conn , $ens);

    $search_code = "";
    if(isset($_POST['search_code'])){
        $search_code = mysqli_real_escape_string($conn, $_POST['search_code']);
    }

    $query = "SELECT * FROM etudiant WHERE access='visible'";

    if (!empty($search_code)) {
        $query .= " AND MATRICULE LIKE '%$search_code%' or NOMS LIKE '%$search_code%'";
    }
    $students = mysqli_query($conn, $query);
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Listes des enseignants</title>
    <link rel="stylesheet" href="style.css">
</head>
<body id="index">
    <fieldset><!--Liste des Etudiants-->
    <legend>Listes des enseignants</legend>
            
        <form method="POST" action="" class="rechercheAd">
        <input type="text" placeholder="Rechercher un Etudiant par son code" name="search_code">
        <button type="submit">Rechercher</button>
        </form>

            <table border="1" class="listes">

                <thead>
                    <tr>
                        <th>Matricule</th>
                        <th>Noms</th>
                        <th>Prenoms</th>
                        <th>Date de naissance</th>
                        <th>Telephone</th>
                        <th>Email</th>
                        <th>Sexe</th>
                        <th>OPTIONS</th>
                    </tr>
                </thead>

                <tbody>
                    <?php
                    if(mysqli_num_rows($enseignants)>0){
                        While($row=mysqli_fetch_assoc($enseignants)){
                            echo "<tr>";
                            // echo "<td><img src='".$row["E_IMAGE"]."' alt=''></td>";
                            echo "<td>".$row["IDENSEINGNANT"]."</td>";
                            echo "<td>".$row["NOMENS"]."</td>";
                            echo "<td>".$row["PRENOMENS"]."</td>";
                            echo "<td>".$row["DATENE"]."</td>";
                            echo "<td>".$row["TEL_ENS"]."</td>";
                            echo "<td>".$row["MAILENS"]."</td>";
                            echo "<td>".$row["SEXE"]."</td>";

                            echo"<td>
                                <a href='modifier.php?IDENSEIGNANT=". $row["IDENSEINGNANT"]."'><button class='modifier_b'></button></a>
                                <a href='supp.php?IDENSEIGNANT=". $row["IDENSEINGNANT"]."'><button class='suppr_b'></button></a>
                                <a href='modifier.php?IDENSEIGNANT=". $row["IDENSEINGNANT"]."'><button class='details_b'>...</button></a>
                            </td>";
                            echo "</tr>";
                        }
                    }
                    else{
                        echo "<tr><td colspan ='8'>Pas d'enseignants</td></tr>";
                    }
                    ?>
                </tbody>
            </table>
    </fieldset>

    <script src="script.js"></script>
</body>
</html>