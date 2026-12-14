const modalIdentitas = document.getElementById('modal-identitas');
const tombolIdentitas = document.getElementById('tombol-identitas');

if (modalIdentitas && tombolIdentitas) {
    let timerTutup;

    const tutupModal = () => {
        modalIdentitas.classList.add('hidden');
        modalIdentitas.classList.remove('flex');
        clearTimeout(timerTutup);
    };

    const bukaModal = () => {
        modalIdentitas.classList.remove('hidden');
        modalIdentitas.classList.add('flex');
        clearTimeout(timerTutup);
        timerTutup = setTimeout(tutupModal, 6000);
    };

    tombolIdentitas.addEventListener('click', () => {
        if (modalIdentitas.classList.contains('hidden')) {
            bukaModal();
        } else {
            tutupModal();
        }
    });

    modalIdentitas.querySelectorAll('[data-tutup-identitas]').forEach((el) => {
        el.addEventListener('click', tutupModal);
    });

    modalIdentitas.addEventListener('click', (event) => {
        if (event.target === modalIdentitas) {
            tutupModal();
        }
    });

    document.addEventListener('keydown', (event) => {
        if (event.key === 'Escape' && !modalIdentitas.classList.contains('hidden')) {
            tutupModal();
        }
    });
}

const modalVersi = document.getElementById('modal-versi');

if (modalVersi) {
    let timerVersi;

    const tutupVersi = () => {
        modalVersi.classList.add('hidden');
        modalVersi.classList.remove('flex');
        clearTimeout(timerVersi);
    };

    const bukaVersi = () => {
        modalVersi.classList.remove('hidden');
        modalVersi.classList.add('flex');
        clearTimeout(timerVersi);
        timerVersi = setTimeout(tutupVersi, 6000);
    };

    if (modalVersi.dataset.bukaAwal === '1') {
        bukaVersi();
    }

    document.querySelectorAll('[data-buka-versi]').forEach((el) => {
        el.addEventListener('click', bukaVersi);
    });

    modalVersi.querySelectorAll('[data-tutup-versi]').forEach((el) => {
        el.addEventListener('click', tutupVersi);
    });

    modalVersi.addEventListener('click', (event) => {
        if (event.target === modalVersi) {
            tutupVersi();
        }
    });

    document.addEventListener('keydown', (event) => {
        if (event.key === 'Escape' && !modalVersi.classList.contains('hidden')) {
            tutupVersi();
        }
    });
}
