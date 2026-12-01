import './live-search.js';

/**
 * Connects search history to search form.
 */
function main() {
  ajoutOptionProximity();

    const searchForm = document.querySelector('form[role="search"]');
    const searchInput = document.querySelector("#search");
    const searches = getSavedSearches();
    const historyList = createSearchHistory(searches);

    searchInput.setAttribute("list", "search-history");
    searchInput.after(historyList);
}

/**
 * Returns saved searches.
 * @returns {Array<string>}
 */
function getSavedSearches() {
  const savedSearches = localStorage.getItem("searchHistory");

  if (savedSearches === null) {
    return [];
  }

  return JSON.parse(savedSearches);
}

/**
 * Saves the searches.
 * @param {Array<string>} searches
 */
function saveSearches(searches) {
  localStorage.setItem("searchHistory", JSON.stringify(searches));
}

/**
 * Adds a new search to search history.
 * @param {Array<string>} searches
 * @param {string} newSearch
 * @returns {Array<string>}
 */
function addSearch(searches, newSearch) {
  if (newSearch === "") {
    return searches;
  }

  if (searches.some((search) => search.toLowerCase() === newSearch.toLowerCase())) {
    return searches;
  }

  return [...searches, newSearch];
}

/**
 * Saves current search.
 * @param {HTMLInputElement} searchInput
 */
function saveCurrentSearch(searchInput) {
  const searches = getSavedSearches();
  const updatedSearches = addSearch(searches, searchInput.value.trim());

  saveSearches(updatedSearches);
}

/**
 * Creates the search history list.
 * @param {Array<string>} searches
 * @returns {HTMLDataListElement}
 */
function createSearchHistory(searches) {
  const historyList = document.createElement("datalist");
  historyList.id = "search-history";

  searches.forEach((search) => {
    const option = document.createElement("option");
    option.value = search;
    historyList.append(option);
  });

  return historyList;
}

function handleProximity(event) {
  const select = document.querySelector('#sort');

  if (select.value !== 'proximity') {
    return false;
  }

  event.preventDefault();

  getCurrentPositionPromise()
    .then(success)
    .catch(error);

  return true;
}

function getCurrentPositionPromise() {
  return new Promise((resolve, reject) => {
    navigator.geolocation.getCurrentPosition(
      (position) => resolve(position),
      (error) => reject(error),
    );
  });
}

function success(position) {
  const lat = position.coords.latitude;
  const lon = position.coords.longitude;

  const url = new URL(window.location.href);

  url.searchParams.set("latitude", lat);
  url.searchParams.set("longitude", lon);


  window.location.href = url.href;
}

function error() {
  console.log("Accès refusé");
}

function ajoutOptionProximity() {
  const select = document.querySelector('#sort');

  const optionProximity = document.createElement('option');
  optionProximity.value = 'proximity';
  optionProximity.textContent = 'Proximité';

  select.appendChild(optionProximity);
}

main();