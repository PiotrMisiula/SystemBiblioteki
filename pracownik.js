document.addEventListener("DOMContentLoaded", function() {
    const popup_wypoz = document.getElementById("popup-wypoz");
    const popup_zwrot = document.getElementById("popup-zwrot");
    const popup_rezer = document.getElementById("popup-rezer");
    const popup_nowa = document.getElementById("popup-nowa");
    const popup_edytuj = document.getElementById("popup-edytuj");
    const popup_usun = document.getElementById("popup-usun");
    const popup_dodaj = document.getElementById("popup-dodaj");
    const closePopupWypoz = document.getElementById("close-popup-wypoz");
    const closePopupZwrot = document.getElementById("close-popup-zwrot");
    const closePopupRezer = document.getElementById("close-popup-rezer");
    const closePopupNowa = document.getElementById("close-popup-nowa");
    const closePopupEdytuj = document.getElementById("close-popup-edytuj");
    const closePopupUsun = document.getElementById("close-popup-usun");
    const closePopupDodaj = document.getElementById("close-popup-dodaj");
    const wypozycz = document.getElementById("wypozycz");
    const zwrot = document.getElementById("zwrot");
    const rezer = document.getElementById("rezerwacja");
    const nowa = document.getElementById("nowa");
    const usun = document.getElementById("usun");
    const edytuj = document.getElementById("edytuj");
    const dodaj = document.getElementById("dodaj");
    const sekcja_wyporzycz = document.getElementById("section-wypozycz");
    sekcja_wyporzycz.style.display = "none";

    // popup.style.display = "block"; // Pokazuje pop-up po załadowaniu strony

    closePopupWypoz.addEventListener("click", function() {
        popup_wypoz.style.display = "none";  
    });

    closePopupZwrot.addEventListener("click", function() {
        popup_zwrot.style.display = "none";  
    });

    closePopupRezer.addEventListener("click", function() {
        popup_rezer.style.display = "none";  
    });

    closePopupNowa.addEventListener("click", function() {
        popup_nowa.style.display = "none";  
    });

    closePopupEdytuj.addEventListener("click", function() {
        popup_edytuj.style.display = "none";  
    });

    closePopupUsun.addEventListener("click", function() {
        popup_usun.style.display = "none";  
    });

    closePopupDodaj.addEventListener("click", function() {
        popup_dodaj.style.display = "none";  
    });

    wypozycz.addEventListener("click", function() {
        popup_wypoz.style.display = "block"; // Pokazuje pop-up
    });

    zwrot.addEventListener("click", function(){
        popup_zwrot.style.display = "block";
    });

    rezer.addEventListener("click", function(){
        popup_rezer.style.display = "block";
    });

    nowa.addEventListener("click", function(){
        popup_nowa.style.display = "block";
    });

    usun.addEventListener("click", function(){
        popup_usun.style.display = "block";
    });

    edytuj.addEventListener("click", function(){
        popup_edytuj.style.display = "block";
    });

    dodaj.addEventListener("click", function(){
        popup_dodaj.style.display = "block";
    });
});

