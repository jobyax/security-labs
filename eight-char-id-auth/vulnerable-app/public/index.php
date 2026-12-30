<?php
$erreur = '';
$valide = false;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $identifiant = $_POST['identifiant'] ?? '';
    if (preg_match('/^[A-Z]{4}[0-9]{4}$/', $identifiant)) {
        $valide = true;
    } else {
        $erreur = "Format invalide : 8 caractères, 4 lettres majuscules puis 4 chiffres (ex. ABCD1234).";
    }
}
?>
<!doctype html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <title>Connexion</title>
</head>
<body>
    <h1>Connexion</h1>
<?php if ($erreur): ?>
    <p><?= htmlspecialchars($erreur) ?></p>
<?php endif; ?>
<?php if ($valide): ?>
    <p>Identifiant valide.</p>
<?php endif; ?>
    <form method="post" action="index.php">
        <label for="identifiant">Identifiant (8 caractères, ex. ABCD1234)</label>
        <input type="text" id="identifiant" name="identifiant" minlength="8" maxlength="8" required>
        <button type="submit">Se connecter</button>
    </form>
</body>
</html>
