<?php
require_once __DIR__ . '/../db/Aluno.php';

class AlunoController
{
    function getAluno($id = null)
    {
        $aluno = new aluno();
        $alunoList = $aluno->getAluno();

        $result = "";
        foreach ($alunoList as $aluno) {
            $id    = (int) $aluno->id;
            $nome  = htmlspecialchars($aluno->nome,  ENT_QUOTES, 'UTF-8');
            $email = htmlspecialchars($aluno->email, ENT_QUOTES, 'UTF-8');

            $result .= "<div class='aluno-item' data-id='{$id}'>";
            $result .= "<div class='nome'>{$nome}</div>";
            $result .= "<div class='aluno-meta'>E-mail: {$email}</div>";
            $result .= "<a href='index.php?delete={$id}' class='btn-delete'>Excluir</a>";
            $result .= "</div>";
        }
        return $result;
    }



    function addAluno($nome, $email)
    {
        $aluno = new Aluno();
        return $aluno->create($nome, $email);
    }

    function deleteAluno($id)
    {

        $aluno = new Aluno();
        return $aluno->delete($id);
    }

    function updateAluno($id, $nome, $email)
    {
        $aluno = new Aluno();
        return $aluno->update($id, $nome, $email);
    }
}
