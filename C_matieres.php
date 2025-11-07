<?php
session_start();

    include("db.php");

    if(isset($_GET['CODEFIL']) && isset($_GET['CODENIVEAU'])){
        $filiere=$_GET['CODEFIL'];
        $niveau=$_GET['CODENIVEAU'];

        $stud ="SELECT matiere.CODEMAT as CODEMAT
                FROM ue  inner join matiere
                on ue.CODEUE=matiere.CODEUE
                where matiere.access='visible' AND ue.CODEFIL='$filiere' AND ue.CODENIVEAU='$niveau'";
        $code ="SELECT * FROM matiere where CODEMAT IN (".$stud.")";
        $code_mat = mysqli_query($conn , $code);
    }

    // $ens = "SELECT * FROM matiere where access='visible'";
    // $matiere = mysqli_query($conn , $ens);

    // $row=mysqli_fetch_assoc($matiere);

    // $ens = "SELECT enseignant.NOMENS as Enseignant, matiere.CODEMAT as matiere
    //         FROM enseignant 
    //         INNER JOIN matiere
    //         on enseignant.IDENSEIGNANT = matiere.IDENSEIGNANT";
    //         // AND matiere.CODEMAT = '".$row['CODEMAT']."'";
    // $enseignant = mysqli_query($conn , $ens);

    // $ens = "SELECT ue.NOMUE as UE, matiere.CODEMAT as matiere
    //         FROM ue
    //         INNER JOIN matiere
    //         on ue.CODEUE = matiere.CODEMAT";
    //         // AND matiere.CODEMAT = '".$row['CODEMAT']."'";
    // $ue = mysqli_query($conn , $ens);
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Matieres</title>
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
                        <th>Semestre</th>
                        <th>Repartition horaires</th>
                        <th>Credits</th>
                        <th>OPTIONS</th>
                    </tr>
                </thead>

                <tbody>
                    <?php
                    if(mysqli_num_rows($code_mat)>0){
                        While($row=mysqli_fetch_assoc($code_mat)){

                            echo "<tr>";
                            // echo "<td><img src='".$row["E_IMAGE"]."' alt=''></td>";
                            echo "<td>".$row["CODEMAT"]."</td>";
                            echo "<td>".$row["NOMMAT"]."</td>";
                            echo "<td>".$row["CODESEMESTRE"]."</td>";
                            echo "<td>".$row["HEURES"]."</td>";
                            echo "<td>".$row["CREDIT"]."</td>";

                            echo"<td>
                                <a href='addNotes.php?CODEFIL=". $filiere."&CODENIVEAU=". $niveau."&CODEMAT=". $row["CODEMAT"]."'><button class='details_b'>...</button></a>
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