<?php
    $todos = [];

    if (file_exists('todo.json')) {
        $json = file_get_contents('todo.json');
        $todos = json_decode($json, true);
    }

?>

<!doctype html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Document</title>
</head>
<body>

<form action="newtodo.php" method="post">
    <input type="text" name="todo_name" placeholder="Enter your todo">
    <button>New Todo</button>
</form>

<?php foreach ($todos as $todoName => $todo): ?>
    <div style="margin-bottom: 20px;">
        <form action="change_status.php" method="post" style="display: inline-block;">
            <input type="hidden" name="todo_name" value="<?= $todoName ?>">
            <input type="checkbox" value="<?= $todo['completed'] ? 'checked' : '' ?>">
        </form>
        <?php echo $todoName; ?>
        <form action="delete.php" method="post" style="display: inline-block;">
            <input type="hidden" name="todo_name" value="<?= $todoName ?>">
            <button>Delete</button>
        </form>
    </div>
<?php endforeach ?>

<script type="text/javascript">
    const checkboxes = document.querySelectorAll('input[type=checkbox]');

    checkboxes.forEach(ch => {
       ch.onclick = function () {
           this.parentNode.submit();
       }
    });
</script>
</body>
</html>