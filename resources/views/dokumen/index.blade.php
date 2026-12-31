<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Arsip Dokumen Program Studi</title>
</head>
<body>

<div class="container">

    <h1>Arsip Dokumen Program Studi</h1>

    <p>
        Login sebagai:
        <strong>{{ auth()->user()->name }}</strong>
        ({{ auth()->user()->role }})
    </p>

    <form action="{{ url('/logout') }}" method="POST" class="logout">
        @csrf
        <button type="submit">Logout</button>
    </form>

    <hr>

    @if(session('success'))
        <p class="success">{{ session('success') }}</p>
    @endif

    {{-- Pencarian dan filter kategori --}}
    <form action="{{ url('/dokumen') }}" method="GET">

        <input
            type="text"
            name="cari"
            placeholder="Cari judul dokumen..."
            value="{{ request('cari') }}"
        >

        <select name="kategori_id">
            <option value="">Semua Kategori</option>

            @foreach($kategoris as $kategori)
                <option
                    value="{{ $kategori->id }}"
                    {{ request('kategori_id') == $kategori->id ? 'selected' : '' }}
                >
                    {{ $kategori->nama }}
                </option>
            @endforeach
        </select>

        <button type="submit">Cari / Filter</button>
        <a href="{{ url('/dokumen') }}">Reset</a>

    </form>

    {{-- Tombol tambah hanya untuk admin --}}
    @if(auth()->user()->role === 'admin')
        <p>
            <a href="{{ url('/dokumen/create') }}">
                <button type="button">+ Tambah Dokumen</button>
            </a>
        </p>
    @endif

    <table>
        <thead>
            <tr>
                <th>No.</th>
                <th>Nomor Dokumen</th>
                <th>Judul Dokumen</th>
                <th>Kategori</th>

                @if(auth()->user()->role === 'admin')
                    <th>Aksi</th>
                @endif
            </tr>
        </thead>

        <tbody>
            @forelse($dokumens as $index => $dokumen)
                <tr>
                    <td>{{ $index + 1 }}</td>
                    <td>{{ $dokumen->nomor }}</td>
                    <td>{{ $dokumen->judul }}</td>
                    <td>{{ $dokumen->kategori->nama }}</td>

                    @if(auth()->user()->role === 'admin')
                        <td>
                            <a href="{{ url('/dokumen/' . $dokumen->id . '/edit') }}">
                                Edit
                            </a>

                            <form
                                action="{{ url('/dokumen/' . $dokumen->id) }}"
                                method="POST"
                                style="display:inline;"
                                onsubmit="return confirm('Yakin ingin menghapus dokumen ini?')"
                            >
                                @csrf
                                @method('DELETE')

                                <button type="submit">Hapus</button>
                            </form>
                        </td>
                    @endif
                </tr>
            @empty
                <tr>
                    <td colspan="{{ auth()->user()->role === 'admin' ? 5 : 4 }}">
                        Tidak ada dokumen ditemukan.
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>

</div>

</body>
</html>