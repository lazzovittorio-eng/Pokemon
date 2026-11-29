<?php
$file = fopen('pokemon.csv', 'r');
fgetcsv($file);
$data = [];

while (($row = fgetcsv($file, 0, ',')) !== false) {
    $data[] = [
        '#'          => intval($row[0]),
        'Name'       => strval($row[1]),
        'Type 1'     => strval($row[2]),
        'Type 2'     => strval($row[3]),
        'Total'      => intval($row[4]),
        'HP'         => intval($row[5]),
        'Attack'     => intval($row[6]),
        'Defense'    => intval($row[7]),
        'Sp. Atk'    => intval($row[8]),
        'Sp. Def'    => intval($row[9]),
        'Speed'      => intval($row[10]),
        'Generation' => intval($row[11]),
        'Legendary'  => boolval($row[12] === 'True')
    ];
}

fclose($file);
?>

<table border="1">
    <tr>
        <th>#</th>
        <th>Name</th>
        <th>Type 1</th>
        <th>Type 2</th>
        <th>Total</th>
        <th>HP</th>
        <th>Attack</th>
        <th>Defense</th>
        <th>Sp. Atk</th>
        <th>Sp. Def</th>
        <th>Speed</th>
        <th>Generation</th>
        <th>Legendary</th>
    </tr>
    <?php foreach ($data as $pokemon) { ?>
        <tr>
            <td><?= $pokemon['#'] ?></td>
            <td><?= $pokemon['Name'] ?></td>
            <td><?= $pokemon['Type 1'] ?></td>
            <td><?= $pokemon['Type 2'] ?></td>
            <td><?= $pokemon['Total'] ?></td>
            <td><?= $pokemon['HP'] ?></td>
            <td><?= $pokemon['Attack'] ?></td>
            <td><?= $pokemon['Defense'] ?></td>
            <td><?= $pokemon['Sp. Atk'] ?></td>
            <td><?= $pokemon['Sp. Def'] ?></td>
            <td><?= $pokemon['Speed'] ?></td>
            <td><?= $pokemon['Generation'] ?></td>
            <td><?= $pokemon['Legendary'] ? 'True' : 'False' ?></td>
        </tr>
    <?php } ?>
</table>