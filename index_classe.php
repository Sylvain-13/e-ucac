<?php
    include("db.php");
    session_start();

    if (isset($_GET['CODEFIL'])){
        $etab=$_GET['CODEFIL'];
    
        $fil = "SELECT * FROM classe where access='visible' AND CODEFIL='$etab'";
        $filiere = mysqli_query($conn , $fil);
    }
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="style.css">
</head>
<body id="index">
    <fieldset><!--Liste des filieres-->
        <legend>Liste des filieres</legend>
                
                <form METHOD="POST" action="" class="rechercheAd">
                    <input placeholder="Rechercher un Filiere par son code">
                    <button type="submit">Rechercher</button>
                </form>

                <table border="1" class="listes">

                    <thead>
                        <tr>
                            <th>FILIERE</th>
                            <th>NIVEAU</th>
                            <th>OPTIONS</th>
                        </tr>
                    </thead>

                    <tbody>
                        <?php
                        if(!$filiere){
                            echo "Pas d'etablissements";
                        }
                        if(mysqli_num_rows($filiere)>0){
                            While($row=mysqli_fetch_assoc($filiere)){
                                echo "<tr>";
                                echo "<td>".$row["CODEFIL"]."</td>";
                                echo "<td>".$row["CODENIVEAU"]."</td>";

                                // <a href='mod_fil.php?CODEFIL=".$row["CODEFIL"]."&CODENIVEAU=". $row["CODENIVEAU"]."'><button class='modifier_b'></button></a>
                                echo"<td>
                                    
                                    <a href='supp_fil.php?CODEFIL=". $row["CODEFIL"]."&CODENIVEAU=". $row["CODENIVEAU"]."'><button class='suppr_b'></button></a>
                                    <a href='classe.php?CODEFIL=". $row["CODEFIL"]."&CODENIVEAU=". urlencode($row["CODENIVEAU"])."'><button class='details_b'>...</button></a>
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