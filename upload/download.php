<?php
$name = basename($_GET["f"] ?? "");
if (
    !preg_match('/^[a-f0-9]{32}\.(jpg|jpeg|png|gif|pdf)$/', $name) ||
    !is_file(__DIR__ . "/data/" . $name)
) {
    http_response_code(404);
    exit("Fichier introuvable.");
}
$path = __DIR__ . "/data/" . $name;
header("Content-Type: application/octet-stream");
header('Content-Disposition: attachment; filename="' . $name . '"');
header("X-Content-Type-Options: nosniff");
header("Content-Length: " . filesize($path));
readfile($path);
