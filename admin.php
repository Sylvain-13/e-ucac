<?php
    session_start();
    
    include("db.php");
    $etab = "SELECT * FROM etablissement where access='visible'";
    $Etablissement = mysqli_query($conn , $etab);

    $fil = "SELECT * FROM filiere where access='visible'";
    $filiere = mysqli_query($conn , $fil);
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Page Administrateur</title>
    <link rel="stylesheet" href="style.css">
</head>
<body class="bodyconn">
    <main id="Pageadmin">
        <section id="AdminLeft">
            <img src="img/user.jpg" alt="">
            <a href="logout.php"><button id="AdminLO">Deconnexion</button></a>
            <a href="mdp.php"><button type="button" class="optionsA">Changer le mot de passe</button></a>


            <div class="AdminOption">
                <label for="language-select">Choisissez une langue :</label>
                <select id="language-select" onchange="translatePage(this.value)">
                    <option value="fr" checked>Français</option>
                    <option value="en">Anglais</option>
                </select>
            </div>

            <div class="AdminOption">
                <label>Gestion des Etablissemnts</label>
                <a href="addEtab.php"><button type="button" class="optionsA">Ajouter un Etablissement</button></a>
            </div>

            <div class="AdminOption">
                <label>Gestion des Filieres</label>
                <a href="addFil.php"><button type="button" class="optionsA">Ajouter une Filiere</button></a>
                <a href="ue.php"><button type="button" class="optionsA">Ajouter une UE</button></a>            
            </div>

            <div class="AdminOption">
                <label>Gestion des Etudiants</label>
                <a href="registerEt.php"><button type="button" class="optionsA">Ajouter un Etudiant</button></a>
                <a href="indexEt.php"><button type="button" class="optionsA">Liste General des Etudiants</button></a>
                <!--<div class="rechercher">
                    <input type="text" name="" placeholder="Chercher-vous un Etudiant ?">
                    <button type="button">rechercher</button>
                </div>-->
            </div>

            <div class="AdminOption">
                <label>Gestion des Enseignants</label>
                <a href="registerEns.php"><button type="button" class="optionsA">Ajouter un Enseignant</button></a>
                <a href="indexEns.php"><button type="button" class="optionsA">Liste General des Enseignants</button></a>
                
            </div>

            <div class="AdminOption">
                <label>Gestion des Matieres</label>
                <a href="matiere.php"><button type="button" class="optionsA">Ajouter une matiere</button></a>
                <a href="index_mat.php"><button type="button" class="optionsA">Liste General des Matieres</button></a>
                
            </div>

            <div class="AdminOption">
                <label>Resultats</label>
                <button type="button" class="optionsA">Afficher les resultats d'une classe</button>
                <a href="C_notes.php"><button type="button" class="optionsA">Ajouter les notes d'une classe</button></a>
            </div>
        </section>
        
        <section id="Admincenter">
           <fieldset><!--Liste des Etablissements-->
            <legend>Listes des Etablissements</legend>

                    <!-- <form METHOD="POST" action="" class="rechercheAd">
                        <input placeholder="Rechercher un Etablissement par son code">
                        <button type="submit">Rechercher</button>
                    </form> -->

                    <table border="1" class="listes">

                        <thead>
                            <tr>
                                <th>CODE</th>
                                <th>NOM</th>
                                <th>DESCRIPTION</th>
        
                                <th>OPTIONS</th>
                            </tr>
                        </thead>

                        <tbody>
                            <?php
                            if(mysqli_num_rows($Etablissement)>0){
                                While($row=mysqli_fetch_assoc($Etablissement)){
                                    echo "<tr>";
                                    echo "<td>".$row["CODEETAB"]."</td>";
                                    echo "<td>".$row["NOMETAB"]."</td>";
                                    echo "<td>".$row["DESCRIPTIONETAB"]."</td>";

                                    echo"<td>
                                        <a href='mod_etab.php?CODEETAB=". $row["CODEETAB"]."'><button class='modifier_b'></button></a>
                                        <a href='supp.php?CODEETAB=". $row["CODEETAB"]."'><button class='suppr_b'></button></a>
                                        <a href='index_etab.php?CODEETAB=". $row["CODEETAB"]."'><button class='details_b'>...</button></a>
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

           <fieldset><!--Liste des filieres-->
            <legend>Liste des filieres</legend>
                    
                    <!-- <form METHOD="POST" action="" class="rechercheAd">
                        <input placeholder="Rechercher un Filiere par son code">
                        <button type="submit">Rechercher</button>
                    </form> -->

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
                                        <a href='mod_fil.php?CODEFIL=". $row["CODEFIL"]."'><button class='modifier_b'></button></a>
                                        <a href='supp.php?CODEFIL=". $row["CODEFIL"]."'><button class='suppr_b'></button></a>
                                        <a href='index_classe.php?CODEFIL=". $row["CODEFIL"]."'><button class='details_b'>...</button></a>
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
        </section>
    </main>

    <script src="script.js"></script>
</body>
</html>