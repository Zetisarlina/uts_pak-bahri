<h2>Edit Lansia</h2>

<form action="/lansia/{{ $data->id }}" method="POST">
@csrf
@method('PUT')

<input type="text" name="nama" value="{{ $data->nama }}"><br>
<input type="text" name="umur" value="{{ $data->umur }}"><br>
<input type="text" name="alamat" value="{{ $data->alamat }}"><br>

<button type="submit">Update</button>
</form>