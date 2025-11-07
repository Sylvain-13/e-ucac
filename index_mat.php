<?php
    include("db.php");
    session_start();

    $ens = "SELECT * FROM matiere where access='visible'";
    $matiere = mysqli_query($conn , $ens);

    $row=mysqli_fetch_assoc($matiere);

    $ens = "SELECT enseignant.NOMENS as Enseignant, matiere.CODEMAT as matiere
            FROM enseignant 
            INNER JOIN matiere
            on enseignant.IDENSEIGNANT = matiere.IDENSEIGNANT";
            // AND matiere.CODEMAT = '".$row['CODEMAT']."'";
    $enseignant = mysqli_query($conn , $ens);

    $ens = "SELECT ue.NOMUE as UE, matiere.CODEMAT as matiere
            FROM ue
            INNER JOIN matiere
            on ue.CODEUE = matiere.CODEMAT";
            // AND matiere.CODEMAT = '".$row['CODEMAT']."'";
    $ue = mysqli_query($conn , $ens);
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Listes des matieres</title>
    <link rel="stylesheet" href="style.css">
</head>
<body id="index">
    <fieldset><!--Liste des Etudiants-->
    <legend>Liste des Matieres</legend>
            
            <form METHOD="POST" action="" class="rechercheAd">
                <input placeholder="Rechercher un Enseignants par son code" name="">
                <button type="submit">Rechercher</button>
            </form>

            <table border="1" class="listes">

                <thead>
                    <tr>
                        <th>Code</th>
                        <th>Nom</th>
                        <th>Enseignant</th>
                        <th>Unite d'enseignement</th>
                        <th>Semestre</th>
                        <th>Repartition horaires</th>
                        <th>Credits</th>
                        <th>OPTIONS</th>
                    </tr>
                </thead>

                <tbody>
                    <?php
                    if(mysqli_num_rows($matiere)>0 && mysqli_num_rows($enseignant) && mysqli_num_rows($ue)){
                        While($row=mysqli_fetch_assoc($matiere) && $row_e=mysqli_fetch_assoc($enseignant) && $row_u=mysqli_fetch_assoc($ue)){

                            echo "<tr>";
                            // echo "<td><img src='".$row["E_IMAGE"]."' alt=''></td>";
                            echo "<td>".$row["CODEMAT"]."</td>";
                            echo "<td>".$row["NOMMAT"]."</td>";
                            echo "<td>".$row_e["Enseignant"]."</td>";
                            echo "<td>".$row_u["UE"]."</td>";
                            echo "<td>".$row["CODESEMESTRE"]."</td>";
                            echo "<td>".$row["HEURE"]."</td>";
                            echo "<td>".$row["CREDIT"]."</td>";

                            echo"<td>
                                <a href='modifier.php?IDENSEIGNANT=". $row["IDENSEIGNANT"]."'><button class='modifier_b'></button></a>
                                <a href='supp.php?IDENSEIGNANT=". $row["IDENSEIGNANT"]."'><button class='suppr_b'></button></a>
                                <a href='modifier.php?IDENSEIGNANT=". $row["IDENSEIGNANT"]."'><button class='details_b'>...</button></a>
                            </td>";
                            echo "</tr>";
                        }
                    }
                    else{
                        echo "<tr><td colspan ='8'>Pas de matiere</td></tr>";
                    }
                    ?>
                </tbody>
            </table>
    </fieldset>

    <script src="script.js"></script>
</body>
</html>