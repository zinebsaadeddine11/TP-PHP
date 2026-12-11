<?php
session_start();
function newChallenge()
{
    $_SESSION["captcha_a"] = random_int(1, 9);
    $_SESSION["captcha_b"] = random_int(1, 9);
}
if (!isset($_SESSION["captcha_a"]) || isset($_GET["refresh"])) {
    newChallenge();
}
$message = "";
$ok = false;
$nom = "";
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $nom = trim($_POST["nom"] ?? "");
    $answer = trim($_POST["reponse"] ?? "");
    $expected = (string) ($_SESSION["captcha_a"] + $_SESSION["captcha_b"]);
    $ok = $nom !== "" && hash_equals($expected, $answer);
    $message = $ok
        ? "Vérification réussie. Formulaire envoyé."
        : "Nom manquant ou réponse incorrecte. Un nouveau calcul a été généré.";
    newChallenge();
}
function h($s)
{
    return htmlspecialchars((string) $s, ENT_QUOTES | ENT_SUBSTITUTE, "UTF-8");
}
?>
<!doctype html>
<html lang="fr">
  <meta charset="utf-8" /><meta
    name="viewport"
    content="width=device-width, initial-scale=1"
  /><title>CAPTCHA</title
  ><link rel="stylesheet" href="../style.css" />
  <main>
    <nav><a href="../">← Tous les TP</a></nav>
    <h1>Vérification CAPTCHA</h1>
    <p class="muted">Répondez au calcul avant d’envoyer le formulaire.</p>
    <?php if (
    $message
): ?>
    <p class="<?= $ok ? "notice" : "error" ?>"><?= h(
    $message,
) ?></p>
    <?php endif; ?>
    <form class="box" method="post">
      <label for="nom">Nom</label
      ><input id="nom" name="nom" required value="<?= h(
    $ok ? "" : $nom,
) ?>" /><label for="reponse"
        >Combien font <?= $_SESSION[
    "captcha_a"
] ?> + <?= $_SESSION[
     "captcha_b"
 ] ?> ?</label
      ><input id="reponse" name="reponse" inputmode="numeric" required autocomplete="off" />
      <p><a href="?refresh=1">Changer le calcul</a></p>
      <button>Envoyer</button>
    </form>
  </main>
</html>
