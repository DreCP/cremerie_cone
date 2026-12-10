/**
 * Initialise les événements des champs d'images.
 * @returns {void}
 */
function main(){

    const images = document.querySelectorAll('input[type="file"]');

    images.forEach(function(image){
        image.addEventListener('change', validateImage);
    });
}

/**
 * Vérifie que la taille de l'image ne dépasse pas 2 Mo.
 * @param {Event} event - Événement de changement du fichier.
 * @returns {void}
 */
function validateImage(event){

    const input = event.currentTarget;
    const file = input.files[0];

    input.setCustomValidity('');

    if(file && file.size > 2 * 1024 * 1024){

        input.setCustomValidity('L’image ne doit pas dépasser 2 Mo.');
        input.reportValidity();
    }
}

main();