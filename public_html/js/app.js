
document.addEventListener('DOMContentLoaded', function () {

    // =====================================
    // 1. MOBILE NAVIGATION - HAMBURGER
    // =====================================

    const menuToggle = document.querySelector('.menu-toggle');
    const mobileNavigation = document.getElementById('mobile-navigation');

    if (menuToggle && mobileNavigation) {

        menuToggle.addEventListener('click', function () {
            const isOpen =
                menuToggle.getAttribute('aria-expanded') === 'true';

            menuToggle.setAttribute('aria-expanded', String(!isOpen));

            menuToggle.setAttribute(
                'aria-label',
                isOpen ? 'Buka menu navigasi' : 'Tutup menu navigasi'
            );

            mobileNavigation.classList.toggle('is-open', !isOpen);
        });

        // Tutup menu setelah link dipilih
        mobileNavigation.querySelectorAll('a').forEach(function (link) {
            link.addEventListener('click', function () {
                menuToggle.setAttribute('aria-expanded', 'false');
                menuToggle.setAttribute('aria-label', 'Buka menu navigasi');
                mobileNavigation.classList.remove('is-open');
            });
        });

        // Tutup menu jika klik di luar navigasi
        document.addEventListener('click', function (event) {
            if (
                !mobileNavigation.contains(event.target) &&
                !menuToggle.contains(event.target)
            ) {
                menuToggle.setAttribute('aria-expanded', 'false');
                menuToggle.setAttribute('aria-label', 'Buka menu navigasi');
                mobileNavigation.classList.remove('is-open');
            }
        });

        // Tutup menu dengan tombol Escape
        document.addEventListener('keydown', function (event) {
            if (event.key === 'Escape') {
                menuToggle.setAttribute('aria-expanded', 'false');
                menuToggle.setAttribute('aria-label', 'Buka menu navigasi');
                mobileNavigation.classList.remove('is-open');
            }
        });
    }


    // =====================================
    // 2. NOTIFICATION SYSTEM
    // =====================================

    function showNotification(message, type = 'error') {

        const oldNotification = document.querySelector(
            '.custom-notification'
        );

        if (oldNotification) {
            oldNotification.remove();
        }

        const notification = document.createElement('div');

        notification.className =
            `custom-notification notification-${type}`;

        const icon = type === 'success' ? '✓' : '!';

        notification.innerHTML = `
            <div class="notification-icon">${icon}</div>

            <div class="notification-content">
                <strong>
                    ${type === 'success'
                        ? 'Berhasil!'
                        : 'Terjadi Kesalahan'}
                </strong>

                <p></p>
            </div>

            <button
                type="button"
                class="notification-close"
                aria-label="Tutup notifikasi"
            >
                &times;
            </button>
        `;

        // Masukkan pesan sebagai teks agar HTML tidak dieksekusi
        notification.querySelector(
            '.notification-content p'
        ).textContent = message;

        document.body.appendChild(notification);

        notification.querySelector(
            '.notification-close'
        ).addEventListener('click', function () {
            notification.remove();
        });

        setTimeout(function () {
            if (notification.parentElement) {
                notification.remove();
            }
        }, 5000);
    }


    // =====================================
    // 3. FORMAT OTOMATIS NOMINAL DEPOSIT
    // =====================================

    const depositInput = document.getElementById('deposit');

    if (depositInput) {

        depositInput.addEventListener('input', function () {

            let angka = this.value.replace(/\D/g, '');

            this.value = angka.replace(
                /\B(?=(\d{3})+(?!\d))/g,
                '.'
            );

        });
    }


    // =====================================
    // 4. UNIT IMAGE GALLERY
    // =====================================

    const mainPhoto = document.getElementById('unit-main-photo');
    const thumbnails = document.querySelectorAll('.unit-thumbnail-item');

    const galleryPrev = document.getElementById('unit-gallery-prev');
    const galleryNext = document.getElementById('unit-gallery-next');

    const zoomTrigger = document.getElementById('unit-zoom-trigger');
    const lightbox = document.getElementById('unit-lightbox');

    const lightboxPhoto = document.getElementById('unit-lightbox-photo');
    const lightboxCaption = document.getElementById('unit-lightbox-caption');

    const lightboxClose = document.getElementById('unit-lightbox-close');
    const lightboxPrev = document.getElementById('unit-lightbox-prev');
    const lightboxNext = document.getElementById('unit-lightbox-next');

    if (mainPhoto && thumbnails.length > 0) {

        const thumbnailList = Array.from(thumbnails);

        let activePhotoIndex = Math.max(
            0,
            thumbnailList.findIndex(function (thumbnail) {
                return thumbnail.classList.contains('active');
            })
        );

        function showPhoto(index) {

            activePhotoIndex =
                (index + thumbnailList.length) % thumbnailList.length;

            const selectedThumbnail =
                thumbnailList[activePhotoIndex];

            mainPhoto.src = selectedThumbnail.dataset.image;
            mainPhoto.alt = selectedThumbnail.dataset.alt || '';

            zoomTrigger?.setAttribute(
                'aria-label',
                'Perbesar foto: ' + mainPhoto.alt
            );

            thumbnailList.forEach(function (thumbnail, thumbnailIndex) {

                thumbnail.classList.toggle(
                    'active',
                    thumbnailIndex === activePhotoIndex
                );

            });

            if (lightbox && lightbox.open) {
                syncLightboxPhoto();
            }
        }

        function syncLightboxPhoto() {

            if (!lightboxPhoto || !lightboxCaption) {
                return;
            }

            lightboxPhoto.src = mainPhoto.src;
            lightboxPhoto.alt = mainPhoto.alt;

            lightboxCaption.textContent = mainPhoto.alt;
        }

        // Klik thumbnail
        thumbnailList.forEach(function (thumbnail, index) {

            thumbnail.addEventListener('click', function () {
                showPhoto(index);
            });

        });

        // Tombol foto sebelumnya
        galleryPrev?.addEventListener('click', function () {
            showPhoto(activePhotoIndex - 1);
        });

        // Tombol foto berikutnya
        galleryNext?.addEventListener('click', function () {
            showPhoto(activePhotoIndex + 1);
        });

        // Buka lightbox
        zoomTrigger?.addEventListener('click', function () {

            if (!lightbox) {
                return;
            }

            syncLightboxPhoto();

            if (typeof lightbox.showModal === 'function') {
                lightbox.showModal();
            } else {
                lightbox.setAttribute('open', '');
            }
        });

        // Tutup lightbox
        lightboxClose?.addEventListener('click', function () {

            if (lightbox?.close) {
                lightbox.close();
            } else {
                lightbox?.removeAttribute('open');
            }

            zoomTrigger?.focus();
        });

        // Navigasi foto dalam lightbox
        lightboxPrev?.addEventListener('click', function () {
            showPhoto(activePhotoIndex - 1);
        });

        lightboxNext?.addEventListener('click', function () {
            showPhoto(activePhotoIndex + 1);
        });

        // Klik area luar foto untuk menutup
        lightbox?.addEventListener('click', function (event) {

            if (event.target === lightbox) {
                lightbox.close?.();
            }

        });

        // Navigasi keyboard
        lightbox?.addEventListener('keydown', function (event) {

            if (event.key === 'ArrowLeft') {
                showPhoto(activePhotoIndex - 1);
            }

            if (event.key === 'ArrowRight') {
                showPhoto(activePhotoIndex + 1);
            }

        });
    }


    // =====================================
    // 5. RENTAL FORM VALIDATION
    // =====================================

    const rentalForm = document.querySelector('.rental-form');

    if (!rentalForm) {
        return;
    }

    rentalForm.noValidate = true;

    rentalForm.addEventListener('submit', function (event) {

        // Ambil data form
        const nama = document.getElementById('nama').value.trim();
        const ktp = document.getElementById('ktp').value.trim();
        const email = document.getElementById('email').value.trim();

        const telepon = document.getElementById('telepon').value.trim();
        const alamat = document.getElementById('alamat').value.trim();

        const unit = document.getElementById('unit').value;
        const tipe = document.getElementById('tipe').value;

        const mulai = document.getElementById('tanggal_mulai').value;
        const selesai = document.getElementById('tanggal_selesai').value;

        const deposit = document.getElementById('deposit').value
            .replace(/\./g, '')
            .trim();

        const MIN_DEPOSIT = 500000;

        let pesan = '';

        // Validasi kolom wajib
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

        // Validasi KTP
        else if (!/^[0-9]{16}$/.test(ktp)) {

            pesan = 'Nomor KTP harus terdiri dari 16 digit angka.';

        }

        // Validasi email
        else if (!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email)) {

            pesan = 'Format email tidak valid.';

        }

        // Validasi telepon
        else if (!/^[0-9]{10,15}$/.test(telepon)) {

            pesan =
                'Nomor telepon harus terdiri dari 10 sampai 15 digit.';

        }

        // Validasi tanggal
        else if (selesai <= mulai) {

            pesan =
                'Tanggal selesai harus setelah tanggal mulai.';

        }

        // Validasi deposit
        else if (!/^[0-9]+$/.test(deposit)) {

            pesan = 'Format deposit tidak valid.';

        }

        else if (!Number.isSafeInteger(Number(deposit))) {

            pesan = 'Nominal deposit terlalu besar.';

        }

        else if (Number(deposit) < MIN_DEPOSIT) {

            pesan = 'Minimal deposit adalah Rp500.000.';

        }

        // Tampilkan notifikasi jika ada kesalahan
        if (pesan !== '') {

            event.preventDefault();

            showNotification(pesan, 'error');

            return;
        }

        // Jika valid, form diteruskan ke PHP

    });

});