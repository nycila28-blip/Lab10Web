<style>
#form-artikel input[type="text"],
#form-artikel textarea {
    width: 100%;
    max-width: 480px;
    padding: 8px;
    box-sizing: border-box;
}
.pesan-sukses { color: #0a6b2d; font-weight: bold; }
.pesan-gagal  { color: #b00020; font-weight: bold; }
#daftar-artikel article { border-bottom: 1px solid #ddd; padding: 6px 0; }
</style>

<h2>Daftar Artikel dari API</h2>

<h3>Tambah Artikel</h3>
<form id="form-artikel">
    <p>
        <label for="judul">Judul</label><br>
        <input type="text" id="judul" name="judul" maxlength="150" required>
    </p>
    <p>
        <label for="isi">Isi</label><br>
        <textarea id="isi" name="isi" rows="4" required></textarea>
    </p>
    <button type="submit">Kirim</button>
</form>

<p id="pesan-api" aria-live="polite"></p>

<h3>Artikel Tersimpan</h3>
<div id="daftar-artikel" aria-live="polite"></div>

<script src="/lab10_php_oop/assets/js/artikel-api.js" defer></script>