function szukaj_czlowieka(){
    const numer_czytelnika = document.getElementById("wyszukajj").value.trim();

    if(!numer_czytelnika) {
        alert("Podaj numer karty czytelnika.");
        return;
    }

    fetch("szukaj_czytelnika.php", {
        method: "POST",
        headers: {
            "Content-Type": "application/x-www-form-urlencoded"
        },
        body: "numer=" + encodeURIComponent(numer_czytelnika)
    })
    .then(res => res.json())
    .then(data => {
        // console.log("Otrzymane dane:", data);
        if (data.status !== "ok"){
            alert(data.message);
            return;
        }

        document.getElementById("section-wypozycz").style.display = "block";
        
        const ul = document.getElementById("lista_ksiazek");
        const ul2 = document.getElementById("lista_ksiazek_zarez");
        const naglowek = document.getElementById("naglowek");
        ul.innerHTML = "";
        ul2.innerHTML = "";

        naglowek.innerHTML = `
            <h3>Operacje na wypożyczeniach ${data.czytelnik.imie} ${data.czytelnik.nazwisko}</h3>
        `;

        if (!Array.isArray(data.ksiazki) || data.ksiazki.length === 0) {
            // alert("Brak danych o książkach.");
            ul.innerHTML += `
                <li>Brak wypożyczonych książek.</li>
            `;            
            // return;
        }

        if (!Array.isArray(data.zarezerwowane_ksiazki) || data.zarezerwowane_ksiazki.length === 0) {
            // alert("Brak danych o rezerwacjach");
            ul2.innerHTML += `<li>Brak zarezerwowanych książek.</li>`;
            // return;
        }

        data.ksiazki.forEach(k => {
            ul.innerHTML += `
                <li>${k.title}, termin zwrotu ${k.data_zwrotu}.<br> <button onclick="zwrot_ksiazki(${k.book_id})">Zatwierdź zwrot</button><br><br></li>
            `;
        });

        data.zarezerwowane_ksiazki.forEach(zk => {
            ul2.innerHTML += `
                <li>${zk.title}, Od ${zk.poczatek}, Do ${zk.koniec}<br> <button onclick="odebrana_ksiazka(${zk.book_id}, ${numer_czytelnika}, '${zk.poczatek}', '${zk.koniec}')">Przekaż książkę</button><br><br></li>
            `;
        });
    })
    .catch(err => {
        console.error(err);
        alert("Błąd połączenia z serwerem");
    }); 
}

function zwrot_ksiazki(id_ksiazki) {
    fetch("zwrot.php", {
        method: "POST",
        headers: {
            "Content-Type": "application/x-www-form-urlencoded"
        },
        body: "id_ksiazki=" + encodeURIComponent(id_ksiazki)
    })
    .then(res => res.json())
    .then(data => {
        if (data.status === "ok") {
            alert(data.message);
            location.reload();
            return;
        }
    })
    .catch(err => {
        console.error(err);
        alert("Błąd połączenia z serwerem");
    });
}

function odebrana_ksiazka(id_ksiazki, nr_czytel, data_wypo, data_zwr) {
    fetch("odbior.php", {
        method: "POST",
        headers: {
            "Content-Type": "application/x-www-form-urlencoded"
        },
        body: 
            "id_ksiazki=" + encodeURIComponent(id_ksiazki) +
            "&numer_czytel=" + encodeURIComponent(nr_czytel) +
            "&data_wypo=" + encodeURIComponent(data_wypo) +
            "&data_zwr=" + encodeURIComponent(data_zwr)
    })
    .then(res => res.json())
    .then(data => {
        if (data.status === "ok") {
            alert(data.message);
            location.reload();
            return;
        }
    })
    .catch(err => {
        console.error(err);
        alert("Błąd połączenia z serwerem");
    });
}

function zaladujDane(id) {
    if(!id) {
        document.getElementById('editForm').style.display = 'none';
        return;
    }

    fetch('get_book.php?id=' + id)
        .then(response => response.json())
        .then(data => {
            document.getElementById('bookId').value = data.book_id;
            document.getElementById('title').value = data.title;
            document.getElementById('author').value = data.author;
            document.getElementById('editForm').style.display = 'block';
        });
}

function zapiszZmiany() {
    const payload = {
        id: document.getElementById('bookId').value,
        tytul: document.getElementById('title').value,
        autor: document.getElementById('author').value
    };

    fetch('update_book.php', {
        method: 'POST',
        body: JSON.stringify(payload),
        headers: { 'Content-Type': 'application/json' }
    })
    .then(res => res.text())
    .then(msg => {
        alert(msg);
        location.reload();
    });
}

function usunKsiazke() {
    const id = document.getElementById('bookId').value;
    const tytul = document.getElementById('title').value;

    if (confirm(`Czy na pewno chcesz trwale usunąć książkę: "${tytul}"?`)) {
        fetch('usun.php', {
            method: 'POST',
            body: JSON.stringify({ id: id }),
            headers: { 'Content-Type': 'application/json' }
        })
        .then(res => res.text())
        .then(msg => {
            alert(msg);
            location.reload(); // Odśwież stronę, by zniknęła z listy
        });
    }
}