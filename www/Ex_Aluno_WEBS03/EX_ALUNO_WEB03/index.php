<?php
require_once __DIR__ . '/db/Database.php';
require_once __DIR__ . '/db/AlunoController.php';
$alunoController = new AlunoController();
$aluno = $alunoController->getAluno();
//echo '<pre>';



//Tratar adição
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['nome'])) {

    $result = $alunoController->addAluno($_POST['nome'], $_POST['email']);

    if ($result['status'] === 'success') {

        header('Location: index.php');

        exit;
    }
}



// Tratar eliminação

if (isset($_GET['delete'])) {

    $alunoController->deleteAluno((int)$_GET['delete']);

    header('Location: index.php');

    exit;
}



?>
<!DOCTYPE html>
<html lang="pt">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lista de Alunos</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>

    <div class="container">
        <h1>Gestão de Alunos</h1>
        <p class="subtitle">Listagem visual de aluno com opção de selecionar, eliminar e adicionar</p>

        <div class="layout">
            <div class="card">
                <h2>Lista de Alunos</h2>

                <div class="aluno-list" id="alunoList">
                    <?php echo $aluno;

                    ?>
                </div>
            </div>

            <div class="card">
                <h2>Adicionar Novo Aluno</h2>

                <form id="addAlunoForm" action="index.php" method="post">
                    <div>
                        <label for="alunoText">Texto da aluno</label>
                        <textarea id="alunoText" name="alunoText" placeholder="Escreve aqui o aluno..."></textarea>
                    </div>

                    <div>
                        <label for="email">E-mail</label>
                        <input type="text" id="email" name="email" placeholder="Nome do autor">
                    </div>

                    <button type="submit" class="btn-add">Adicionar aluno</button>
                </form>
            </div>
        </div>
    </div>

    <script src="main.js"></script>

</body>

</html>