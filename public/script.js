// document.addEventListener("DOMContentLoaded", function () {
  // const btn = document.getElementById("voir-plus-btn");
  // const step = Infinity; // combien de cartes à afficher par clic

  // btn.addEventListener("click", function () {
    // ⚠️ On re-sélectionne à chaque clic les cartes encore cachées
    // const hiddenCards = document.querySelectorAll('.actualite-card.hidden-card');
    // let count = 0;

    // for (let i = 0; i < hiddenCards.length && count < step; i++) {
      // hiddenCards[i].classList.remove('hidden-card');
      // count++;
    // }

    // S'il ne reste plus aucune carte cachée, on masque le bouton
    // if (document.querySelectorAll('.actualite-card.hidden-card').length === 0) {
      // btn.style.display = 'none';
    // }
  // });
// });
// animation actu
  document.addEventListener("DOMContentLoaded", function () {
    const btn = document.getElementById("voir-plus-btn");

    btn.addEventListener("click", function () {
      const hiddenCards = document.querySelectorAll('.actualite-card.hidden-card');
      const extraCards = document.querySelectorAll('.actualite-card:nth-child(n+4)'); // cartes après la 3e

      if (hiddenCards.length > 0) {
        // ➕ Affiche tout
        extraCards.forEach(card => card.classList.remove('hidden-card'));
        btn.textContent = 'Voir moins';
      } else {
        // ➖ Cache tout sauf les 3 premières
        extraCards.forEach(card => card.classList.add('hidden-card'));
        btn.textContent = 'Voir plus d’actualités';
      }
    });
  });
