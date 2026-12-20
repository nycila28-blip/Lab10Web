async function loadArtikel() {
    const container = document.getElementById('daftar-artikel');
    container.textContent = 'Memuat data...';

    try {
        const response = await fetch('/lab10_php_oop/api/artikel.php');

        if (!response.ok) {
            throw new Error('Respons server tidak berhasil');
        }

        const result = await response.json();

        if (!result.success) {
            throw new Error(result.message || 'Data gagal dimuat');
        }

        container.textContent = '';

        if (result.data.length === 0) {
            container.textContent = 'Belum ada artikel.';
            return;
        }

        result.data.forEach(function (artikel) {
            const item = document.createElement('article');
            const judul = document.createElement('h3');
            const isi = document.createElement('p');

            judul.textContent = artikel.judul;
            isi.textContent = artikel.isi;

            item.appendChild(judul);
            item.appendChild(isi);
            container.appendChild(item);
        });
    } catch (error) {
        container.textContent = 'Terjadi kesalahan: ' + error.message;
    }
}

async function kirimArtikel(event) {
    event.preventDefault();

    const form = event.target;
    const pesan = document.getElementById('pesan-api');
    const tombol = form.querySelector('button[type="submit"]');

    const payload = {
        judul: document.getElementById('judul').value.trim(),
        isi: document.getElementById('isi').value.trim()
    };

    pesan.textContent = 'Mengirim...';
    pesan.className = '';
    tombol.disabled = true;

    try {
        const response = await fetch('/lab10_php_oop/api/artikel.php', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify(payload)
        });

        const result = await response.json();

        if (!response.ok || !result.success) {
            throw new Error(result.message || 'Gagal menyimpan artikel');
        }

        pesan.textContent = result.message;
        pesan.className = 'pesan-sukses';
        form.reset();
        await loadArtikel();
    } catch (error) {
        pesan.textContent = 'Terjadi kesalahan: ' + error.message;
        pesan.className = 'pesan-gagal';
    } finally {
        tombol.disabled = false;
    }
}

document.addEventListener('DOMContentLoaded', function () {
    loadArtikel();

    const form = document.getElementById('form-artikel');
    if (form) {
        form.addEventListener('submit', kirimArtikel);
    }
});