<?php
declare(strict_types=1);

// ---------------------------
// Fichier : download.php
// Description : Téléchargement sécurisé des fichiers depuis une liste blanche
// Usage : download.php?file=cv_dexter.pdf
// ---------------------------

// Liste blanche des fichiers téléchargeables (clé => chemin absolu)
$whitelist = [
    'cv_dexter.pdf' => __DIR__ . '/document/cv_dexter.pdf',
];

// Récupérer le paramètre 'file' depuis l'URL
$fileKey = $_GET['file'] ?? '';

// Vérification de la clé dans la liste blanche
if (!is_string($fileKey) || !isset($whitelist[$fileKey])) {
    // Réponse en erreur si la clé n'est pas valide
    http_response_code(404);
    if (isset($_SERVER['HTTP_X_REQUESTED_WITH']) && strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) === 'xmlhttprequest') {
        header('Content-Type: application/json; charset=utf-8');
        echo json_encode(['error' => 'Fichier introuvable.']);
    } else {
        echo 'Fichier introuvable.';
    }
    exit;
}

$path = $whitelist[$fileKey];

// Vérification que le fichier existe et est lisible
if (!is_file($path) || !is_readable($path)) {
    http_response_code(404);
    echo 'Fichier introuvable ou illisible.';
    exit;
}

// Détection du type MIME (fallback sur application/octet-stream)
$mimeType = 'application/octet-stream';
if (function_exists('finfo_open')) {
    $finfo = finfo_open(FILEINFO_MIME_TYPE);
    if ($finfo !== false) {
        $detected = finfo_file($finfo, $path);
        if ($detected !== false) {
            $mimeType = $detected;
        }
        finfo_close($finfo);
    }
}

// Headers pour forcer le téléchargement
header('Content-Description: File Transfer');
header('Content-Type: ' . $mimeType);
header('Content-Disposition: attachment; filename="' . basename($path) . '"');
header('Content-Transfer-Encoding: binary');
header('Expires: 0');
header('Cache-Control: must-revalidate');
header('Pragma: public');
header('Content-Length: ' . (string)filesize($path));

// Lecture en streaming du fichier (sécurisé pour gros fichiers)
$fp = fopen($path, 'rb');
if ($fp === false) {
    http_response_code(500);
    echo 'Erreur de lecture du fichier.';
    exit;
}

while (!feof($fp)) {
    echo fread($fp, 8192); // Lire par blocs de 8 Ko
    flush(); // Force l'envoi du contenu au navigateur
}

fclose($fp);
exit;
