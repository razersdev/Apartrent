
document.addEventListener('DOMContentLoaded', function () {

    // =====================================
    // 1. NOTIFICATION SYSTEM
    // =====================================

    function showNotification(message, type = 'error') {

        // Hapus notifikasi sebelumnya
        const oldNotification = document.querySelector('.custom-notification');

        if (oldNotification) {
            oldNotification.remove();
        }

        // Membuat elemen notifikasi
        const notification = document.createElement('div');

        notification.className = `custom-notification notification-${type}`;

        const icon = type === 'success' ? 'âœ“' : '!';

        notification.innerHTML = `
            <div class="notification-icon">${icon}</div>

            <div class="notification-content">
                <strong>
                    ${type === 'success' ? 'Berhasil!' : 'Terjadi Kesalahan'}
                </strong>

                <p>${message}</p>
            </div>

            <button type="button" class="notification-close">
                &times;
            </button>
        `;

        document.body.appendChild(notification);

        // Tombol tutup
        notification.querySelector('.notification-close')
            .addEventListener('click', function () {
                notification.remove();
            });

        // Hilang otomatis setelah 5 detik
        setTimeout(function () {
            if (notification.parentElement) {
                notification.remove();
            }
        }, 5000);
    }


    // =====================================
    // 2. FORMAT OTOMATIS NOMINAL DEPOSIT
    // =====================================

    const depositInput = document.getElementById('deposit');

    if (depositInput) {

        depositInput.addEventListener('input', function () {

            // Hapus semua karakter selain angka
            let angka = this.value.replace(/\D/g, '');

            // Format dengan titik pemisah ribuan
            this.value = angka.replace(/\B(?=(\d{3})+(?!\d))/g, '.');

        });

    }


    // =====================================
    // 3. RENTAL FORM VALIDATION
    // =====================================


    // =====================================
    // 4. UNIT IMAGE GALLERY
    // =====================================

    const mainPhoto = document.getElementById('unit-main-photo');
    const thumbnails = document.querySelectorAll('.unit-thumbnail-item');

    if (mainPhoto && thumbnails.length > 0) {
        thumbnails.forEach(function (thumbnail) {
            thumbnail.addEventListener('click', function () {
                mainPhoto.src = this.dataset.image;
                mainPhoto.alt = this.dataset.alt;

                thumbnails.forEach(function (item) {
                    item.classList.remove('active');
                });

                this.classList.add('active');
            });
        });
    }
    const rentalForm = document.querySelector('.rental-form');

    if (!rentalForm) return;

    // Menggunakan validasi custom
    rentalForm.noValidate = true;

    rentalForm.addEventListener('submit', function (event) {

        // =====================================
        // MENGAMBIL DATA FORM
        // =====================================

        const nama = document.getElementById('nama').value.trim();
        const ktp = document.getElementById('ktp').value.trim();
        const email = document.getElementById('email').value.trim();
        const telepon = document.getElementById('telepon').value.trim();
        const alamat = document.getElementById('alamat').value.trim();

        const unit = document.getElementById('unit').value;
        const tipe = document.getElementById('tipe').value;

        const mulai = document.getElementById('tanggal_mulai').value;
        const selesai = document.getElementById('tanggal_selesai').value;

        // Menghapus titik sebelum validasi
        const deposit = document.getElementById('deposit').value
            .replace(/\./g, '')
            .trim();

        const MIN_DEPOSIT = 500000;

        let pesan = '';


        // =====================================
        // 4. VALIDASI KOLOM WAJIB
        // =====================================

        if (
            !nama ||
            !ktp ||
            !email ||
            !telepon ||
            !alamat ||
            !unit ||
            !tipe ||
            !mulai ||
            !selesai ||
            deposit === ''
        ) {

            pesan = 'Semua kolom wajib diisi.';

        }


        // =====================================
        // 5. VALIDASI KTP
        // =====================================

        else if (!/^[0-9]{16}$/.test(ktp)) {

            pesan = 'Nomor KTP harus terdiri dari 16 digit angka.';

        }


        // =====================================
        // 6. VALIDASI EMAIL
        // =====================================

        else if (!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email)) {

            pesan = 'Format email tidak valid.';

        }


        // =====================================
        // 7. VALIDASI TELEPON
        // =====================================

        else if (!/^[0-9]{10,15}$/.test(telepon)) {

            pesan = 'Nomor telepon harus terdiri dari 10 sampai 15 digit.';

        }


        // =====================================
        // 8. VALIDASI TANGGAL
        // =====================================

        else if (selesai <= mulai) {

            pesan = 'Tanggal selesai harus setelah tanggal mulai.';

        }


        // =====================================
        // 9. VALIDASI DEPOSIT
        // =====================================

        else if (!/^[0-9]+$/.test(deposit)) {

            pesan = 'Format deposit tidak valid.';

        }

        else if (!Number.isSafeInteger(Number(deposit))) {

            pesan = 'Nominal deposit terlalu besar.';

        }

        else if (Number(deposit) < MIN_DEPOSIT) {

            pesan = 'Minimal deposit adalah Rp500.000.';

        }


        // =====================================
        // 10. MENAMPILKAN NOTIFIKASI ERROR
        // =====================================

        if (pesan !== '') {

            event.preventDefault();

            showNotification(pesan, 'error');

            return;

        }

        // Jika semua valid, form diteruskan ke PHP

    });

});

