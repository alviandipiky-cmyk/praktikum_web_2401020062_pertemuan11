<!DOCTYPE html>
<html>
<head>
    <title>Data Buku</title>
</head>
<body>

    <h2>Daftar Buku</h2>
    <p>
    Selamat datang, {{ Auth::user()->name }}!
</p>

<form action="{{ route('logout') }}" method="POST">
    @csrf
    <button type="submit">Logout</button>
</form>

    @if(session('success'))
        <p style="color: green;">
            {{ session('success') }}
        </p>
    @endif

    <a href="{{ route('buku.create') }}">+ Tambah Buku</a>

    <br><br>

    <table border="1" cellpadding="10" cellspacing="0">
        <tr>
            <th>No</th>
            <th>Kode Buku</th>
            <th>Judul Buku</th>
            <th>Kategori</th>
            <th>Aksi</th>
        </tr>

        @forelse($bukus as $buku)
            <tr>
                <td>{{ $loop->iteration }}</td>
                <td>{{ $buku->kode }}</td>
                <td>{{ $buku->judul }}</td>
                <td>{{ $buku->kategori->nama }}</td>
                <td>
                    <a href="{{ route('buku.edit', $buku->id) }}">
                        Edit
                    </a>

                    <form action="{{ route('buku.destroy', $buku->id) }}"
                          method="POST"
                          style="display:inline;">
                        @csrf
                        @method('DELETE')

                        <button type="submit"
                            onclick="return confirm('Yakin ingin menghapus data ini?')">
                            Hapus
                        </button>
                    </form>
                </td>
            </tr>
        @empty
            <tr>
                <td colspan="5">Belum ada data buku.</td>
            </tr>
        @endforelse
    </table>

</body>
</html>
