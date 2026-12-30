<!doctype html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <title>Connexion</title>
</head>
<body>
    <h1>Connexion</h1>
    <form method="post" action="index.php">
        <label for="identifiant">Identifiant (8 caractères, ex. ABCD1234)</label>
        <input type="text" id="identifiant" name="identifiant" minlength="8" maxlength="8" required>
        <button type="submit">Se connecter</button>
    </form>
</body>
</html>
