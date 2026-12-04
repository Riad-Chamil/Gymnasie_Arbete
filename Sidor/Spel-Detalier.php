<?php

require_once __DIR__ . '/../includes/functions.php';

if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    header("Location: game.php");
    exit;
}

$gameID = (int) $_GET['id'];
global $forum;

$sql = "SELECT *
        FROM Spel
        WHERE SpelID = :id";

$stmt = $forum->prepare($sql);
$stmt->bindValue(':id', $gameID, PDO::PARAM_INT);
$stmt->execute();

$game = $stmt->fetch();

if (!$game) {
    header("Location: game.php");
    exit;
}

?>

<!DOCTYPE html>
<html lang="sv">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Speldetaljer</title>
</head>

<body>

    <h1>Speldetaljer</h1>

    <h2>
        <?php echo htmlspecialchars($game['Spel_Namn'], ENT_QUOTES, 'UTF-8'); ?>
    </h2>

    <p>
        Spel-ID:
        <?php echo htmlspecialchars($game['SpelID'], ENT_QUOTES, 'UTF-8'); ?>
    </p>

    <p>
        Utgivningsdatum:
        <?php echo htmlspecialchars($game['Utgivningsdatum'], ENT_QUOTES, 'UTF-8'); ?>
    </p>

    <p>
        Lagringsstorlek:
        <?php echo htmlspecialchars($game['LagringStorlek'] . ' ' . $game['LagringsEnhet'], ENT_QUOTES, 'UTF-8'); ?>
    </p>

    <a href="game.php">Tillbaka till spelhantering</a>

</body>

</html>