// Funzione per caricare HTML dinamicamente
function loadHTML(id, file, callback) {
  const container = document.getElementById(id);
  if (!container) return; // ⬅️ QUESTA RIGA SALVA TUTTO

  fetch(file)
    .then(response => {
      if (!response.ok) throw new Error("Errore nel caricamento: " + file);
      return response.text();
    })
    .then(data => {
      container.innerHTML = data;
      if (callback) callback();
    })
    .catch(error => console.error(error));
}

// Funzione MODIFICATA per assegnare la voce active
function setActiveMenu(id) {
    const menuDiv = document.getElementById(id);
    if (!menuDiv) return;

    const links = menuDiv.querySelectorAll('a.nav-link');
    
    // Ottiene il nome del file (es. index.html) o una stringa vuota ('') per la root
    const currentPage = window.location.pathname.split('/').pop().toLowerCase(); 
    
    // Controlla se siamo sulla root (l'URL termina con /)
    const isRoot = currentPage === ''; 
    let activeFound = false;

    links.forEach(link => {
        const href = link.getAttribute('href').toLowerCase();
        
        // 1. Rimuovi la classe 'active' da tutti i link per resettare
        link.classList.remove('active');

        // 2. Corrispondenza diretta (se NON siamo sulla root)
        if (href === currentPage && !isRoot) {
            link.classList.add('active');
            activeFound = true;
        
        // 3. Corrispondenza per la ROOT: Siamo sulla root E il link punta a index.html o index.php
        } else if (isRoot && (href === 'index.html' || href === 'index.php')) {
            link.classList.add('active');
            activeFound = true;
        }
    });

    // 4. Fallback per la ROOT se non è stato trovato il link index.html (es. cerca "Home" come testo)
    if (!activeFound && isRoot) {
         links.forEach(link => {
            if (link.textContent.trim().toLowerCase() === "home") {
                link.classList.add('active');
                activeFound = true;
            }
        });
    }

    // 5. IL TUO FALLBACK ORIGINALE: Se ancora NESSUN link è attivo, forza "Servizi"
    if (!activeFound) {
      links.forEach(link => {
        if (link.textContent.trim().toLowerCase() === "servizi") {
          link.classList.add('active');
        }
      });
    }
}

// Importa header, footer e menu per tutte le pagine principali
loadHTML("myheader", "header.html");

//Importa il menu per la LANDING page
loadHTML("menu_landing", "menu_landing.html"); 
loadHTML("footer_landing", "footer_landing.html");