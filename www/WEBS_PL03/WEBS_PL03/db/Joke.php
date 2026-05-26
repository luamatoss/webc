<?php
class Joke extends Database
{

    public function create($joke_text, $author)
    {
        $sql = "INSERT INTO jokes (joke_text,author) VALUES (?,?)";
        return $this->executeQuery($sql, [$joke_text, $author]);
    }

    public function update($id, $joke_text, $author)
    {
        $sql = "UPDATE jokes SET joke_text=? ,author =? WHERE id = ?";
        return $this->executeQuery($sql, [$joke_text, $author, $id]);
    }

    public function delete($id)
    {

        $sql = "DELETE FROM jokes WHERE id =?";
        return $this->executeQuery($sql, [$id]);
    }

    public function read($id = null)
    {

        if ($id) {
            $sql = "SELECT * FROM jokes WHERE id = ?";
            return $this->fetchQuery($sql, [$id]);
        } else {
            $sql = "SELECT * FROM jokes";
            return $this->fetchQuery($sql);
        }
    }



    public function getJokes()
    {
        $result = $this->read();
        if ($result['status'] === 'success') {
            return $result['data'];
        } else {
            return [];
        }
    }
}
