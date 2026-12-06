
document.addEventListener('DOMContentLoaded', function () {

    // PREVIEW LOGO DAN FOTO
    function setupImagePreview(inputId, previewId) {
        const input = document.getElementById(inputId);
        const preview = document.getElementById(previewId);

        if (!input || !preview) return;

        const originalContent = preview.innerHTML;
        let currentUrl = null;

        input.addEventListener('change', function () {
            const file = this.files[0];

            if (!file) return;

            const allowedTypes = [
                'image/jpeg',
                'image/png',
                'image/webp'
            ];

            if (!allowedTypes.includes(file.type)) {
                alert('Format gambar harus JPG, PNG, atau WEBP.');
                this.value = '';
                return;
            }

            const maxSize = inputId === 'logoInput'
                ? 2 * 1024 * 1024
                : 5 * 1024 * 1024;

            if (file.size > maxSize) {
                alert(
                    inputId === 'logoInput'
                        ? 'Ukuran logo maksimal 2 MB.'
                        : 'Ukuran foto maksimal 5 MB.'
                );

                this.value = '';
                return;
            }

            if (currentUrl) {
                URL.revokeObjectURL(currentUrl);
            }

            currentUrl = URL.createObjectURL(file);

            const image = document.createElement('img');
            image.src = currentUrl;
            image.alt = 'Preview gambar';

            preview.replaceChildren(image);
        });

        input.addEventListener('resetPreview', function () {
            if (currentUrl) {
                URL.revokeObjectURL(currentUrl);
                currentUrl = null;
            }

            preview.innerHTML = originalContent;
        });
    }

    setupImagePreview('logoInput', 'logoPreview');
    setupImagePreview('mosqueInput', 'mosquePreview');


    // RESET FORM DAN PREVIEW
    const resetButton = document.getElementById('resetForm');
    const form = document.getElementById('profilForm');

    if (resetButton && form) {
        resetButton.addEventListener('click', function () {
            setTimeout(function () {
                const logoInput = document.getElementById('logoInput');
                const mosqueInput = document.getElementById('mosqueInput');

                if (logoInput) {
                    logoInput.dispatchEvent(new Event('resetPreview'));
                }

                if (mosqueInput) {
                    mosqueInput.dispatchEvent(new Event('resetPreview'));
                }
            }, 0);
        });
    }


    // TOMBOL SIMPAN
    if (form) {
        form.addEventListener('submit', function () {
            const saveButton = document.getElementById('saveButton');

            if (!saveButton) return;

            saveButton.disabled = true;
            saveButton.innerHTML =
                '<i class="fa-solid fa-spinner fa-spin"></i> Menyimpan...';
        });
    }


    // TUTUP ALERT BERHASIL
    const closeAlert = document.getElementById('closeAlert');
    const successAlert = document.getElementById('successAlert');

    if (closeAlert && successAlert) {
        closeAlert.addEventListener('click', function () {
            successAlert.remove();
        });
    }

});
