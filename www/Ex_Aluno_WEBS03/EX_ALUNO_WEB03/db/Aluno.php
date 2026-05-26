<?php
class Aluno extends Database
{

    public function create($nome, $email)
    {
        $sql = "INSERT INTO alunos (nome, email) VALUES (?,?)";
        return $this->executeQuery($sql, [$nome, $email]);
    }

    public function update($id, $nome, $email)
    {
        $sql = "UPDATE aluno SET nome = ?, email = ? WHERE id = ?";
        return $this->executeQuery($sql, [$nome, $email, $id]);
    }

    public function delete($id)
    {

        $sql = "DELETE FROM aluno WHERE id =?";
        return $this->executeQuery($sql, [$id]);
    }

    public function read($id = null)
    {

        if ($id) {
            $sql = "SELECT * FROM aluno WHERE id = ?";
            return $this->fetchQuery($sql, [$id]);
        } else {
            $sql = "SELECT * FROM aluno";
            return $this->fetchQuery($sql);
        }
    }



    public function getAluno()
    {
        $result = $this->read();
        if ($result['status'] === 'success') {
            return $result['data'];
        } else {
            return [];
        }
    }
}
