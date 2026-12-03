<?php
$filename = 'asset/pokemon.csv';

// Apriamo il file in modalità lettura
$handle = fopen($filename, 'r');

if ($handle === false) {
    die("Errore nell'apertura del file $filename.");
}
?>
<!DOCTYPE html>
<html lang="it">
<head>
    <meta charset="UTF-8">
    <title>Dataset Pokémon</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 20px;
            background-color: #f4f4f9;
        }
        table {
            border-collapse: collapse;
            width: 100%;
            background-color: #fff;
            box-shadow: 0 2px 5px rgba(0,0,0,0.1);
        }
        th, td {
            border: 1px solid #ddd;
            padding: 8px 12px;
            text-align: center;
        }
        th {
            background-color: #ef5350;
            color: white;
            position: sticky;
            top: 0;
        }
        tr:nth-child(even) {
            background-color: #f9f9f9;
        }
        tr:hover {
            background-color: #f1f1f1;
        }
        img {
            width: 64px;
            height: 64px;
            image-rendering: pixelated;
        }
    </style>
</head>
<body>

    <h2>Lista Pokémon</h2>
    <table>
        <?php
        $isHeader = true;

        // Cicliamo finché non raggiungiamo la fine del file (EOF)
        while (!feof($handle)) {
            // Leggiamo una riga alla volta con fgets
            $line = fgets($handle);

            // Saltiamo eventuali righe vuote (es. a fine file)
            if ($line === false || trim($line) === '') {
                continue;
            }

            // Convertiamo la riga CSV in un array
            $row = str_getcsv($line);

            echo "<tr>";

            if ($isHeader) {
                // Intestazione della tabella + colonna extra per l'immagine
                echo "<th>Sprite</th>";
                foreach ($row as $header) {
                    echo "<th>" . htmlspecialchars($header) . "</th>";
                }
                $isHeader = false;
            } else {
                // La prima colonna ($row[0]) contiene l'ID del Pokédex (#)
                $pokedexId = (int)$row[0];
                $spriteUrl = "https://raw.githubusercontent.com/PokeAPI/sprites/master/sprites/pokemon/{$pokedexId}.png";

                // Cella con l'immagine
                echo "<td><img src='{$spriteUrl}' alt='" . htmlspecialchars($row[1]) . "' loading='lazy'></td>";

                // Resto dei dati del Pokémon
                foreach ($row as $cell) {
                    echo "<td>" . htmlspecialchars($cell) . "</td>";
                }
            }

            echo "</tr>\n";
        }

        // Chiudiamo il file
        fclose($handle);
        ?>
    </table>

</body>
</html>