<?php
    include("db.php");
    session_start();

    if (isset($_GET['CODEETAB'])){
        $etab=$_GET['CODEETAB'];
    
        $fil = "SELECT * FROM filiere where access='visible' AND CODEETAB='$etab'";
        $filiere = mysqli_query($conn , $fil);
    }
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>FACULTES</title>
    <link rel="stylesheet" href="style.css">
</head>
<body id="index">
<fieldset><!--Liste des filieres-->
            <legend>Liste des etablissements</legend>
                    
                    <form METHOD="POST" action="" class="rechercheAd">
                        <input placeholder="Rechercher un Filiere par son code">
                        <button type="submit">Rechercher</button>
                    </form>

                    <table border="1" class="listes">

                        <thead>
                            <tr>
                                <th>CODE</th>
                                <th>FACULTE</th>
                                <th>NOM</th>
                                <th>DESCRIPTION</th>
                                <th>NOMBRE DE NIVEAU</th>
                                <th>OPTIONS</th>
                            </tr>
                        </thead>

                        <tbody>
                            <?php
                            if(mysqli_num_rows($filiere)>0){
                                While($row=mysqli_fetch_assoc($filiere)){
                                    echo "<tr>";
                                    echo "<td>".$row["CODEFIL"]."</td>";
                                    echo "<td>".$row["CODEETAB"]."</td>";
                                    echo "<td>".$row["NOM_FILIERE"]."</td>";
                                    echo "<td>".$row["DESCRIPTIONFIL"]."</td>";
                                    echo "<td>".$row["NBNIVEAU"]."</td>";

                                    echo"<td>
                                        <a href='mod_fil.php?id=". $row["CODEFIL"]."'><button class='modifier_b'></button></a>
                                        <a href='supp_fil.php?id=". $row["CODEFIL"]."'><button class='suppr_b'></button></a>
                                        <a href='supp_fil.php?id=". $row["CODEFIL"]."'><button class='details_b'>...</button></a>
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