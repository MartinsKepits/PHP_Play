<?php

//echo '<pre>';
//var_dump($_POST);
//echo '</pre>';

$todo_name = trim($_POST['todo_name']) ?? '';
$jsonFileName = 'todos.json';

if ($todo_name) {
    $jsonArray = [];

    if (file_exists($jsonFileName)) {
        $jsonArray = json_decode(file_get_contents($jsonFileName), true) ?? [];
        $jsonArray[$todo_name] = ['completed' => false];

        file_put_contents($jsonFileName, json_encode($jsonArray, JSON_PRETTY_PRINT));
    }
}

header('Location: index.php');

