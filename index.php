<?php
$names = "Harry Potter, ron Weasley, Hermione Granger, lavender brown, Pavarti patil, NEVILLE Longbottom, Seamus FiNNegan, Dean Thomas";

$arrayNames = explode(", ", $names);
var_dump($arrayNames);

$arrayNames[] = "Draco malfoy";
var_dump($arrayNames);

natcasesort($arrayNames);
var_dump($arrayNames);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Harry Potter Names</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>

    <ul>
        <?php foreach ($arrayNames as $name): ?>

            <?php
            $name = ucwords(strtolower(trim($name)));

            $class = (stripos($name, "h") === false) ? "ravenclaw" : "gryffindor";
            ?>

            <li class="<?= $class ?>"><?= $name ?></li>

        <?php endforeach; ?>
    </ul>

</body>
</html>