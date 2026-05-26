const addJokeForm = document.getElementById('addJokeForm');
const jokeTextInput = document.getElementById('jokeText');
const authorInput = document.getElementById('author');

addJokeForm.addEventListener('submit', function (e) {
    const jokeText = jokeTextInput.value.trim();
    const author = authorInput.value.trim();

    if (!jokeText || !author) {
        e.preventDefault();
        alert('Preenche o texto da anedota e o autor.');
    }
});
