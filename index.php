<?php

include "db.php";

$result = mysqli_query(
    $conn,
    "SELECT * FROM tasks ORDER BY id DESC"
);

?>

<!DOCTYPE html>
<html lang="ru">

<head>

    <meta charset="UTF-8">

    <meta
        name="viewport"
        content="width=device-width, initial-scale=1.0"
    >

    <title>Todo List</title>

    <link rel="stylesheet" href="style.css">

</head>

<body>

    <div class="container">

        <h1>Список задач</h1>

        <form action="add.php" method="POST">

            <input
                type="text"
                name="title"
                placeholder="Введите задачу"
                required
            >

            <button type="submit">
                Добавить
            </button>

        </form>

        <ul>

            <?php while($task = mysqli_fetch_assoc($result)): ?>

                <li>

                    <span class="task-text">

                        <?php echo $task['title']; ?>

                    </span>

                    <a
                        href="delete.php?id=<?php echo $task['id']; ?>"
                    >
                        Удалить
                    </a>

                </li>

            <?php endwhile; ?>

        </ul>

    </div>

    <script src="script.js"></script>

</body>

</html>