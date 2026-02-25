<h2>Data Siswa</h2>

<a href="{{ route('siswa.create') }}">Tambah Data</a>

<table border="1">
<tr>
    <th>Nama</th>
    <th>Umur</th>
    <th>Nilai</th>
    <th>Aksi</th>
</tr>

@foreach($data as $s)
<tr>
    <td>{{ $s->nama }}</td>
    <td>{{ $s->umur }}</td>
    <td>{{ $s->nilai }}</td>
    <td>
        <a href="{{ route('siswa.edit', $s->id) }}">Edit</a>

        <form action="{{ route('siswa.destroy', $s->id) }}" method="POST" style="display:inline;">
            @csrf
            @method('DELETE')
            <button type="submit">Delete</button>
        </form>
    </td>
</tr>
@endforeach
</table>