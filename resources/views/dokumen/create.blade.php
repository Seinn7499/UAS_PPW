<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Dokumen</title>
</head>
<body>

<div class="container">

    <h1>Tambah Dokumen</h1>

    {{-- Menampilkan pesan kesalahan validasi --}}
    @if ($errors->any())
        <div class="error">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ url('/dokumen') }}" method="POST">
        @csrf

        <label>Nomor Dokumen</label>
        <input
            type="text"
            name="nomor"
            value="{{ old('nomor') }}"
            placeholder="Contoh: DK003"
            required
        >

        <label>Judul Dokumen</label>
        <input
            type="text"
            name="judul"
            value="{{ old('judul') }}"
            placeholder="Masukkan judul dokumen"
            required
        >

        <label>Kategori</label>
        <select name="kategori_id" required>
            <option value="">-- Pilih Kategori --</option>

            @foreach ($kategoris as $kategori)
                <option
                    value="{{ $kategori->id }}"
                    {{ old('kategori_id') == $kategori->id ? 'selected' : '' }}
                >
                    {{ $kategori->nama }}
                </option>
            @endforeach
        </select>

        <button type="submit">Simpan Dokumen</button>

        <a href="{{ url('/dokumen') }}">Kembali</a>
    </form>

</div>

</body>
</html>