<?php
session_start();
if (isset($_SESSION["user"])) {
    header("Location: profil.php");
    exit();
}
$error = "";
// Compte de démonstration : etudiant / TPphp2026!
$hash = '$2y$10$ZO79WngWwUM7vNgIuBUZL.AqFViyVCrgLUYBwmkbwrrjPfMdJ4mBy';
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    if (
        ($_POST["identifiant"] ?? "") === "etudiant" &&
        password_verify($_POST["password"] ?? "", $hash)
    ) {
        session_regenerate_id(true);
        $_SESSION["user"] = "etudiant";
        header("Location: profil.php");
        exit();
    }
    $error = "Identifiant ou mot de passe incorrect.";
}
?>
<!doctype html>
<html lang="fr">
  <meta charset="utf-8" /><meta
    name="viewport"
    content="width=device-width, initial-scale=1"
  /><title>Connexion</title
  ><link rel="stylesheet" href="../style.css" />
  <main>
    <nav><a href="../">← Tous les TP</a></nav>
    <h1>Connexion</h1>
    <p class="muted">Compte de démonstration : etudiant / TPphp2026!</p>
    <?php if (
    $error
): ?>
    <p class="error"><?= $error ?></p>
    <?php endif; ?>
    <form class="box" method="post">
      <label for="identifiant">Identifiant</label
      ><input id="identifiant" name="identifiant" required autocomplete="username" /><label
        for="password"
        >Mot de passe</label
      ><input
        id="password"
        name="password"
        type="password"
        required
        autocomplete="current-password"
      /><button>Se connecter</button>
    </form>
  </main>
</html>
