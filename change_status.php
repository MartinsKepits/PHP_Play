<?php

//echo '<pre>';
//var_dump($_POST);
//echo '</pre>';

$todo_item = $_POST['todo_item'];
$jsonFileName = 'todos.json';

if ($todo_item && file_exists($jsonFileName)) {
    $jsonArray = json_decode(file_get_contents($jsonFileName), true) ?? [];
    $jsonArray[$todo_item]['completed'] = !$jsonArray[$todo_item]['completed'];
    file_put_contents($jsonFileName, json_encode($jsonArray, JSON_PRETTY_PRINT));
}

header('Location: index.php');
