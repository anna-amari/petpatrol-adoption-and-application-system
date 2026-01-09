<?php
require 'vendor/autoload.php'; // adjust if needed
require 'db.php';

use Dompdf\Dompdf;
use Dompdf\Options;

// Helper function to build table HTML
function buildPetTable($title, $status, $conn) {
    $query = "SELECT name, species, description FROM pets WHERE pet_status = '$status' ORDER BY name";
    $result = mysqli_query($conn, $query);

    $html = "<h3>$title</h3>";
    $html .= '<table border="1" cellspacing="0" cellpadding="8" width="100%">
                <thead>
                    <tr>
                        <th>Name</th>
                        <th>Species</th>
                        <th>Description</th>
                    </tr>
                </thead>
                <tbody>';

    if (mysqli_num_rows($result) > 0) {
        while ($row = mysqli_fetch_assoc($result)) {
            $html .= '<tr>
                        <td>' . htmlspecialchars($row['name']) . '</td>
                        <td>' . htmlspecialchars($row['species']) . '</td>
                        <td>' . htmlspecialchars($row['description']) . '</td>
                      </tr>';
        }
    } else {
        $html .= '<tr><td colspan="3" style="text-align:center;">No pets found.</td></tr>';
    }

    $html .= '</tbody></table><br><br>';
    return $html;
}

// Setup Dompdf
$options = new Options();
$options->set('defaultFont', 'Arial');
$dompdf = new Dompdf($options);

// Build PDF content
$html = '<h2 style="text-align:center;">Pet Report</h2>';
$html .= buildPetTable("Available Pets", "available", $conn);
$html .= buildPetTable("Adopted Pets", "adopted", $conn);

// Generate PDF
$dompdf->loadHtml($html);
$dompdf->setPaper('A4', 'portrait');
$dompdf->render();
$dompdf->stream("pet_report_" . date("Ymd") . ".pdf", ["Attachment" => false]);
exit;
