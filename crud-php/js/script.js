// Modal konfirmasi hapus
var modalHapus = document.getElementById('modalHapus');
var konfirmasiHapus = document.getElementById('konfirmasiHapus');

if (modalHapus && konfirmasiHapus) {
    document.querySelectorAll('.hapus-link').forEach(function (link) {
        link.addEventListener('click', function (e) {
            e.preventDefault();
            konfirmasiHapus.setAttribute('href', this.getAttribute('data-href'));
            modalHapus.classList.add('show');
        });
    });

    document.querySelectorAll('.tutup-modal').forEach(function (btn) {
        btn.addEventListener('click', function (e) {
            e.preventDefault();
            modalHapus.classList.remove('show');
        });
    });

    modalHapus.addEventListener('click', function (e) {
        if (e.target === modalHapus) {
            modalHapus.classList.remove('show');
        }
    });

    document.addEventListener('keydown', function (e) {
        if (e.key === 'Escape') {
            modalHapus.classList.remove('show');
        }
    });
}

// Toast sukses hilang otomatis
var toast = document.getElementById('toast');
if (toast) {
    setTimeout(function () {
        toast.classList.add('hide');
    }, 2500);
    setTimeout(function () {
        toast.remove();
    }, 3000);
}