const grid = document.querySelector('#news-grid');
const counter = document.querySelector('#visible-counter');
const toggleBtn = document.querySelector('#toggle-desc');

if (counter) {
    const cards = grid ? grid.querySelectorAll('.card') : [];
    const baseText = counter.textContent;
    counter.textContent = `${baseText} · Карточек в DOM: ${cards.length}`;
}

if (toggleBtn) {
    let hidden = false;
    toggleBtn.addEventListener('click', () => {
        hidden = !hidden;
        document.querySelectorAll('.card-desc').forEach(el => {
            el.classList.toggle('is-hidden', hidden);
        });
        toggleBtn.textContent = hidden ? 'Показать описания' : 'Скрыть описания';
    });
}
