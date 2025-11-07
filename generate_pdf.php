<?php
require 'dompdf/vendor/autoload.php';

use Dompdf\Dompdf;
use Dompdf\Options;

include ("db.php");
include ("bulletin.php");

// Récupération des matières
$sql = "SELECT * FROM evaluation where  MATRICULE='$matricule' AND CODESEMESTRE='$semestre'";
$stmt = $conn->query($sql);
$matieres = $stmt->fetchAll();

// Calcul de la moyenne
$total_coeff = 0;
$total_points = 0;
foreach ($matieres as $matiere) {
    $total_points += $matiere['NOTE'] * $matiere['CREDIT'];
    $total_coeff += $matiere['CREDIT'];
}

$moyenne = ($total_coeff > 0) ? $total_points / $total_coeff : 0;

ob_start();

require_once 'bulletin.php';
// Contenu du PDF
$html = ob_get_contents();
ob_end_clean();
die($html);
require_once 'dompdf/autoload.inc.php';

// Options pour Dompdf
$options = new Options();
$options->set('defaultFont', 'Arial');

// Génération du PDF
$dompdf = new Dompdf($options);
$dompdf->loadHtml($html);
$dompdf->setPaper('A4', 'portrait');
$dompdf->render();
$dompdf->stream("bulletin.pdf", ["Attachment" => true]);
?>