<?php
session_start();
require __DIR__ . "/config.php";
function h($s)
{
    return htmlspecialchars((string) $s, ENT_QUOTES | ENT_SUBSTITUTE, "UTF-8");
}
try {
    $db = new PDO(
        "mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=utf8mb4",
        DB_USER,
        DB_PASS,
        [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_EMULATE_PREPARES => false,
        ],
    );
} catch (PDOException $e) {
    http_response_code(503);
    die(
        "Connexion impossible. Démarrez MySQL dans XAMPP et importez crud/base.sql dans phpMyAdmin. Vérifiez aussi crud/config.php."
    );
}
if (empty($_SESSION["crud_token"])) {
    $_SESSION["crud_token"] = bin2hex(random_bytes(24));
}
$errors = [];
$nom = "";
$email = "";
$telephone = "";
$id = filter_input(INPUT_GET, "edit", FILTER_VALIDATE_INT) ?: 0;
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    if (!hash_equals($_SESSION["crud_token"], $_POST["token"] ?? "")) {
        die("Requête invalide.");
    }
    $id = filter_input(INPUT_POST, "id", FILTER_VALIDATE_INT) ?: 0;
    if (($_POST["action"] ?? "") === "delete" && $id > 0) {
        $q = $db->prepare("DELETE FROM contacts WHERE id=?");
        $q->execute([$id]);
        $_SESSION["crud_notice"] = "Contact supprimé.";
        header("Location: index.php");
        exit();
    }
    $nom = trim($_POST["nom"] ?? "");
    $email = trim($_POST["email"] ?? "");
    $telephone = trim($_POST["telephone"] ?? "");
    if ($nom === "" || mb_strlen($nom) > 100) {
        $errors[] = "Le nom est obligatoire (100 caractères maximum).";
    }
    if (!filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($email) > 190) {
        $errors[] = "Saisissez un e-mail valide.";
    }
    if (mb_strlen($telephone) > 30) {
        $errors[] = "Le téléphone est trop long.";
    }
    if (!$errors) {
        if ($id > 0) {
            $q = $db->prepare(
                "UPDATE contacts SET nom=?, email=?, telephone=? WHERE id=?",
            );
            $q->execute([$nom, $email, $telephone, $id]);
        } else {
            $q = $db->prepare(
                "INSERT INTO contacts (nom,email,telephone) VALUES (?,?,?)",
            );
            $q->execute([$nom, $email, $telephone]);
        }
        $_SESSION["crud_notice"] = $id ? "Contact modifié." : "Contact ajouté.";
        header("Location: index.php");
        exit();
    }
} elseif ($id > 0) {
    $q = $db->prepare("SELECT * FROM contacts WHERE id=?");
    $q->execute([$id]);
    $contact = $q->fetch(PDO::FETCH_ASSOC);
    if ($contact) {
        $nom = $contact["nom"];
        $email = $contact["email"];
        $telephone = $contact["telephone"];
    } else {
        $errors[] = "Contact introuvable.";
        $id = 0;
    }
}
$search = trim($_GET["q"] ?? "");
$q = $db->prepare(
    "SELECT * FROM contacts WHERE nom LIKE ? OR email LIKE ? ORDER BY nom, id",
);
$q->execute(["%" . $search . "%", "%" . $search . "%"]);
$contacts = $q->fetchAll(PDO::FETCH_ASSOC);
$notice = $_SESSION["crud_notice"] ?? "";
unset($_SESSION["crud_notice"]);
?>
<!doctype html>
<html lang="fr">
  <meta charset="utf-8" /><meta
    name="viewport"
    content="width=device-width, initial-scale=1"
  /><title>CRUD — Contacts</title
  ><link rel="stylesheet" href="../style.css" />
  <main>
    <nav><a href="../">← Tous les TP</a></nav>
    <h1>Gestion des contacts</h1>
    <p class="muted">Ajouter, modifier ou supprimer un contact.</p>
    <?php
if ($notice): ?>
    <p class="notice"><?= h($notice) ?></p>
    <?php endif;
foreach ($errors as $error): ?>
    <p class="error"><?= h(
    $error,
) ?></p>
    <?php endforeach;
?>
    <div class="box">
      <h2><?= $id
    ? "Modifier le contact"
    : "Ajouter un contact" ?></h2>
      <form method="post">
        <input type="hidden" name="token" value="<?= h(
    $_SESSION["crud_token"],
) ?>" /><input
          type="hidden"
          name="id"
          value="<?= $id ?>"
        /><label for="nom">Nom</label
        ><input id="nom" name="nom" maxlength="100" required value="<?= h(
    $nom,
) ?>" /><label
          for="email"
          >E-mail</label
        ><input id="email" name="email" type="email" required value="<?= h(
    $email,
) ?>" /><label
          for="telephone"
          >Téléphone</label
        ><input id="telephone" name="telephone" maxlength="30" value="<?= h(
    $telephone,
) ?>" /><button>
          Enregistrer
        </button>
        <?php if (
    $id
): ?><a href="index.php">Annuler</a><?php endif; ?>
      </form>
    </div>
    <h2>Liste des contacts</h2>
    <form method="get">
      <label for="q">Rechercher par nom ou e-mail</label
      ><input id="q" name="q" value="<?= h(
    $search,
) ?>" /><button>Rechercher</button>
      <a href="index.php">Tout afficher</a>
    </form>
    <table>
      <thead>
        <tr>
          <th>Nom</th>
          <th>E-mail</th>
          <th>Téléphone</th>
          <th>Actions</th>
        </tr>
      </thead>
      <tbody>
        <?php
foreach ($contacts as $c): ?>
        <tr>
          <td><?= h($c["nom"]) ?></td>
          <td><?= h(
    $c["email"],
) ?></td>
          <td><?= h(
    $c["telephone"],
) ?></td>
          <td class="actions">
            <a href="?edit=<?= $c[
    "id"
] ?>">Modifier</a>
            <form class="inline" method="post" onsubmit="return confirm('Supprimer ce contact ?');">
              <input type="hidden" name="token" value="<?= h(
    $_SESSION["crud_token"],
) ?>" /><input
                type="hidden"
                name="id"
                value="<?= $c[
    "id"
] ?>"
              /><input type="hidden" name="action" value="delete" /><button class="secondary">
                Supprimer
              </button>
            </form>
          </td>
        </tr>
        <?php endforeach;
if (
    !$contacts
): ?>
        <tr>
          <td colspan="4">Aucun contact trouvé.</td>
        </tr>
        <?php endif;
?>
      </tbody>
    </table>
  </main>
</html>
