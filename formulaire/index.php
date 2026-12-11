<?php
function h($s)
{
    return htmlspecialchars((string) $s, ENT_QUOTES | ENT_SUBSTITUTE, "UTF-8");
}
$nom = "";
$email = "";
$errors = [];
$success = false;
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $nom = trim($_POST["nom"] ?? "");
    $email = trim($_POST["email"] ?? "");
    $password = $_POST["password"] ?? "";
    $confirmation = $_POST["confirmation"] ?? "";
    if ($nom === "" || mb_strlen($nom) >
100) { $errors["nom"] = "Indiquez un nom de 1 à 100 caractères."; } if
(!filter_var($email, FILTER_VALIDATE_EMAIL)) { $errors["email"] = "Indiquez une
adresse e-mail valide."; } if ( strlen($password) < 8 || !preg_match("/[A-Z]/",
$password) || !preg_match("/[a-z]/", $password) || !preg_match("/[0-9]/",
$password) ) { $errors["password"] = "Utilisez au moins 8 caractères, une
majuscule, une minuscule et un chiffre."; } if ($confirmation !== $password ||
$confirmation === "") { $errors["confirmation"] = "La confirmation ne correspond
pas."; } $success = !$errors; } ?> <!doctype html>
<html lang="fr">
  <meta charset="utf-8" /><meta
    name="viewport"
    content="width=device-width, initial-scale=1"
  /><title>Formulaire d’inscription</title
  ><link rel="stylesheet" href="../style.css" />
  <main>
    <nav><a href="../">← Tous les TP</a></nav>
    <h1>Formulaire d’inscription</h1>
    <?php if (
    $success
): ?>
    <div class="box">
      <p class="notice">Formulaire validé.</p>
      <h2>Récapitulatif</h2>
      <p>
        <strong>Nom :</strong>
        <?= h(
    $nom,
) ?>
      </p>
      <p>
        <strong>E-mail :</strong>
        <?= h(
    $email,
) ?>
      </p>
      <a href="index.php">Recommencer</a>
    </div>
    <?php else: ?>
    <form class="box" method="post" novalidate>
      <label for="nom">Nom</label><input id="nom" name="nom" value="<?= h(
    $nom,
) ?>" /><small
        class="error"
        ><?= h(
    $errors["nom"] ?? "",
) ?></small
      ><label for="email">E-mail</label
      ><input id="email" name="email" type="email" value="<?= h(
    $email,
) ?>" /><small class="error"
        ><?= h(
    $errors["email"] ?? "",
) ?></small
      ><label for="password">Mot de passe</label
      ><input id="password" name="password" type="password" /><small
        >8 caractères minimum, avec majuscule, minuscule et chiffre.</small
      ><small class="error"><?= h(
    $errors["password"] ?? "",
) ?></small
      ><label for="confirmation">Confirmer le mot de passe</label
      ><input id="confirmation" name="confirmation" type="password" /><small class="error"
        ><?= h(
    $errors["confirmation"] ?? "",
) ?></small
      ><button>Valider</button>
    </form>
    <?php endif; ?>
  </main>
</html>
