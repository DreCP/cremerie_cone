const modal = document.querySelector('#delete-modal');
const forms = document.querySelectorAll('.product-delete-form');
const cancelButton = document.querySelector('#cancel-delete');
const confirmButton = document.querySelector('#confirm-delete');

let selectedForm = null;

/**
 * Initialise les écouteurs d'événements.
 * @returns {void}
 */
function main(){

    forms.forEach(function(form){
        form.addEventListener('submit', openModal);
    });

    cancelButton.addEventListener('click', closeModal);
    confirmButton.addEventListener('click', confirmDelete);
}

/**
 * Ouvre la fenêtre de confirmation.
 * @param {Event} event - Événement de soumission du formulaire.
 * @returns {void}
 */
function openModal(event){

    event.preventDefault();
    selectedForm = event.currentTarget;
    modal.showModal();
}

/**
 * Ferme la fenêtre de confirmation.
 * @returns {void}
 */
function closeModal(){

    modal.close();
}

/**
 * Soumet le formulaire de suppression sélectionné.
 * @returns {void}
 */
function confirmDelete(){

    if(selectedForm !== null){
        selectedForm.submit();
    }
}

main();