
document.addEventListener('DOMContentLoaded', function () {

    // =====================================
    // ELEMENT SIDEBAR
    // =====================================

    const sidebar = document.getElementById('sidebar');
    const menuToggle = document.getElementById('menuToggle')
        || document.getElementById('sidebarToggle');

    const sidebarClose = document.getElementById('sidebarClose');

    const sidebarOverlay = document.getElementById('sidebarOverlay')
        || document.querySelector('.sidebar-overlay');

    // =====================================
    // SIDEBAR MOBILE
    // =====================================

    function openSidebar() {
        if (!sidebar) return;

        sidebar.classList.add('open');

        if (sidebarOverlay) {
            sidebarOverlay.classList.add('show');
        }

        document.body.style.overflow = 'hidden';
    }

    function closeSidebar() {
        if (!sidebar) return;

        sidebar.classList.remove('open');

        if (sidebarOverlay) {
            sidebarOverlay.classList.remove('show');
        }

        document.body.style.overflow = '';
    }

    if (menuToggle) {
        menuToggle.addEventListener('click', function () {
            if (sidebar && sidebar.classList.contains('open')) {
                closeSidebar();
            } else {
                openSidebar();
            }
        });
    }

    if (sidebarClose) {
        sidebarClose.addEventListener('click', closeSidebar);
    }

    if (sidebarOverlay) {
        sidebarOverlay.addEventListener('click', closeSidebar);
    }

    // =====================================
    // DROPDOWN PUSAT INFORMASI
    // =====================================

    const infoToggle = document.getElementById('infoToggle');
    const infoSubmenu = document.getElementById('infoSubmenu');

    if (infoToggle && infoSubmenu) {

        // Sinkronkan tampilan awal
        const submenuClosed = infoSubmenu.classList.contains('closed');

        infoToggle.classList.toggle('collapsed', submenuClosed);
        infoToggle.setAttribute(
            'aria-expanded',
            String(!submenuClosed)
        );

        // Buka dan tutup dropdown
        infoToggle.addEventListener('click', function () {

            const isClosed = infoSubmenu.classList.toggle('closed');

            infoToggle.classList.toggle('collapsed', isClosed);

            infoToggle.setAttribute(
                'aria-expanded',
                String(!isClosed)
            );

        });
    }

    // =====================================
    // TANGGAL HARI INI
    // =====================================

    const currentDate = document.querySelector('#currentDate span');

    if (currentDate) {
        const now = new Date();

        currentDate.textContent = new Intl.DateTimeFormat('id-ID', {
            weekday: 'long',
            day: 'numeric',
            month: 'long',
            year: 'numeric'
        }).format(now);
    }

    // =====================================
    // TOAST MESSAGE
    // =====================================

    let toastTimer;

    function showToast(message) {

        const toast = document.getElementById('toastMessage');

        if (!toast) return;

        const text = toast.querySelector('span');

        if (text) {
            text.textContent = message;
        }

        toast.classList.add('show');

        clearTimeout(toastTimer);

        toastTimer = setTimeout(function () {
            toast.classList.remove('show');
        }, 3000);
    }

    // =====================================
    // NOTIFIKASI
    // =====================================

    const notificationButton =
        document.getElementById('notificationButton');

    if (notificationButton) {
        notificationButton.addEventListener('click', function () {
            showToast('Belum ada notifikasi baru.');
        });
    }

    // =====================================
    // MENU YANG BELUM TERHUBUNG
    // =====================================

    document.querySelectorAll('.coming-soon').forEach(function (link) {

        link.addEventListener('click', function (event) {

            event.preventDefault();

            showToast(
                'Menu ini akan dihubungkan pada tahap berikutnya.'
            );

        });
    });

});
