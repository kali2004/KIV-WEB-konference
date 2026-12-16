document.addEventListener('DOMContentLoaded', () => {
    // získání atributů z DOM
    const searchInput  = document.getElementById('filterSearch');
    const authorSelect = document.getElementById('filterAuthor');
    const statusSelect = document.getElementById('filterStatus');
    const resetBtn     = document.getElementById('filterReset');
    const cards        = document.querySelectorAll('.paper-card-item');
    const visibleCount = document.getElementById('visibleCount');
    const noResultsMsg = document.getElementById('noResultsMessage');

    if (cards.length > 0 && searchInput && authorSelect && statusSelect) {
        const applyFilters = () => {
            const query  = searchInput.value.trim().toLowerCase();
            const author = authorSelect.value;
            const status = statusSelect.value;
            let shown    = 0;

            cards.forEach((card) => {
                const matchSearch = query === '' || card.dataset.search.includes(query);
                const matchAuthor = author === 'all' || card.dataset.author === author;
                const matchStatus = status === 'all' || card.dataset.status === status;

                if (matchSearch && matchAuthor && matchStatus) {
                    card.classList.remove('d-none');
                    shown++;
                } else {
                    card.classList.add('d-none');
                }
            });

            if (visibleCount) {
                visibleCount.textContent = String(shown);
            }
            if (noResultsMsg) {
                noResultsMsg.classList.toggle('d-none', shown > 0);
            }
        };

        searchInput.addEventListener('input', applyFilters);
        authorSelect.addEventListener('change', applyFilters);
        statusSelect.addEventListener('change', applyFilters);

        resetBtn?.addEventListener('click', () => {
            searchInput.value  = '';
            authorSelect.value = 'all';
            statusSelect.value = 'all';
            applyFilters();
        });
    }

    // 2. Živé počítadlo znaků pod každým <textarea> (abstrakt článku i komentář recenze)
    document.querySelectorAll('textarea').forEach((textarea) => {
        const counter = document.createElement('div');
        counter.className = 'form-text text-end';

        const updateCounter = () => {
            counter.textContent = `Počet znaků: ${textarea.value.length}`;
        };

        textarea.insertAdjacentElement('afterend', counter);
        textarea.addEventListener('input', updateCounter);
        updateCounter();
    });

    // 3. Automatické skrytí potvrzovacích zelených hlášek po 4 sekundách
    document.querySelectorAll('.alert-success').forEach((alert) => {
        setTimeout(() => {
            alert.style.transition = 'opacity 0.5s ease';
            alert.style.opacity = '0';
            setTimeout(() => alert.remove(), 500);
        }, 4000);
    });
});