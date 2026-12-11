<?php
session_start();
function h($s)
{
    return htmlspecialchars((string) $s, ENT_QUOTES | ENT_SUBSTITUTE, "UTF-8");
}
$file = __DIR__ . "/data/messages.json";
$error = "";
$pseudo = trim($_POST["pseudo"] ?? ($_SESSION["chat_pseudo"] ?? ""));
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $message = trim($_POST["message"] ?? "");
    if (
        $pseudo === "" ||
        mb_strlen($pseudo) >
40 || $message === "" || mb_strlen($message) > 1000 ) { $error = "Indiquez un
pseudo (40 caractères maximum) et un message (1 000 caractères maximum)."; }
else { $fp = @fopen($file, "c+"); if (!$fp || !flock($fp, LOCK_EX)) { $error =
"Impossible d’enregistrer le message. Vérifiez les droits du dossier
chat/data."; } else { $raw = stream_get_contents($fp); $messages =
json_decode($raw, true); if (!is_array($messages)) { $messages = []; }
$messages[] = [ "pseudo" => $pseudo, "message" => $message, "date" =>
date("d/m/Y H:i:s"), ]; $messages = array_slice($messages, -100); rewind($fp);
ftruncate($fp, 0); fwrite( $fp, json_encode( $messages, JSON_UNESCAPED_UNICODE |
JSON_PRETTY_PRINT, ), ); fflush($fp); flock($fp, LOCK_UN); fclose($fp);
$_SESSION["chat_pseudo"] = $pseudo; header("Location: index.php"); exit(); } if
(is_resource($fp)) { fclose($fp); } } } $messages = []; if (is_file($file) &&
($fp = @fopen($file, "r"))) { if (flock($fp, LOCK_SH)) { $messages =
json_decode(stream_get_contents($fp), true) ?: []; flock($fp, LOCK_UN); }
fclose($fp); } $messages = array_slice($messages, -30); ?> <!doctype html>
<html lang="fr">
  <meta charset="utf-8" /><meta
    name="viewport"
    content="width=device-width, initial-scale=1"
  /><title>Chat</title
  ><link rel="stylesheet" href="../style.css" />
  <main>
    <nav><a href="../">← Tous les TP</a></nav>
    <h1>Chat</h1>
    <p class="muted">Les 30 derniers messages. <a href="index.php">Actualiser</a></p>
    <div class="box" id="messages">
      <?php
if (!$messages): ?>
      <p>Aucun message pour le moment.</p>
      <?php endif;
foreach ($messages as $m): ?>
      <p>
        <small><?= h(
    $m["date"],
) ?></small>
        <strong><?= h($m["pseudo"]) ?></strong><br /><?= nl2br(
    h($m["message"]),
) ?>
      </p>
      <?php endforeach;
?>
    </div>
    <?php if ($error): ?>
    <p class="error"><?= h(
    $error,
) ?></p>
    <?php endif; ?>
    <form method="post">
      <label for="pseudo">Pseudonyme</label
      ><input id="pseudo" name="pseudo" maxlength="40" required value="<?= h(
    $pseudo,
) ?>" /><label
        for="message"
        >Message</label
      ><textarea id="message" name="message" maxlength="1000" required><?= h(
    $_POST["message"] ?? "",
) ?></textarea
      ><button>Envoyer</button>
    </form>
  </main>
</html>
