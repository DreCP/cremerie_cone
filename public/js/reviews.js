class RequestError extends Error {}

function main() {
  const addReviewLink = document.querySelector(
    'a[href$="/reviews/create"]'
  );

  if (addReviewLink === null) {
    return;
  }

  addReviewLink.addEventListener("click", showReviewForm);
}

/**
 * Shows the review form when the user clicks the link.
 * @param {MouseEvent} event
 * @returns {Promise<void>}
 */
async function showReviewForm(event) {
  event.preventDefault();

  const addReviewLink = event.currentTarget;

  try {
    const reviewForm = await loadReviewForm(addReviewLink.href);
    addReviewLink.replaceWith(reviewForm);

    reviewForm.addEventListener("submit", submitReview);
  } catch (error) {
    console.error(error);
  }
}

/**
 * Loads the review form from the server.
 * @param {string} url
 * @returns {Promise<HTMLFormElement>}
 * @throws {RequestError}
 */
async function loadReviewForm(url) {
  let response;

  try {
    response = await fetch(url);
  } catch {
    throw new RequestError("Unable to communicate with the server.");
  }

  if (!response.ok) {
    throw new RequestError(`HTTP error: ${response.status}`);
  }

  const html = await response.text();
  const page = new DOMParser().parseFromString(html, "text/html");
  const reviewForm = page.querySelector('form[action$="/reviews"]');

  if (reviewForm === null) {
    throw new RequestError("Review form not found.");
  }

  return reviewForm;
}

/**
 * Sends the review when the user submits the form.
 * @param {SubmitEvent} event
 * @returns {Promise<void>}
 */
async function submitReview(event) {
  event.preventDefault();

  const form = event.currentTarget;

  try {
    const response = await sendReview(form);
    const newReviews = await getReviews(response);

    replaceReviews(newReviews);
  } catch (error) {
    showError(form);
    console.error(error);
  }
}

/**
 * Sends the review form to the server.
 * @param {HTMLFormElement} form
 * @returns {Promise<Response>}
 * @throws {RequestError}
 */
async function sendReview(form) {
  let response;

  try {
    response = await fetch(form.action, {
      method: form.method,
      body: new URLSearchParams(new FormData(form)),
    });
  } catch {
    throw new RequestError("Unable to communicate with the server.");
  }

  if (!response.ok) {
    throw new RequestError(`HTTP error: ${response.status}`);
  }

  return response;
}

/**
 * Gets the new reviews section from the server response.
 * @param {Response} response
 * @returns {Promise<HTMLElement>}
 * @throws {RequestError}
 */
async function getReviews(response) {
  const html = await response.text();
  const page = new DOMParser().parseFromString(html, "text/html");
  const newReviews = page.querySelector("#reviews");

  if (newReviews === null) {
    throw new RequestError("Reviews not found.");
  }

  return newReviews;
}

/**
 * Replaces the old reviews with the new reviews.
 * @param {HTMLElement} newReviews
 * @returns {void}
 */
function replaceReviews(newReviews) {
  const oldReviews = document.querySelector("#reviews");

  if (oldReviews === null) {
    return;
  }

  oldReviews.replaceWith(newReviews);
}

/**
 * Shows an error message in the form.
 * @param {HTMLElement} element
 * @returns {void}
 */
function showError(element) {
  const oldError = element.querySelector(".error");

  if (oldError !== null) {
    return;
  }

  const errorMessage = document.createElement("p");

  errorMessage.classList.add("error");
  errorMessage.textContent = "Une erreur est survenue. Veuillez réessayer.";

  element.append(errorMessage);
}

main();