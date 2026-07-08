// Preview de foto ao selecionar um arquivo no input.
// Uso: <input type="file" id="photo" data-preview="#preview" data-filename="#file-name"
//   data-placeholder="/img/user.png" data-current="/storage/photos/atual.jpg">
document.addEventListener('DOMContentLoaded', function () {
    const input = document.getElementById('photo');
    if (!input) {
        return;
    }

    const previewImg = document.querySelector(input.dataset.preview || '#preview');
    const fileNameSpan = document.querySelector(input.dataset.filename || '#file-name');
    const placeholder = input.dataset.placeholder;
    const current = input.dataset.current || placeholder;

    input.addEventListener('change', function () {
        if (input.files.length > 0) {
            const file = input.files[0];
            if (fileNameSpan) {
                fileNameSpan.textContent = file.name;
            }

            const reader = new FileReader();
            reader.onload = function (event) {
                if (previewImg) {
                    previewImg.src = event.target.result;
                }
            };
            reader.readAsDataURL(file);
        } else {
            if (fileNameSpan) {
                fileNameSpan.textContent = input.dataset.emptyText || 'Nenhum arquivo selecionado';
            }
            if (previewImg) {
                previewImg.src = current;
            }
        }
    });
});
