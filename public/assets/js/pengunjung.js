/* =========================================
   WEBSITE PUBLIK MASJID AL-MUJAHIDDIN
   JAVASCRIPT
========================================= */

document.addEventListener('DOMContentLoaded', function () {

    /* =====================================
       MOBILE NAVIGATION
    ===================================== */

    const menuButton = document.getElementById('mobileMenuButton');
    const publicNav = document.getElementById('publicNav');

    if (menuButton && publicNav) {

        menuButton.addEventListener('click', function () {
            publicNav.classList.toggle('show');

            const icon = menuButton.querySelector('i');

            if (icon) {
                icon.classList.toggle('fa-bars');
                icon.classList.toggle('fa-xmark');
            }
        });

        publicNav.querySelectorAll('a').forEach(function (link) {
            link.addEventListener('click', function () {
                publicNav.classList.remove('show');

                const icon = menuButton.querySelector('i');

                if (icon) {
                    icon.classList.add('fa-bars');
                    icon.classList.remove('fa-xmark');
                }
            });
        });
    }


    /* =====================================
       NAVBAR BUBBLE + SMOOTH SCROLL
    ===================================== */

    const navLinks = Array.from(
        document.querySelectorAll('.public-nav a[data-section]')
    );

    const sections = [
        'beranda',
        'jadwal-salat',
        'tentang',
        'kegiatan',
        'artikel',
        'pusat-informasi'
    ];

    const isHomePage =
        window.location.pathname === '/' ||
        window.location.pathname.endsWith('/');

    let bubble = null;

    if (publicNav && navLinks.length) {
        bubble = publicNav.querySelector('.nav-bubble');

        if (!bubble) {
            bubble = document.createElement('span');
            bubble.className = 'nav-bubble';
            bubble.setAttribute('aria-hidden', 'true');
            publicNav.prepend(bubble);
        }
    }

    const moveBubble = function (activeLink) {
        if (!publicNav || !bubble || !activeLink) return;

        if (window.innerWidth <= 900) {
            bubble.style.opacity = '0';
            return;
        }

        const navRect = publicNav.getBoundingClientRect();
        const linkRect = activeLink.getBoundingClientRect();

        const left = linkRect.left - navRect.left + publicNav.scrollLeft;

        bubble.style.width = `${linkRect.width}px`;
        bubble.style.left = `${left}px`;
        bubble.style.opacity = '1';
    };

    const setActiveMenu = function (sectionId) {
        let activeLink = null;

        navLinks.forEach(function (link) {
            const isActive = link.dataset.section === sectionId;

            link.classList.toggle('active', isActive);

            if (isActive) {
                activeLink = link;
            }
        });

        if (activeLink) {
            publicNav.classList.add('has-bubble');
            moveBubble(activeLink);
        }
    };

    const scrollToSection = function (sectionId) {

        // Beranda kembali ke bagian paling atas tanpa reload.
        if (sectionId === 'beranda') {
            window.scrollTo({
                top: 0,
                behavior: 'smooth'
            });

            return;
        }

        const target = document.getElementById(sectionId);

        if (!target) return;

        const header = document.querySelector('.public-header');
        const headerHeight = header ? header.offsetHeight : 0;

        const targetTop =
            target.getBoundingClientRect().top +
            window.scrollY -
            headerHeight -
            12;

        window.scrollTo({
            top: Math.max(0, targetTop),
            behavior: 'smooth'
        });
    };

    if (isHomePage) {

        const updateActiveMenu = function () {

            const header = document.querySelector('.public-header');
            const headerHeight = header ? header.offsetHeight : 0;

            const marker =
                window.scrollY + headerHeight + 130;

            let currentSection = 'beranda';

            sections.forEach(function (sectionId) {

                const section = document.getElementById(sectionId);

                if (!section) return;

                const sectionTop =
                    section.getBoundingClientRect().top +
                    window.scrollY;

                if (sectionTop <= marker) {
                    currentSection = sectionId;
                }

            });

            setActiveMenu(currentSection);
        };


        // Klik menu: scroll halus tanpa memuat ulang halaman.
        navLinks.forEach(function (link) {

            link.addEventListener('click', function (event) {

                const sectionId = link.dataset.section;

                if (!sections.includes(sectionId)) return;

                event.preventDefault();

                const newUrl = sectionId === 'beranda'
                    ? window.location.pathname
                    : `${window.location.pathname}#${sectionId}`;

                window.history.replaceState(null, '', newUrl);

                setActiveMenu(sectionId);
                scrollToSection(sectionId);

            });

        });


        // Perubahan menu mengikuti posisi scroll.
        window.addEventListener('scroll', updateActiveMenu, {
            passive: true
        });

        window.addEventListener('resize', function () {

            updateActiveMenu();

            const activeLink =
                publicNav.querySelector('a.active');

            moveBubble(activeLink);

        });

        window.addEventListener('load', updateActiveMenu);

        updateActiveMenu();

    } else {

        // Halaman turunan Pusat Informasi.
        const currentPath =
            window.location.pathname.replace(/^\/|\/$/g, '');

        const informationPages = [
            'pengurus',
            'pusat-informasi',
            'laporan-keuangan',
            'donasi',
            'kontak'
        ];

        if (informationPages.includes(currentPath)) {
            setActiveMenu('pusat-informasi');
        }

    }


    /* =====================================
       PRAYER DASHBOARD CLOCK & COUNTDOWN
    ===================================== */

    const clock = document.getElementById('digitalClock');

    if (clock) {

        const dateElement = document.getElementById('prayerDate');
        const countdown = document.getElementById('prayerCountdown');
        const nextName = document.getElementById('nextPrayerName');

        const prayerCards = [
            ...document.querySelectorAll('.prayer-card')
        ];

        const prayers = prayerCards
            .filter(card => card.dataset.prayer !== 'syuruq')
            .map(card => ({
                name: card.querySelector('.prayer-today-item > span')
                    ?.textContent.trim()
                    || card.querySelector('.prayer-name')?.textContent.trim(),

                time: card.querySelector('.prayer-time')?.textContent.trim(),

                card
            }))
            .filter(prayer =>
                prayer.name &&
                prayer.time &&
                /^\d{2}:\d{2}$/.test(prayer.time)
            );


        const getJakartaTime = () => {

            const parts = new Intl.DateTimeFormat('en-GB', {
                timeZone: 'Asia/Jakarta',
                hour: '2-digit',
                minute: '2-digit',
                second: '2-digit',
                hourCycle: 'h23'
            }).formatToParts(new Date());

            return Object.fromEntries(
                parts.map(part => [part.type, part.value])
            );
        };


        const formatCountdown = seconds => {

            const hours = Math.floor(seconds / 3600);
            const minutes = Math.floor((seconds % 3600) / 60);
            const secs = seconds % 60;

            return [hours, minutes, secs]
                .map(value => String(value).padStart(2, '0'))
                .join(':');
        };


        const updatePrayerDashboard = () => {

            const now = getJakartaTime();

            clock.textContent =
                `${now.hour}:${now.minute}:${now.second}`;

            if (dateElement) {

                dateElement.textContent =
                    new Intl.DateTimeFormat('id-ID', {
                        timeZone: 'Asia/Jakarta',
                        day: '2-digit',
                        month: 'long',
                        year: 'numeric'
                    }).format(new Date());

            }

            if (!prayers.length) {

                if (nextName) {
                    nextName.textContent = 'Jadwal belum tersedia';
                }

                if (countdown) {
                    countdown.textContent = '--:--:--';
                }

                return;
            }


            const currentSeconds =
                Number(now.hour) * 3600 +
                Number(now.minute) * 60 +
                Number(now.second);

            let nextPrayer = null;
            let smallestDifference = Infinity;


            prayers.forEach(prayer => {

                const [hour, minute] =
                    prayer.time.split(':').map(Number);

                let targetSeconds = hour * 3600 + minute * 60;

                if (targetSeconds <= currentSeconds) {
                    targetSeconds += 86400;
                }

                const difference =
                    targetSeconds - currentSeconds;

                if (difference < smallestDifference) {
                    smallestDifference = difference;
                    nextPrayer = prayer;
                }

            });


            prayerCards.forEach(card => {

                card.classList.remove('active');

                const status =
                    card.querySelector('.prayer-status');

                if (status) {
                    status.textContent = '';
                }

            });


            if (nextPrayer) {

                nextPrayer.card.classList.add('active');

                const status =
                    nextPrayer.card.querySelector('.prayer-status');

                if (status) {
                    status.textContent = 'BERIKUTNYA';
                }

                if (nextName) {
                    nextName.textContent =
                        nextPrayer.name.toUpperCase();
                }

                if (countdown) {
                    countdown.textContent =
                        formatCountdown(smallestDifference);
                }

            }

        };


        updatePrayerDashboard();

        setInterval(updatePrayerDashboard, 1000);

    }

    

});


/* =========================================
   NAVBAR SCROLL ANIMATION
========================================= */

(() => {
    const header = document.querySelector('.public-header');

    if (!header) return;

    let ticking = false;

    function updateNavbar() {
        if (window.scrollY > 50) {
            header.classList.add('is-scrolled');
        } else {
            header.classList.remove('is-scrolled');
        }

        ticking = false;
    }

    window.addEventListener('scroll', () => {
        if (!ticking) {
            window.requestAnimationFrame(updateNavbar);
            ticking = true;
        }
    }, { passive: true });

    updateNavbar();
})();
