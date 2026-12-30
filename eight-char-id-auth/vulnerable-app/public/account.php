<?php
session_start();
if (!isset($_SESSION['identifiant'])) {
    header('Location: index.php');
    exit;
}
if ($_SERVER['REQUEST_METHOD'] !== 'GET') {
    http_response_code(405);
    exit('Modification non autorisée.');
}
$user = $_SESSION['user'];
?>
<!doctype html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <title>Mon compte</title>
</head>
<body>
    <h1>Mon compte</h1>
    <dl>
        <dt>Identifiant</dt>
        <dd><?= htmlspecialchars($_SESSION['identifiant']) ?></dd>
        <dt>Nom</dt>
        <dd><?= htmlspecialchars($user['name']) ?></dd>
        <dt>Email</dt>
        <dd><?= htmlspecialchars($user['email']) ?></dd>
        <dt>Rôle</dt>
        <dd><?= htmlspecialchars($user['role']) ?></dd>
    </dl>
    <a href="logout.php">Se déconnecter</a>
</body>
</html>
