const qInput = document.getElementById('q');
const searchBtn = document.getElementById('searchBtn');
const resultsEl = document.getElementById('results');
const infoEl = document.getElementById('resultsInfo');
const paginationEl = document.getElementById('pagination');
// Upewnij się, że element o id 'account' to Twój przycisk "Zaloguj"
const params = new URLSearchParams(location.search);

// 1. Pobierz frazę z URL LUB z sesji
const urlSearch = params.get('q');
const sessionSearch = sessionStorage.getItem('pendingSearch');

const state = {
    q: urlSearch || sessionSearch || '', 
    page: parseInt(params.get('page') || '1'),
    genre: params.get('genre') || '',
    format: params.get('format') || '',
    sort: params.get('sort') || 'alpha'
};

// 2. Czyścimy flagę pendingSearch, ale nie czyścimy parametrów URL od razu,
// aby zachować stan po odświeżeniu (F5)
sessionStorage.removeItem('pendingSearch');

// 3. Wypełnij pola w UI na podstawie stanu
qInput.value = state.q;
if(document.getElementById('sort')) document.getElementById('sort').value = state.sort;
if(document.getElementById('genre')) document.getElementById('genre').value = state.genre;
if(document.getElementById('format')) document.getElementById('format').value = state.format;


function updateURL(){
    const sp = new URLSearchParams();
    // Dodajemy parametry do URL tylko jeśli istnieją
    if(state.q) sp.set('q', state.q);
    if(state.page > 1) sp.set('page', state.page);
    if(state.sort) sp.set('sort', state.sort);
    if(state.genre) sp.set('genre', state.genre);
    if(state.format) sp.set('format', state.format);
    
    const url = location.pathname + '?' + sp.toString();
    history.replaceState(null, '', url);
}

function renderSkeleton(){
    resultsEl.innerHTML = '';
    for(let i=0; i<4; i++){
        const s = document.createElement('div'); s.className='card';
        s.innerHTML = '<div class="thumb skeleton"></div><div style="flex:1"><div class="skeleton" style="height:18px;width:40%"></div><div style="height:10px"></div><div class="skeleton" style="height:12px;width:70%"></div></div>';
        resultsEl.appendChild(s);
    }
}

async function rentBook(bookId) {
    const button = event.currentTarget; // Pobiera przycisk, który został kliknięty
    const originalText = button.innerText;

    // WIZUALNE ZABLOKOWANIE PRZYCISKU (opcjonalne, zapobiega podwójnym kliknięciom)
    button.disabled = true;
    button.innerText = 'Przetwarzanie...';

    try {
        // WYSYŁKA DANYCH DO SERWERA
        const response = await fetch('wypoz.php', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({ id: bookId })
        });

        const result = await response.json();

        if (result.success) {
            alert(result.message);
            button.innerText = 'Wypożyczono';
            button.classList.add('rented'); // Możesz dodać styl w CSS
        } else {
            alert('Błąd: ' + result.message);
            button.disabled = false;
            button.innerText = originalText;
        }
    } catch (error) {
        console.error('Błąd sieci:', error);
        alert('Wystąpił błąd podczas łączenia z serwerem.');
        button.disabled = false;
        button.innerText = originalText;
    }
}

// Funkcja pomocnicza przywracająca stan przycisku
function resetButton(btn, text) {
    btn.disabled = false;
    btn.innerText = text;
}

// Główna funkcja rezerwacji
function reserveBook(bookId, title) {
    const modal = document.getElementById('reservationModal');
    const bookIdInput = document.getElementById('modal-book-id');
    const bookTitleDisplay = document.getElementById('modal-book-title');

    bookIdInput.value = bookId;
    bookTitleDisplay.innerText = title;

    const dateInputPickup = document.getElementById('odbior_data');
    const dateInputReturn = document.getElementById('zwrot_data');
    // Minimalna data na dzisiaj
    dateInputPickup.min = new Date().toISOString().split("T")[0];

    dateInputPickup.addEventListener('change', function() {
    if (this.value) {
        // Data zwrotu nie może być wcześniejsza niż data odbioru
        dateInputReturn.min = this.value;
        dateInputReturn.value = this.value; // Opcjonalnie ustawia domyślnie tę samą datę

        // Obliczamy datę + 3 miesiące
        let maxDate = new Date(this.value);
        maxDate.setMonth(maxDate.getMonth() + 3);

        // Formatujemy do YYYY-MM-DD
        dateInputReturn.max = maxDate.toISOString().split('T')[0];
    }
    });

    // Pokaż modal
    modal.style.display = 'flex';
}

// Funkcja zamykająca
function closeModal() {
    document.getElementById('reservationModal').style.display = 'none';
}

// Funkcja jest wywoływana po kliknięciu "Potwierdzam" w modalu
function submitReservation() {
    const bookId = document.getElementById('modal-book-id').value;
    const pickupDate = document.getElementById('odbior_data').value;
    const returnDate = document.getElementById('zwrot_data').value;

    if (!pickupDate || !returnDate) {
        alert("Proszę wybrać datę odbioru i zwrotu!");
        return;
    }

    const dataToSend = {
        id: bookId,
        data_odbioru: pickupDate,
        data_zwrotu: returnDate
    };

    fetch('rezerwuj.php', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json'
        },
        body: JSON.stringify(dataToSend) // Zamiana obiektu na tekst JSON
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            alert(data.message);
            location.reload(); // Odśwież stronę, by zobaczyć nowy status
        } else {
            alert("Błąd: " + data.message);
        }
    })
    .catch(error => console.error('Error:', error));
}

