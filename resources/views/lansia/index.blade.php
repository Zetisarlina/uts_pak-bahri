<!DOCTYPE html>
<html>
<head>
    <title>Data Lansia</title>

    <link rel="stylesheet" href="https://unpkg.com/leaflet/dist/leaflet.css"/>

    <style>
        #map { height:300px; }
        table { border-collapse: collapse; width:100%; }
        td, th { border:1px solid black; padding:5px; }
    </style>
</head>
<body>

<h2>Data Lansia</h2>

<a href="/lansia/create">Tambah Data</a>

<div id="map"></div>

<table>
<tr>
    <th>Nama</th>
    <th>Umur</th>
    <th>Aksi</th>
</tr>

@foreach($data as $d)
<tr>
    <td>{{ $d->nama }}</td>
    <td>{{ $d->umur }}</td>
    <td>
        <a href="/lansia/{{ $d->id }}/edit">Edit</a>

        <form action="/lansia/{{ $d->id }}" method="POST">
            @csrf
            @method('DELETE')
            <button>Hapus</button>
        </form>
    </td>
</tr>
@endforeach

</table>

<script src="https://unpkg.com/leaflet/dist/leaflet.js"></script>

<script>
var data = JSON.parse('@json($data)');

var map = L.map('map').setView([-8.65, 116.32], 10);

L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png')
.addTo(map);

data.forEach(function(d){
    if(d.latitude && d.longitude){
        L.marker([d.latitude, d.longitude])
        .addTo(map)
        .bindPopup(d.nama);
    }
});
</script>

</body>
</html>