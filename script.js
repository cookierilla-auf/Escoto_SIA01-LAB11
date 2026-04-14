// API Keys
const searchClient = algoliasearch('MO6EDVFSZR', 'a0e93cae04c09a8d18b471a8927eb2da');

const search = instantsearch({
    indexName: 'movies',
    searchClient: searchClient,
});

search.addWidgets([
    instantsearch.widgets.searchBox({
        container: '#searchbox',
        placeholder: 'Search for movies, directors, or keywords...',
        showSubmit: true,
        showReset: true,
    })
]);

search.addWidgets([
    instantsearch.widgets.infiniteHits({
        container: '#hits',
        templates: {
            showMoreText: 'Show more movies', 
            item(hit) {
                return `
                    <div class="hit-movie">
                        <div class="poster-container">
                            <img src="${hit.poster_url}" alt="${hit.title} poster" onerror="this.src='https://via.placeholder.com/400x600?text=No+Poster'">
                        </div>
                        <div class="hit-info">
                            <h2>${instantsearch.highlight({ attribute: 'title', hit })}</h2>
                            <p class="rating">⭐ ${hit.rating} / 10</p>
                            <p><strong>Genre:</strong> ${hit.genre}</p>
                            <p><strong>Released:</strong> ${hit.release_date}</p>
                            <p class="overview-text">${hit.overview}</p>
                        </div>
                    </div>
                `;
            }
        }
    })
]);

search.addWidgets([
    instantsearch.widgets.refinementList({
        container: '#genre-list',
        attribute: 'genre',
        searchable: true,
        searchablePlaceholder: 'Find a genre...',
        limit: 10,
        showMore: true,
    })
]);

search.start();