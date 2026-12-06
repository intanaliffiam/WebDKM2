
document.addEventListener('DOMContentLoaded', function () {
    const inputFoto = document.getElementById('foto');
    const previewContainer = document.getElementById('kg-preview-container');

    if (!inputFoto || !previewContainer) return;

    inputFoto.addEventListener('change', function () {
        previewContainer.innerHTML = '';

        const files = Array.from(this.files);

        files.forEach(function (file) {
            if (!file.type.startsWith('image/')) return;

            const reader = new FileReader();

            reader.onload = function (event) {
                const item = document.createElement('div');
                item.className = 'kg-preview-item';

                const image = document.createElement('img');
                image.src = event.target.result;
                image.alt = file.name;

                const caption = document.createElement('span');
                caption.textContent = file.name;

                item.appendChild(image);
                item.appendChild(caption);

                previewContainer.appendChild(item);
            };

            reader.readAsDataURL(file);
        });
    });
});
