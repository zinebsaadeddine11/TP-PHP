<?php
session_start();
function h($s)
{
    return htmlspecialchars((string) $s, ENT_QUOTES | ENT_SUBSTITUTE, "UTF-8");
}
if (empty($_SESSION["upload_token"])) {
    $_SESSION["upload_token"] = bin2hex(random_bytes(24));
}
$dir = __DIR__ . "/data/";
$allowed = [
    "jpg" => "image/jpeg",
    "jpeg" => "image/jpeg",
    "png" => "image/png",
    "gif" => "image/gif",
    "pdf" => "application/pdf",
];
$message = "";
$error = "";
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    if (!hash_equals($_SESSION["upload_token"], $_POST["token"] ?? "")) {
        die("Requête invalide.");
    }
    if (isset($_POST["delete"])) {
        $name = basename($_POST["delete"]);
        if (
            preg_match('/^[a-f0-9]{32}\.(jpg|jpeg|png|gif|pdf)$/', $name) &&
            is_file($dir . $name) &&
            unlink($dir . $name)
        ) {
            $message = "Fichier supprimé.";
        } else {
            $error = "Suppression impossible.";
        }
    } else {
        $f = $_FILES["fichier"] ?? null;
        $codes = [
            UPLOAD_ERR_INI_SIZE => "Le fichier dépasse la limite de PHP.",
            UPLOAD_ERR_FORM_SIZE => "Le fichier dépasse la taille autorisée.",
            UPLOAD_ERR_PARTIAL => "Le fichier n’a été envoyé que partiellement.",
            UPLOAD_ERR_NO_FILE => "Choisissez un fichier.",
            UPLOAD_ERR_NO_TMP_DIR => "Dossier temporaire manquant.",
            UPLOAD_ERR_CANT_WRITE => "Impossible d’écrire le fichier.",
            UPLOAD_ERR_EXTENSION => "Une extension PHP a interrompu l’envoi.",
        ];
        if (!$f || $f["error"] !== UPLOAD_ERR_OK) {
            $error =
                $codes[$f["error"] ?? UPLOAD_ERR_NO_FILE] ??
                "Erreur pendant l’envoi.";
        } else {
            $ext = strtolower(pathinfo($f["name"], PATHINFO_EXTENSION));
            $mime = (new finfo(FILEINFO_MIME_TYPE))->file($f["tmp_name"]);
            if ($f["size"] <= 0 || $f["size"] > 2 * 1024 * 1024) {
                $error = "La taille doit être comprise entre 1 octet et 2 Mo.";
            } elseif (!isset($allowed[$ext]) || $mime !== $allowed[$ext]) {
                $error =
                    "Format refusé. Utilisez une image JPG, PNG, GIF ou un PDF valide.";
            } else {
                $name = bin2hex(random_bytes(16)) . "." . $ext;
                if (move_uploaded_file($f["tmp_name"], $dir . $name)) {
                    $message = "Fichier envoyé.";
                } else {
                    $error = "Impossible de sauvegarder le fichier.";
                }
            }
        }
    }
}
$files = [];
foreach (glob($dir . "*") ?: [] as $path) {
    $name = basename($path);
    if (
        is_file($path) &&
        preg_match('/^[a-f0-9]{32}\.(jpg|jpeg|png|gif|pdf)$/', $name)
    ) {
        $files[] = $name;
    }
}
rsort($files);
?>
<!doctype html>
<html lang="fr">
  <meta charset="utf-8" /><meta
    name="viewport"
    content="width=device-width, initial-scale=1"
  /><title>Upload</title
  ><link rel="stylesheet" href="../style.css" />
  <main>
    <nav><a href="../">← Tous les TP</a></nav>
    <h1>Envoi de fichiers</h1>
    <p class="muted">JPG, PNG, GIF ou PDF · 2 Mo maximum</p>
    <?php
if ($message): ?>
    <p class="notice"><?= h($message) ?></p>
    <?php endif;
if ($error): ?>
    <p class="error"><?= h($error) ?></p>
    <?php endif;
?>
    <form class="box" method="post" enctype="multipart/form-data">
      <input type="hidden" name="token" value="<?= h(
    $_SESSION["upload_token"],
) ?>" /><label for="fichier"
        >Choisir un fichier</label
      ><input
        id="fichier"
        type="file"
        name="fichier"
        accept=".jpg,.jpeg,.png,.gif,.pdf"
        required
      /><button>Envoyer</button>
    </form>
    <h2>Fichiers envoyés</h2>
    <table>
      <thead>
        <tr>
          <th>Fichier</th>
          <th>Action</th>
        </tr>
      </thead>
      <tbody>
        <?php
foreach ($files as $name): ?>
        <tr>
          <td><a href="download.php?f=<?= urlencode(
    $name,
) ?>"><?= h(
    $name,
) ?></a></td>
          <td>
            <form class="inline" method="post" onsubmit="return confirm('Supprimer ce fichier ?');">
              <input type="hidden" name="token" value="<?= h(
    $_SESSION["upload_token"],
) ?>" /><input
                type="hidden"
                name="delete"
                value="<?= h(
    $name,
) ?>"
              /><button class="secondary">Supprimer</button>
            </form>
          </td>
        </tr>
        <?php endforeach;
if (!$files): ?>
        <tr>
          <td colspan="2">Aucun fichier envoyé.</td>
        </tr>
        <?php endif;
?>
      </tbody>
    </table>
  </main>
</html>
