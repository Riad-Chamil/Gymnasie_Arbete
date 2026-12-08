<?php

require_once __DIR__ . '/../includes/functions.php';

if (!isset($_GET['id']) || !ctype_digit($_GET['id'])) {
    die("Inget giltigt SpelID skickades.");
}

$gameID = (int) $_GET['id'];

$message = "";

$sql = "SELECT * FROM Spel WHERE SpelID = :id";

$stmt = $forum->prepare($sql);
$stmt->execute([':id' => $gameID]);

$game = $stmt->fetch();

if (!$game) {
    die("Inget spel hittades med ID: " . $gameID);
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $gameName = trim($_POST['game_name'] ?? '');
    $releaseDate = $_POST['release_date'] ?? '';
    $storageSize = $_POST['storage_size'] ?? '';
    $storageUnit = $_POST['storage_unit'] ?? '';

    $allowedUnits = ['B', 'KB', 'MB', 'GB', 'TB'];

    if (
        $gameName === '' ||
        $releaseDate === '' ||
        $storageSize === '' ||
        !is_numeric($storageSize) ||
        $storageSize < 0 ||
        !in_array($storageUnit, $allowedUnits, true)
    ) {
        $message = "Kontrollera att alla fält är korrekt ifyllda.";
    } else {

        $sql = "UPDATE Spel
                SET Spel_Namn = :name,
                    Utgivningsdatum = :date,
                    LagringStorlek = :size,
                    LagringsEnhet = :unit
                WHERE SpelID = :id";

        $stmt = $forum->prepare($sql);

        $stmt->execute([
            ':name' => $gameName,
            ':date' => $releaseDate,
            ':size' => $storageSize,
            ':unit' => $storageUnit,
            ':id' => $gameID
        ]);

        $message = "Ändringarna har sparats!";

        $stmt = $forum->prepare(
            "SELECT * FROM Spel WHERE SpelID = :id"
        );

        $stmt->execute([':id' => $gameID]);
        $game = $stmt->fetch();
    }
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

    <?php if ($message !== ''): ?>
        <p>
            <?php echo htmlspecialchars($message, ENT_QUOTES, 'UTF-8'); ?>
        </p>
    <?php endif; ?>

    <form method="POST" action="Spel-Detalier.php?id=<?php echo $gameID; ?>">

        <label for="game_name">Spelnamn:</label>
        <input
            type="text"
            id="game_name"
            name="game_name"
            value="<?php echo htmlspecialchars($game['Spel_Namn'], ENT_QUOTES, 'UTF-8'); ?>"
            required>

        <br><br>

        <label for="game_id">Spel-ID:</label>
        <input
            type="number"
            id="game_id"
            value="<?php echo htmlspecialchars($game['SpelID'], ENT_QUOTES, 'UTF-8'); ?>"
            disabled>

        <br><br>

        <label for="release_date">Utgivningsdatum:</label>
        <input
            type="date"
            id="release_date"
            name="release_date"
            value="<?php echo htmlspecialchars($game['Utgivningsdatum'], ENT_QUOTES, 'UTF-8'); ?>"
            required>

        <br><br>

        <label for="storage_size">Lagringsstorlek:</label>
        <input
            type="number"
            id="storage_size"
            name="storage_size"
            min="0"
            step="0.01"
            value="<?php echo htmlspecialchars($game['LagringStorlek'], ENT_QUOTES, 'UTF-8'); ?>"
            required>

        <select name="storage_unit" id="storage_unit" required>

            <option value="B" <?php echo $game['LagringsEnhet'] === 'B' ? 'selected' : ''; ?>>
                Byte (B)
            </option>

            <option value="KB" <?php echo $game['LagringsEnhet'] === 'KB' ? 'selected' : ''; ?>>
                Kilobyte (KB)
            </option>

            <option value="MB" <?php echo $game['LagringsEnhet'] === 'MB' ? 'selected' : ''; ?>>
                Megabyte (MB)
            </option>

            <option value="GB" <?php echo $game['LagringsEnhet'] === 'GB' ? 'selected' : ''; ?>>
                Gigabyte (GB)
            </option>

            <option value="TB" <?php echo $game['LagringsEnhet'] === 'TB' ? 'selected' : ''; ?>>
                Terabyte (TB)
            </option>

        </select>

        <br><br>

        <button type="submit">Spara ändringar</button>

    </form>

    <br>

    <a href="game.php">Tillbaka till spelhantering</a>

</body>

</html>