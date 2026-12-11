/**
 * Initialise les boutons de quantité.
 * @returns {void}
 */
function main(){

    const minusButtons = document.querySelectorAll('.cart-quantity__minus');
    const plusButtons = document.querySelectorAll('.cart-quantity__plus');

    minusButtons.forEach(function(button){
        button.addEventListener('click', decreaseQuantity);
    });

    plusButtons.forEach(function(button){
        button.addEventListener('click', increaseQuantity);
    });
}

/**
 * Diminue la quantité du produit.
 * @param {Event} event - Événement de clic.
 * @returns {void}
 */
function decreaseQuantity(event){

    const form = event.currentTarget.form;
    const input = form.querySelector('.cart-quantity__input');

    if(Number(input.value) > 1){

        input.value = Number(input.value) - 1;
        form.requestSubmit();
    }
}

/**
 * Augmente la quantité du produit.
 * @param {Event} event - Événement de clic.
 * @returns {void}
 */
function increaseQuantity(event){

    const form = event.currentTarget.form;
    const input = form.querySelector('.cart-quantity__input');

    if(Number(input.value) < 99){

        input.value = Number(input.value) + 1;
        form.requestSubmit();
    }
}

main();