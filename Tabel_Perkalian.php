<!DOCTYPE html>
<html>
<head>
    <title>Tabel Perkalian 1 - 10</title>
    <style>
        table {
            border-collapse: collapse;
        }
        th, td {
            border: 1px solid black;
            width: 40px;
            height: 40px;
            text-align: center;
            font-weight: bold;
        }
    </style>
</head>
<body>

<table>

    <tr>
        <th style="background: blue; color: white;">bilangan</th>
        <?php
        for ($i = 1; $i <= 10; $i++) {
            echo "<th style='background: yellow;'>$i</th>";
        }
        ?>
    </tr>

    <?php
    for ($i = 1; $i <= 10; $i++) {
        echo "<tr>";

        echo "<td style='background: lime;'>$i</td>";

        for ($j = 1; $j <= 10; $j++) {
            echo "<td style='background: cyan;'>" . ($i * $j) . "</td>";
        }

        echo "</tr>";
    }
    ?>

</table>

</body>
</html>
