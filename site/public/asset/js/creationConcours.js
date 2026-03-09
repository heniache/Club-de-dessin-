const anneeInput = document.getElementById('annee');
const saison = document.getElementById('group-saison');

anneeInput.addEventListener('input', function () {
    if (this.value.trim() === '') {
        saison.style.display = 'none';
    } else {
        saison.style.display = '';
    }
});
