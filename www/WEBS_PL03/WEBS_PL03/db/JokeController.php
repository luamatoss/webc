<?php
require_once __DIR__ . '/../db/Joke.php';

class JokeController
{
    function getJokes()
    {
        $joke = new Joke();
        $jokesList = $joke->getJokes();

        $result = "";
        foreach ($jokesList as $joke) {
            $result .= "<div class='joke-item' data-id='$joke->id'>";
            $result .= "<div class='joke-text'>" . htmlspecialchars($joke->joke_text) . "</div>";
            $result .= "<div class='joke-meta'>Autor: " . htmlspecialchars($joke->author) . "</div>";
            $result .= "<a href='index.php?delete=$joke->id' class='btn-delete'>Eliminar</a>";
            $result .= "</div>";
        }
        return $result;
    }

    function getJoke($id) {}

    function addJoke($joke_text, $author)
    {
        $joke = new Joke();
        return $joke->create($joke_text, $author);
    }

    function deleteJoke($id)
    {

        $joke = new Joke();
        return $joke->delete($id);
    }

    function updateJoke($id, $joke_text, $author)
    {
        $joke = new Joke();
        return $joke->update($id, $joke_text, $author);
    }
}
