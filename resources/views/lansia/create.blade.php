<h2>Tambah Data</h2>

<form action="/lansia" method="POST">
@csrf

<input type="text" name="nama" placeholder="Nama"><br>
<input type="text" name="umur" placeholder="Umur"><br>
<input type="text" name="latitude" placeholder="Latitude"><br>
<input type="text" name="longitude" placeholder="Longitude"><br>

<button type="submit">Simpan</button>
</form>