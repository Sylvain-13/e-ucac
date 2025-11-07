<?php
    include("db.php");
    session_start();

    $stud = "SELECT * FROM etudiant where access='visible'";
    $students = mysqli_query($conn , $stud);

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
    <title>Liste des Etudiants</title>
    <link rel="stylesheet" href="style.css">
</head>
<body id="index">
    <fieldset><!--Liste des Etudiants-->
    <legend>Liste des Etudiants</legend>
            
        <form method="POST" action="" class="rechercheAd">
        <input type="text" placeholder="Rechercher un Etudiant par son code" name="search_code">
        <button type="submit">Rechercher</button>
        </form>

        <table border="1" class="listes">

            <thead>
                <tr>
                    <th>Photo</th>
                    <th>Matricule</th>
                    <th>Noms</th>
                    <th>Prenoms</th>
                    <th>Date de naissance</th>
                    <th>Lieu de naissance</th>
                    <th>Sexe</th>
                    <th>Email</th>
                    <th>Telephone</th>
                    <th>Filiere</th>
                    <th>NIVEAU</th>
                    <th>OPTIONS</th>
                </tr>
            </thead>

            <tbody>
                <?php
                if(mysqli_num_rows($students)>0){
                    While($row=mysqli_fetch_assoc($students)){
                        echo "<tr>";
                        // echo "<td><img src='".$row["E_IMAGE"]."' alt=''></td>";
                        echo "<td><img src='img/user.jpg' alt='' width=30px height=auto></td>";
                        echo "<td>".$row["MATRICULE"]."</td>";
                        echo "<td>".$row["NOMS"]."</td>";
                        echo "<td>".$row["PRENOM"]."</td>";
                        echo "<td>".$row["DATE_N"]."</td>";
                        echo "<td>".$row["LIEUN"]."</td>";
                        echo "<td>".$row["SEXE"]."</td>";
                        echo "<td>".$row["EMAIL"]."</td>";
                        echo "<td>".$row["ETELEPHONE"]."</td>";
                        echo "<td>".$row["CODEFIL"]."</td>";
                        echo "<td>".$row["CODENIVEAU"]."</td>";

                        echo"<td>
                            <a href='modifier.php?MATRICULE=". $row["MATRICULE"]."'><button class='modifier_b'></button></a>
                            <a href='supp.php?MATRICULE=". $row["MATRICULE"]."'><button class='suppr_b'></button></a>
                            <a href='etudiant.php?MATRICULE=". $row["MATRICULE"]."'><button class='details_b'>...</button></a>
                        </td>";
                        echo "</tr>";
                    }
                }
                else{
                    echo "<tr><td colspan ='8'>Pas d'etablissements</td></tr>";
                }
                ?>
            </tbody>
        </table>
    </fieldset>

    <script src="script.js"></script>
</body>
</html>