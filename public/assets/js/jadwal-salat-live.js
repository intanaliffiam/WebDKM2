
/* =========================================
   JADWAL SALAT LIVE
   MASJID AL-MUJAHIDIN
========================================= */

document.addEventListener("DOMContentLoaded", function () {

    const clock = document.getElementById("liveClock");
    const date = document.getElementById("liveDate");
    const countdown = document.getElementById("prayerCountdown");
    const nextName = document.getElementById("nextPrayerName");
    const nextTime = document.getElementById("nextPrayerTime");

    // Jalankan hanya pada halaman yang memiliki jam salat.
    if (!clock || !date || !countdown || !nextName || !nextTime) {
        return;
    }

    const TIMEZONE = "Asia/Jakarta";

    const prayerItems = Array.from(
        document.querySelectorAll(".prayer-time-item[data-prayer]")
    );

    const prayers = prayerItems
        .map(item => {
            const time = item.dataset.time || "";
            const match = time.match(/^([01]\d|2[0-3]):([0-5]\d)$/);

            if (!match) return null;

            return {
                name: item.dataset.prayer,
                time: time,
                hour: Number(match[1]),
                minute: Number(match[2]),
                element: item
            };
        })
        .filter(Boolean)
        .sort((a, b) => {
            return (a.hour * 60 + a.minute) -
                   (b.hour * 60 + b.minute);
        });

    if (prayers.length === 0) {
        nextName.textContent = "Jadwal tidak tersedia";
        countdown.textContent = "--:--:--";
        nextTime.textContent = "";
        return;
    }

    // Format tanggal dan jam berdasarkan WIB.
    const clockFormatter = new Intl.DateTimeFormat("id-ID", {
        timeZone: TIMEZONE,
        hour: "2-digit",
        minute: "2-digit",
        second: "2-digit",
        hourCycle: "h23"
    });

    const dateFormatter = new Intl.DateTimeFormat("id-ID", {
        timeZone: TIMEZONE,
        weekday: "long",
        day: "numeric",
        month: "long",
        year: "numeric"
    });

    // Mengambil komponen waktu WIB.
    function getWIBParts() {
        const parts = new Intl.DateTimeFormat("en-GB", {
            timeZone: TIMEZONE,
            year: "numeric",
            month: "2-digit",
            day: "2-digit",
            hour: "2-digit",
            minute: "2-digit",
            second: "2-digit",
            hourCycle: "h23"
        }).formatToParts(new Date());

        const result = {};

        parts.forEach(part => {
            result[part.type] = part.value;
        });

        return {
            year: Number(result.year),
            month: Number(result.month),
            day: Number(result.day),
            hour: Number(result.hour),
            minute: Number(result.minute),
            second: Number(result.second)
        };
    }

    // Format hitung mundur.
    function formatCountdown(totalSeconds) {
        const hours = Math.floor(totalSeconds / 3600);
        const minutes = Math.floor((totalSeconds % 3600) / 60);
        const seconds = totalSeconds % 60;

        return [
            String(hours).padStart(2, "0"),
            String(minutes).padStart(2, "0"),
            String(seconds).padStart(2, "0")
        ].join(":");
    }

    // Membuat timestamp untuk waktu salat pada tanggal tertentu.
    function createPrayerTimestamp(year, month, day, hour, minute) {
        const target = new Date(
            Date.UTC(year, month - 1, day, hour, minute, 0)
        );

        // Offset Jakarta adalah UTC+7.
        return target.getTime() - (7 * 60 * 60 * 1000);
    }

    // Memperbarui jam, tanggal, dan hitung mundur.
    function updatePrayerClock() {

        const now = new Date();
        const wib = getWIBParts();

        // Jam digital.
        clock.textContent = clockFormatter.format(now);

        // Tanggal otomatis.
        date.textContent = dateFormatter.format(now);

        // Waktu sekarang dalam timestamp.
        const currentTimestamp = Date.UTC(
            wib.year,
            wib.month - 1,
            wib.day,
            wib.hour,
            wib.minute,
            wib.second
        );

        let nextPrayer = null;
        let nearestTimestamp = null;

        // Bersihkan tanda waktu sebelumnya.
        prayerItems.forEach(item => {
            item.classList.remove("prayer-next");

            const status = item.querySelector(".prayer-status");

            if (status) {
                status.textContent = "";
            }
        });

        // Cari jadwal salat terdekat yang belum tiba.
        for (const prayer of prayers) {

            const prayerTimestamp = createPrayerTimestamp(
                wib.year,
                wib.month,
                wib.day,
                prayer.hour,
                prayer.minute
            );

            if (prayerTimestamp > now.getTime()) {
                nextPrayer = prayer;
                nearestTimestamp = prayerTimestamp;
                break;
            }
        }

        // Jika semua waktu hari ini sudah lewat,
        // pilih Subuh pada hari berikutnya.
        if (!nextPrayer) {

            const fajr = prayers.find(
                prayer => prayer.name === "Subuh"
            );

            if (!fajr) {
                nextName.textContent = "Jadwal tidak tersedia";
                countdown.textContent = "--:--:--";
                nextTime.textContent = "";
                return;
            }

            const tomorrow = new Date(
                Date.UTC(wib.year, wib.month - 1, wib.day + 1)
            );

            nearestTimestamp = createPrayerTimestamp(
                tomorrow.getUTCFullYear(),
                tomorrow.getUTCMonth() + 1,
                tomorrow.getUTCDate(),
                fajr.hour,
                fajr.minute
            );

            nextPrayer = fajr;
            nextTime.textContent = "Besok pukul " + fajr.time;

        } else {
            nextTime.textContent = "Pukul " + nextPrayer.time;
        }

        // Hitung selisih waktu.
        const remainingSeconds = Math.max(
            0,
            Math.floor((nearestTimestamp - now.getTime()) / 1000)
        );

        // Tampilkan nama salat berikutnya.
        nextName.textContent = nextPrayer.name;

        // Tampilkan hitung mundur.
        countdown.textContent = formatCountdown(remainingSeconds);

        // Tandai kartu salat berikutnya.
        nextPrayer.element.classList.add("prayer-next");

        const status = nextPrayer.element.querySelector(".prayer-status");

        if (status) {
            status.textContent = "Berikutnya";
        }
    }

    // Jalankan langsung ketika halaman dibuka.
    updatePrayerClock();

    // Perbarui setiap detik.
    setInterval(updatePrayerClock, 1000);

});
