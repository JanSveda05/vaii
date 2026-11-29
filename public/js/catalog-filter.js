function normalizeText(value) {
    return (value || '').toString().trim().toLowerCase();
}

function compareCards(cardA, cardB, sortType) {
    if (sortType === 'price-asc') {
        return parseFloat(cardA.dataset.price || 0) - parseFloat(cardB.dataset.price || 0);
    }
    if (sortType === 'price-desc') {
        return parseFloat(cardB.dataset.price || 0) - parseFloat(cardA.dataset.price || 0);
    }
    if (sortType === 'power-asc') {
        return parseInt(cardA.dataset.power || 0, 10) - parseInt(cardB.dataset.power || 0, 10);
    }
    if (sortType === 'power-desc') {
        return parseInt(cardB.dataset.power || 0, 10) - parseInt(cardA.dataset.power || 0, 10);
    }
    if (sortType === 'name-asc') {
        return (cardA.dataset.name || '').localeCompare(cardB.dataset.name || '', 'sk');
    }
    return parseInt(cardA.dataset.order || 0, 10) - parseInt(cardB.dataset.order || 0, 10);
}

class CatalogFilterManager {
    constructor(gridId) {
        this.grid = document.getElementById(gridId);
        if (!this.grid) {
            return;
        }

        this.searchInput = document.getElementById('catalogSearch');
        this.categorySelect = document.getElementById('catalogCategory');
        this.sortSelect = document.getElementById('catalogSort');
        this.resetButton = document.getElementById('catalogReset');
        this.countText = document.getElementById('catalogCount');
        this.emptyMessage = document.getElementById('catalogEmptyMessage');

        this.cards = Array.from(this.grid.querySelectorAll('.product-card'));
        this.totalCount = this.cards.length;

        this.initEvents();
        this.updateCatalog();
    }

    initEvents() {
        if (this.searchInput) {
            this.searchInput.addEventListener('input', () => this.updateCatalog());
        }
        if (this.categorySelect) {
            this.categorySelect.addEventListener('change', () => this.updateCatalog());
        }
        if (this.sortSelect) {
            this.sortSelect.addEventListener('change', () => this.updateCatalog());
        }
        if (this.resetButton) {
            this.resetButton.addEventListener('click', () => this.resetFilters());
        }
    }

    matchesFilter(card, query, selectedCategory) {
        const name = normalizeText(card.dataset.name);
        const manufacturer = normalizeText(card.dataset.manufacturer);
        const category = normalizeText(card.dataset.category);

        const matchesSearch = query === '' || name.includes(query) || manufacturer.includes(query);
        const matchesCategory = selectedCategory === '' || category === selectedCategory;

        return matchesSearch && matchesCategory;
    }

    updateCatalog() {
        const query = this.searchInput ? normalizeText(this.searchInput.value) : '';
        const selectedCategory = this.categorySelect ? normalizeText(this.categorySelect.value) : '';
        const sortType = this.sortSelect ? this.sortSelect.value : 'default';

        const sortedCards = this.cards.slice().sort((a, b) => compareCards(a, b, sortType));
        sortedCards.forEach((card) => {
            this.grid.appendChild(card);
        });

        let shown = 0;
        sortedCards.forEach((card) => {
            const isVisible = this.matchesFilter(card, query, selectedCategory);
            card.style.display = isVisible ? '' : 'none';
            if (isVisible) {
                shown++;
            }
        });

        if (this.countText) {
            this.countText.textContent = 'Zobrazených položiek: ' + shown + ' / ' + this.totalCount;
        }
        if (this.emptyMessage) {
            this.emptyMessage.hidden = shown > 0;
        }
    }

    resetFilters() {
        if (this.searchInput) {
            this.searchInput.value = '';
        }
        if (this.categorySelect) {
            this.categorySelect.value = '';
        }
        if (this.sortSelect) {
            this.sortSelect.value = 'default';
        }
        this.updateCatalog();
    }
}

document.addEventListener('DOMContentLoaded', () => {
    new CatalogFilterManager('catalogGrid');
});