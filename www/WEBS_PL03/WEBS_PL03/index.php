<?php

require_once __DIR__ . '/db/Database.php';
require_once __DIR__ . '/db/JokeController.php';
$jokeController = new JokeController();
$jokes = $jokeController->getJokes();
//echo '<pre>';

//Tratar adição
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['jokeText'])) {

    $result = $jokeController->addJoke($_POST['jokeText'], $_POST['author']);

    if ($result['status'] === 'success') {

        header('Location: index.php');

        exit;
    }
}



// Tratar eliminação

if (isset($_GET['delete'])) {

    $jokeController->deleteJoke((int)$_GET['delete']);

    header('Location: index.php');

    exit;
}



?>
<!DOCTYPE html>
<html lang="pt">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lista de Anedotas</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>

    <div class="container">
        <h1>Gestão de Anedotas</h1>
        <p class="subtitle">Listagem visual de jokes com opção de selecionar, eliminar e adicionar</p>

        <div class="layout">
            <div class="card">
                <h2>Lista de Anedotas</h2>

                <div class="joke-list" id="jokeList">
                    <?php echo $jokes;

                    ?>
                </div>
            </div>

            <div class="card">
                <h2>Adicionar Nova Anedota</h2>

                <form id="addJokeForm" action="index.php" method="post">
                    <div>
                        <label for="jokeText">Texto da anedota</label>
                        <textarea id="jokeText" name="jokeText" placeholder="Escreve aqui a anedota..."></textarea>
                    </div>

                    <div>
                        <label for="author">Autor</label>
                        <input type="text" id="author" name="author" placeholder="Nome do autor">
                    </div>

                    <button type="submit" class="btn-add">Adicionar anedota</button>
                </form>
            </div>
        </div>
    </div>

    <script src="main.js"></script>

</body>

</html>