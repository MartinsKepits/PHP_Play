<?php
    $todos = json_decode(file_get_contents('todos.json'), true);
?>

<!doctype html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Document</title>

    <script src="js/main.js" defer></script>

    <style>
        form,
        p {
            display: inline-block;
        }

        div.checked p {
            text-decoration: line-through;
        }
    </style>
</head>
<body>
<form action="new_todo.php" method="post">
    <input type="text" name="todo_name">
    <button type="submit">Create Todo</button>
</form>

<?php foreach ($todos as $todoName => $todo) : ?>
    <?php
        $checkboxValue = $todo['completed'] ? 1 : 0;
    ?>
    <div class="<?= $checkboxValue ? 'checked' : '' ?>">
        <form action="change_status.php" method="post">
            <input type="hidden" name="todo_item" value="<?= $todoName ?>">
            <input
                type="checkbox"
                value="<?= $checkboxValue ?>"
                <?= $checkboxValue ? 'checked' : '' ?>>
        </form>
        <p><?= $todoName ?></p>
        <form action="delete.php" method="post">
            <input type="hidden" name="todo_item" value="<?= $todoName ?>">
            <input type="submit" value="Delete">
        </form>
    </div>
<?php endforeach; ?>
</body>
</html>