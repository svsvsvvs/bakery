const openModalButton = document.getElementById('open-auth-modal');
const closeModalButton = document.getElementById('close-auth-modal');
const authModal = document.getElementById('auth-modal');
const modalOverlay = document.querySelector('.modal__overlay');

const modalTabs = document.querySelectorAll('.modal__tab');
const modalPanels = document.querySelectorAll('.modal__panel');

if (openModalButton && authModal) {
    openModalButton.addEventListener('click', () => {
        authModal.classList.add('modal--open');
    });
}

if (closeModalButton && authModal) {
    closeModalButton.addEventListener('click', () => {
        authModal.classList.remove('modal--open');
    });
}

if (modalOverlay && authModal) {
    modalOverlay.addEventListener('click', () => {
        authModal.classList.remove('modal--open');
    });
}

if (modalTabs.length && modalPanels.length) {
    modalTabs.forEach((tab) => {
        tab.addEventListener('click', () => {
            const tabName = tab.dataset.tab;

            modalTabs.forEach((item) => {
                item.classList.remove('modal__tab--active');
            });

            modalPanels.forEach((panel) => {
                panel.classList.remove('modal__panel--active');
            });

            tab.classList.add('modal__tab--active');

            const activePanel = document.querySelector(`.modal__panel[data-panel="${tabName}"]`);
            if (activePanel) {
                activePanel.classList.add('modal__panel--active');
            }
        });
    });
}