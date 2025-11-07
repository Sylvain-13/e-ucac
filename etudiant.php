<?php
    include("db.php");
    session_start();

    if(!isset($_SESSION['idusers'])){
        header('location:connexion.php');
    }else{
        $matricule=$_SESSION['idusers'];
    }

    $etab = "SELECT * FROM etablissement where access='visible'";
    $Etablissement = mysqli_query($conn , $etab);

    $fil = "SELECT * FROM filiere where access='visible'";
    $filiere = mysqli_query($conn , $fil);


    $note_requete = "SELECT * FROM evaluation where  MATRICULE='$matricule' AND CODESEMESTRE='semestre_1'";
    $notes_r1 = mysqli_query($conn , $note_requete);

    $note_requete = "SELECT * FROM evaluation where  MATRICULE='$matricule' AND CODESEMESTRE='semestre_2'";
    $notes_r2 = mysqli_query($conn , $note_requete);

?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Page etudiant</title>
    <link rel="stylesheet" href="style.css">
</head>
<body class="bodyconn">
    <main id="Pageadmin">
        <section id="AdminLeft">
            
            <img src="img/user.jpg" alt="">
            <a href="logout.php"><button id="AdminLO">Deconnexion</button></a>
            <div class="AdminOption">
                <label>Gestion du compte</label>
                <a href="mdp.php"><button type="button" class="optionsA">Changer le mot de passe</button></a>
                <a href="logout.php"><button id="AdminLO">Deconnexion</button></a>
            </div>

            <div class="AdminOption">
                <label>Bulletin</label>
                <a href="bulletin.php?CODESEMESTRE=semestre_1"><button type="button" class="optionsA">Semestre 1</button></a>
                <a href="bulletin.php?CODESEMESTRE=semestre_2"><button type="button" class="optionsA">Semestre 2</button></a>            
            </div>
        </section>

        <section id="Admincenter">
            <fieldset>
            <legend>NOTES SEMESTRE 1</legend>
            <table border="1" class="listes">

            <thead>
                <tr>
                    <th>MATIERE</th>
                    <th>NOTE</th>
                    <th>DATE</th>
                    <yh>SEMESTRE</th>

                    <th>OPTIONS</th>
                </tr>
            </thead>

            <tbody>
                <?php
                if(mysqli_num_rows($notes_r1)>0){
                    While($row=mysqli_fetch_assoc($notes_r1)){
                        echo "<tr>";
                        echo "<td>".$row["NOMMAT"]."</td>";
                        echo "<td>".$row["NOTE"]."</td>";
                        echo "<td>".$row["DATENOTE"]."</td>";
                        echo "<td>".$row["CODESEMESTRE"]."</td>";

                        echo "</tr>";
                    }
                }
                else{
                    echo "<tr><td colspan ='4'>Pas encore de notes</td></tr>";
                }
                ?>
            </tbody>
            </table>
            </fieldset>

            <fieldset>
            <legend>NOTES SEMESTRE 1</legend>
            <table border="1" class="listes">

            <thead>
                <tr>
                    <th>MATIERE</th>
                    <th>NOTE</th>
                    <th>DATE</th>
                    <yh>SEMESTRE</th>

                    <th>OPTIONS</th>
                </tr>
            </thead>

            <tbody>
                <?php
                if(mysqli_num_rows($notes_r2)>0){
                    While($row=mysqli_fetch_assoc($notes_r2)){
                        echo "<tr>";
                        echo "<td>".$row["NOMMAT"]."</td>";
                        echo "<td>".$row["NOTE"]."</td>";
                        echo "<td>".$row["DATENOTE"]."</td>";
                        echo "<td>".$row["CODESEMESTRE"]."</td>";

                        echo "</tr>";
                    }
                }
                else{
                    echo "<tr><td colspan ='4'>Pas encore de notes</td></tr>";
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