function main() {
  document.addEventListener("submit", submitReview);
}

/**
 * Envoie le formulaire au serveur.
 * @param {HTMLFormElement} form
 * @returns {Promise<Response>}
 */
async function sendReview(form) {
  const response = await fetch(form.action, {
    method: form.method,
    body: new FormData(form)
  });

  if (!response.ok) {
    throw new Error("Impossible de traiter votre demande.");
  }

  return response;
}

/**
 * Récupère la section des avis actualisée.
 * @param {Response} response
 * @returns {Promise<HTMLElement>}
 */
async function getReviews(response) {
  const html = await response.text();
  const page = new DOMParser().parseFromString(html, "text/html");
  const reviews = page.querySelector("#reviews");

  if (!reviews) {
    throw new Error("Impossible de récupérer les avis.");
  }

  return reviews;
}

/**
 * Remplace la section des avis.
 * @param {HTMLElement} reviews
 */
function replaceReviews(reviews) {
  const oldReviews = document.querySelector("#reviews");

  oldReviews.replaceWith(reviews);
}

/**
 * Affiche un message d'erreur dans le formulaire.
 * @param {HTMLFormElement} form
 */
function showError(form) {
  if (form.querySelector(".shop-form__error")) {
    return;
  }

  const message = document.createElement("p");

  message.className = "shop-form__error";
  message.textContent = "Une erreur est survenue. Veuillez réessayer.";
  message.setAttribute("role", "alert");

  form.append(message);
}

/**
 * Gère la publication et la suppression d'un avis.
 * @param {SubmitEvent} event
 */
async function submitReview(event) {
  const form = event.target;

  if (!form.matches(".review-form, .review-delete-form")) {
    return;
  }

  event.preventDefault();

  const button = form.querySelector('button[type="submit"]');

  button.disabled = true;

  try {
    const response = await sendReview(form);
    const reviews = await getReviews(response);

    replaceReviews(reviews);

  } catch (error) {
    showError(form);

  } finally {
    button.disabled = false;
  }
}

main();