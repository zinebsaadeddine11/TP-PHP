<?php
session_start();
if (!isset($_SESSION["user"])) {
    header("Location: index.php");
    exit();
}
$user = htmlspecialchars(
    $_SESSION["user"],
    ENT_QUOTES | ENT_SUBSTITUTE,
    "UTF-8",
);
?>
<!doctype html>
<html lang="fr">
  <meta charset="utf-8" /><meta
    name="viewport"
    content="width=device-width, initial-scale=1"
  /><title>Espace membre</title
  ><link rel="stylesheet" href="../style.css" />
  <main>
    <nav><a href="../">← Tous les TP</a></nav>
    <h1>Espace membre</h1>
    <div class="box">
      <p>Bonjour, <strong><?= $user ?></strong>.</p>
      <p>Vous êtes connecté à votre espace personnel.</p>
      <form action="logout.php" method="post">
        <button>Se déconnecter</button>
      </form>
    </div>
  </main>
</html>
