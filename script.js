const mdp1 = document.querySelector('.mdp1');
const mdp2 = document.querySelector('.mdp2');
const message_error = document.querySelector('.message_error');

function checkPasswords() {
    if (mdp1.value !== mdp2.value) {
        message_error.innerText = "Les mots de passe ne sont pas conformes";
    } else {
        message_error.innerText = "";
    }
}

// Vérifie à chaque frappe dans mdp1 et mdp2
mdp1.addEventListener('keyup', checkPasswords);
mdp2.addEventListener('keyup', checkPasswords);