<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Liste d'Èléments</title>
</head>
<body>
    <h1>Ma Liste d'Èléments</h1>
    <?php
    $elements = array ("pomme", "banane", "cerise","datte");
    echo "<ul>";
    foreach ($elements as $element){
        echo "<li>$element</li>";
    }
    echo "</ul>";
    ?>
</body>
</html>