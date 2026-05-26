const addAlunoForm = document.getElementById('addAlunoForm');
const alunoTextInput = document.getElementById('nome');
const emailInput = document.getElementById('email');

addAlunoForm.addEventListener('submit', function (e) {
    const nome = alunoTextInput.value.trim();
    const email = emailInput.value.trim();

    if (!alunoText || !email) {
        e.preventDefault();
        alert('Preenche o texto do aluno .');
    }
});