document.addEventListener('DOMContentLoaded', function () {
    // Effacer les champs au chargement de la page
    document.getElementById('username').value = '';
    document.getElementById('password').value = '';
});

 // Fonction pour rediriger vers une version traduite de la page
 function translatePage(lang) {
    if (!lang){
        console.error("Aucune langue selectionnee !")
        return; // Si aucune langue n'est sélectionnée, ne rien faire
    }
    // Obtenez l'URL actuelle
    const currentURL = window.location.href;

    // Construire l'URL pour Google Translate
    const translateURL = 'https://translate.google.com/translate?sl=auto&tl=${lang}&u=${encodeURIComponent(currentURL)}';

    // Rediriger l'utilisateur vers l'URL traduite
    window.location.href = translateURL;
}