function searchAndRender(){
    renderSkeleton();

    const url = 'szukaj.php?' + new URLSearchParams({
        q: state.q,
        genre: state.genre,
        format: state.format,
        sort: state.sort,
        page: state.page
    });

    fetch(url)
        .then(res => res.json())
        .then(data => {
          console.log("Czy zalogowany?", data.isLoggedIn);
          updateURL();
            
          // --- LOGIKA PRZYCISKU GŁÓWNEGO ZALOGUJ (btnsingIn) ---
          const btnsingIn = document.getElementById('btnZalogoj');
          if (btnsingIn) {
              if (data.isLoggedIn) {
                  btnsingIn.style.display = "none"; // Ukryj przycisk logowania jeśli zalogowany
                  console.log("Przycisk ukryty");
              } else {
                  btnsingIn.style.display = ""; // Pokaż jeśli niezalogowany
                  console.log("Przycisk pokazany");
              }
          }else {
            console.error("Nie znaleziono elementu o ID 'btnZalogoj'!");
           }

          infoEl.textContent = `Wyniki wyszukiwania dla: "${state.q}" — ${data.total} pozycji`;
          resultsEl.innerHTML = '';

          if (data.total === 0) {
              resultsEl.innerHTML = '<div class="no-results">Nic nie znaleziono.</div>';
              paginationEl.innerHTML = '';
              return;
          }

          data.items.forEach(it => {
              const c = document.createElement('article');
              c.className = 'card';

              // --- LOGIKA PRZYCISKÓW WYPOŻYCZ / ZAREZERWUJ ---
              let actionButtons = '';

              if (data.isLoggedIn) {
                  // Dla zalogowanych: Pokaż przyciski
                  const isAlreadyRented = it.is_rented > 0;
                  const isAlreadyReserved = it.is_reserved > 0;
                  const czyZajetaPrzezInnych = it.status === 'available' && !isAlreadyReserved;
                  actionButtons = `
                        <div class="actions">
                            <button 
                                class="btn-rent ${isAlreadyRented ? 'rented' : ''}" 
                                ${isAlreadyRented ? 'disabled' : `onclick="rentBook(${it.book_id}, this)"`}
                            >
                                ${isAlreadyRented ? 'Wypożyczona przez ciebie' : (czyZajetaPrzezInnych ? 'Niedostępna' : 'Wypożycz')}
                            </button>
                            <button 
                                class="btn-reserve ${isAlreadyReserved ? 'btn-my-reservation' : ''}"  
                                onclick="reserveBook(${it.book_id}, '${it.title}')"
                                ${isAlreadyReserved || czyZajetaPrzezInnych ? 'disabled' : ''}
                            >
                                ${isAlreadyReserved ? 'Zarezerwowana przez ciebie' : (czyZajetaPrzezInnych ? 'Niedostępna' : 'Zarezerwuj')}
                            </button>
                        </div>
                    `;
              } else {
                  // Dla niezalogowanych
                  actionButtons = `<p class="login-info" style="font-size:0.8em; color:gray;">Zaloguj się, aby wypożyczyć</p>`; 
              }

              c.innerHTML = `
                  <div class="thumb"><img src="${it.okladka}"></div>
                  <div class="meta">
                      <h3>${it.title}</h3>
                      <p>${it.author} · ${it.category} · ${it.status}</p>
                      ${actionButtons}
                  </div>`;
                
              resultsEl.appendChild(c);
          });

          // PAGINACJA
          paginationEl.innerHTML = '';
          // Zabezpieczenie, żeby nie generować tysiąca stron przy pustym data.pages
          const totalPages = data.pages || 1; 
            
          // Prosta paginacja (wyświetla wszystkie numery - przy dużej ilości stron warto ograniczyć)
          if (totalPages > 1) {
              for (let i = 1; i <= totalPages; i++) {
                  const b = document.createElement('button');
                  b.className = 'btn';
                  b.textContent = i;
                  if (i === state.page) b.style.fontWeight = '700';
                  b.onclick = () => { state.page = i; searchAndRender(); };
                  paginationEl.appendChild(b);
              }
          }
      })
      .catch(err => {
          console.error('Błąd pobierania:', err);
          resultsEl.innerHTML = '<div class="error">Wystąpił błąd podczas pobierania danych.</div>';
      });
}

// Event wiring
searchBtn.addEventListener('click', () => { state.q = qInput.value; state.page=1; searchAndRender(); });
qInput.addEventListener('keydown', e => { if(e.key==='Enter'){ state.q = qInput.value; state.page=1; searchAndRender(); } });

if(document.getElementById('sort')) document.getElementById('sort').addEventListener('change', e => { state.sort = e.target.value; state.page=1; searchAndRender(); });
if(document.getElementById('genre')) document.getElementById('genre').addEventListener('change', e => { state.genre = e.target.value; state.page=1; searchAndRender(); });
if(document.getElementById('format')) document.getElementById('format').addEventListener('change', e => { state.format = e.target.value; state.page=1; searchAndRender(); });

if(document.getElementById('resetFilters')) {
    document.getElementById('resetFilters').addEventListener('click', () => { 
        state.genre=''; 
        state.format=''; 
        if(document.getElementById('genre')) document.getElementById('genre').value=''; 
        if(document.getElementById('format')) document.getElementById('format').value=''; 
        state.page=1; 
        searchAndRender(); 
    });
}

searchAndRender();