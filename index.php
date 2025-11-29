<?php
    $todos = json_decode(file_get_contents('todos.json'), true);
?>

<!doctype html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Document</title>

    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
    <script src="js/main.js" defer></script>

    <style type="text/css">
        li.checked p {
            text-decoration: line-through;
        }
    </style>
</head>
<body class="py-5 px-3 bg-slate-800">
<div class="mx-auto max-w-5xl bg-blue-950 text-white p-6 rounded-xl shadow-xs">
    <form action="new_todo.php" class="mb-8" method="post">
        <label for="todo_name" class="mb-2 text-sm font-medium text-gray-900 sr-only">Create</label>
        <div class="relative">
            <div class="absolute inset-y-0 start-0 flex items-center ps-3 pointer-events-none">
                <svg class="w-4 h-4" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 20 20">
                    <path fill="currentColor" d="M6 1a1 1 0 0 0-2 0h2ZM4 4a1 1 0 0 0 2 0H4Zm7-3a1 1 0 1 0-2 0h2ZM9 4a1 1 0 1 0 2 0H9Zm7-3a1 1 0 1 0-2 0h2Zm-2 3a1 1 0 1 0 2 0h-2ZM1 6a1 1 0 0 0 0 2V6Zm18 2a1 1 0 1 0 0-2v2ZM5 11v-1H4v1h1Zm0 .01H4v1h1v-1Zm.01 0v1h1v-1h-1Zm0-.01h1v-1h-1v1ZM10 11v-1H9v1h1Zm0 .01H9v1h1v-1Zm.01 0v1h1v-1h-1Zm0-.01h1v-1h-1v1ZM10 15v-1H9v1h1Zm0 .01H9v1h1v-1Zm.01 0v1h1v-1h-1Zm0-.01h1v-1h-1v1ZM15 15v-1h-1v1h1Zm0 .01h-1v1h1v-1Zm.01 0v1h1v-1h-1Zm0-.01h1v-1h-1v1ZM15 11v-1h-1v1h1Zm0 .01h-1v1h1v-1Zm.01 0v1h1v-1h-1Zm0-.01h1v-1h-1v1ZM5 15v-1H4v1h1Zm0 .01H4v1h1v-1Zm.01 0v1h1v-1h-1Zm0-.01h1v-1h-1v1ZM2 4h16V2H2v2Zm16 0h2a2 2 0 0 0-2-2v2Zm0 0v14h2V4h-2Zm0 14v2a2 2 0 0 0 2-2h-2Zm0 0H2v2h16v-2ZM2 18H0a2 2 0 0 0 2 2v-2Zm0 0V4H0v14h2ZM2 4V2a2 2 0 0 0-2 2h2Zm2-3v3h2V1H4Zm5 0v3h2V1H9Zm5 0v3h2V1h-2ZM1 8h18V6H1v2Zm3 3v.01h2V11H4Zm1 1.01h.01v-2H5v2Zm1.01-1V11h-2v.01h2Zm-1-1.01H5v2h.01v-2ZM9 11v.01h2V11H9Zm1 1.01h.01v-2H10v2Zm1.01-1V11h-2v.01h2Zm-1-1.01H10v2h.01v-2ZM9 15v.01h2V15H9Zm1 1.01h.01v-2H10v2Zm1.01-1V15h-2v.01h2Zm-1-1.01H10v2h.01v-2ZM14 15v.01h2V15h-2Zm1 1.01h.01v-2H15v2Zm1.01-1V15h-2v.01h2Zm-1-1.01H15v2h.01v-2ZM14 11v.01h2V11h-2Zm1 1.01h.01v-2H15v2Zm1.01-1V11h-2v.01h2Zm-1-1.01H15v2h.01v-2ZM4 15v.01h2V15H4Zm1 1.01h.01v-2H5v2Zm1.01-1V15h-2v.01h2Zm-1-1.01H5v2h.01v-2Z"></path>
                </svg>
            </div>
            <input type="text" name="todo_name" id="todo_name" class="block w-full p-3 ps-9 border text-sm shadow-xs rounded" placeholder="Create To Do" autocomplete="off">
            <button type="submit" class="absolute end-1.5 bottom-1.5 text-white bg-slate-700 hover:bg-slate-500 box-border border border-transparent focus:ring-0 shadow-xs font-medium leading-5 rounded text-xs px-3 py-1.5 focus:outline-none cursor-pointer">Create</button>
        </div>
    </form>

    <ul role="list" class="flex flex-col">
        <?php foreach ($todos as $todoName => $todo) : ?>
            <?php $checkboxValue = $todo['completed'] ? 1 : 0; ?>
            <li class="flex items-center justify-between pb-3 mb-3 border-b-2 border-slate-700 <?= $checkboxValue ? 'checked' : '' ?>">
                <div class="flex items-center justify-between">
                    <form action="change_status.php" method="post" class="inline-block">
                        <input type="hidden" name="todo_item" value="<?= $todoName ?>">
                        <input
                            type="checkbox"
                            value="<?= $checkboxValue ?>"
                            class="w-4 h-4 rounded"
                            <?= $checkboxValue ? 'checked' : '' ?>>
                    </form>
                    <p class="inline-block ms-3"><?= $todoName ?></p>
                </div>
                <form action="delete.php" method="post">
                    <input type="hidden" name="todo_item" value="<?= $todoName ?>">
                    <input type="submit" value="Delete" class="bg-slate-700 hover:bg-slate-500 box-border border border-transparent focus:ring-0 shadow-xs font-medium leading-5 rounded text-xs px-3 py-1.5 focus:outline-none cursor-pointer">
                </form>
            </li>
        <?php endforeach; ?>
    </ul>
</div>
</body>
</html>