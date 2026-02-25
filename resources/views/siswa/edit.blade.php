<h2>Edit Data Siswa</h2>

<form action="{{ route('siswa.update', $siswa->id) }}" method="POST">
    @csrf
    @method('PUT')

    Nama: <input type="text" name="nama" value="{{ $siswa->nama }}"><br>
    Umur: <input type="number" name="umur" value="{{ $siswa->umur }}"><br>
    Nilai: <input type="text" name="nilai" value="{{ $siswa->nilai }}"><br>

    <button type="submit">Update</button>
</form>