<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <?php echo "Hello!"; ?>

    <form action="" method="GET">
        <label for="hp">HP:</label>
        <input type="number" name="hp" id="hp" value="<?php echo $_GET['hp'] ?? ''; ?>">
        <br>

        <label for="def">DEF:</label>
        <input type="number" name="def" id="def" value="<?php echo $_GET['def'] ?? ''; ?>">
        <br>

        <label for="atk">ATK:</label>
        <input type="number" name="atk" id="atk" value="<?php echo $_GET['atk'] ?? ''; ?>">
        <br>

        <label for="sdef">SDEF:</label>
        <input type="number" name="sdef" id="sdef" value="<?php echo $_GET['sdef'] ?? ''; ?>">
        <br>

        <label for="satk">SATK:</label>
        <input type="number" name="satk" id="satk" value="<?php echo $_GET['satk'] ?? ''; ?>">
        <br>

        <label for="speed">SPEED:</label>
        <input type="number" name="speed" id="speed" value="<?php echo $_GET['speed'] ?? ''; ?>">
        <br>

        <button type="submit">Invia</button>
    </form>

    <?php
    if (!empty($_GET)) {
        $stats = [
            'hp'    => (int) ($_GET['hp'] ?? 0),
            'def'   => (int) ($_GET['def'] ?? 0),
            'atk'   => (int) ($_GET['atk'] ?? 0),
            'sdef'  => (int) ($_GET['sdef'] ?? 0),
            'satk'  => (int) ($_GET['satk'] ?? 0),
            'speed' => (int) ($_GET['speed'] ?? 0),
        ];

        var_dump($stats);
    }
    ?>
</body>
</html>