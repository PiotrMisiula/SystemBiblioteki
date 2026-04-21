// Kod na stronie głównej (podpięty pod przycisk szukaj)
const searchInput = document.getElementById('mojInput');
const searchBtn = document.getElementById('mojPrzycisk');

searchBtn.addEventListener('click', () => {
    const query = searchInput.value;
    if (query) {
        // Zapisujemy frazę w pamięci sesji
        sessionStorage.setItem('pendingSearch', query);
        // Przekierowujemy na czystą stronę z wynikami
        window.location.href = 'szukaj.html'; 
    }
});