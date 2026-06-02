document.addEventListener('DOMContentLoaded', function () {
    document.querySelectorAll('[data-character-counter]').forEach(function (field) {
        var targetId = field.getAttribute('data-character-counter');
        var target = document.getElementById(targetId);
        var max = parseInt(field.getAttribute('maxlength') || '0', 10);

        function updateCounter() {
            if (!target) return;
            var total = field.value.length;
            target.textContent = max ? total + '/' + max + ' karakter' : total + ' karakter';
        }

        field.addEventListener('input', updateCounter);
        updateCounter();
    });

    document.querySelectorAll('[data-preview-image]').forEach(function (input) {
        input.addEventListener('change', function () {
            var target = document.querySelector(input.getAttribute('data-preview-image'));
            var file = input.files && input.files[0];

            if (!target || !file) return;

            var allowedTypes = ['image/jpeg', 'image/png', 'image/gif', 'image/webp'];
            if (allowedTypes.indexOf(file.type) === -1) {
                alert('Format gambar hanya boleh JPG, PNG, GIF, atau WEBP.');
                input.value = '';
                return;
            }

            if (file.size > 2 * 1024 * 1024) {
                alert('Ukuran gambar maksimal 2MB.');
                input.value = '';
                return;
            }

            target.src = URL.createObjectURL(file);
        });
    });
});
