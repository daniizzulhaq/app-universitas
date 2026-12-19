import 'trix';
import 'trix/dist/trix.css';
import './app';

// Labels keep table rows readable as cards on narrow screens.
document.querySelectorAll('.table-admin').forEach((table) => {
    table.setAttribute('role', 'table');
    const labels = [...table.querySelectorAll('thead th')].map((header) => header.textContent.trim());
    table.querySelectorAll('thead, tbody').forEach((group) => group.setAttribute('role', 'rowgroup'));
    table.querySelectorAll('tr').forEach((row) => row.setAttribute('role', 'row'));
    table.querySelectorAll('thead th').forEach((header) => header.setAttribute('role', 'columnheader'));
    table.querySelectorAll('tbody tr').forEach((row) => {
        [...row.cells].forEach((cell, index) => {
            cell.setAttribute('role', 'cell');
            if (cell.colSpan === 1 && labels[index]) cell.dataset.label = labels[index];
        });
    });
});

/*
 * Upload gambar yang disisipkan ke editor Trix ke server.
 * Hanya gambar yang diizinkan; file lain ditolak.
 */
const uploadUrl = document.querySelector('meta[name="editor-upload-url"]')?.content;
const csrf = document.querySelector('meta[name="csrf-token"]')?.content;

document.addEventListener('trix-file-accept', (event) => {
    const allowed = ['image/jpeg', 'image/png', 'image/webp', 'image/gif'];
    if (!allowed.includes(event.file.type) || event.file.size > 4 * 1024 * 1024) {
        event.preventDefault();
        alert('Hanya gambar JPG, PNG, WEBP, atau GIF maksimal 4 MB.');
    }
});

document.addEventListener('trix-attachment-add', (event) => {
    const { attachment } = event;
    if (!attachment.file || !uploadUrl) return;

    const form = new FormData();
    form.append('file', attachment.file);

    const xhr = new XMLHttpRequest();
    xhr.open('POST', uploadUrl, true);
    xhr.setRequestHeader('X-CSRF-TOKEN', csrf);
    xhr.setRequestHeader('Accept', 'application/json');

    xhr.upload.addEventListener('progress', (e) => {
        if (e.lengthComputable) attachment.setUploadProgress((e.loaded / e.total) * 100);
    });

    xhr.addEventListener('load', () => {
        if (xhr.status >= 200 && xhr.status < 300) {
            const { url } = JSON.parse(xhr.responseText);
            attachment.setAttributes({ url, href: url });
        } else {
            attachment.remove();
            alert('Gagal mengunggah gambar.');
        }
    });

    xhr.send(form);
});
