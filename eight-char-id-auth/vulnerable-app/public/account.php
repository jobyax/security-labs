<?php
session_start();
if ($_SERVER['REQUEST_METHOD'] !== 'GET') {
    http_response_code(405);
    exit('Modification non autorisée.');
}
$user = $_SESSION['user'] ?? null;
?>
<!doctype html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <title>Mon compte</title>
</head>
<body>
<?php if ($user): ?>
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
<?php else: ?>
    <p>Aucun utilisateur connecté.</p>
<?php endif; ?>
</body>
</html>
