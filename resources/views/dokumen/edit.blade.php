<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Dokumen</title>
</head>
<body>

    <h1>Edit Dokumen</h1>

    @if ($errors->any())
        <div style="color: red;">
            @foreach ($errors->all() as $error)
                <p>{{ $error }}</p>
            @endforeach
        </div>
    @endif

    <form action="{{ url('/dokumen/' . $dokumen->id) }}" method="POST">
        @csrf
        @method('PUT')

        <label>Nomor Dokumen</label><br>
        <input type="text" name="nomor"
            value="{{ old('nomor', $dokumen->nomor) }}" required>
        <br><br>

        <label>Judul Dokumen</label><br>
        <input type="text" name="judul"
            value="{{ old('judul', $dokumen->judul) }}" required>
        <br><br>

        <label>Kategori</label><br>
        <select name="kategori_id" required>
            @foreach ($kategoris as $kategori)
                <option value="{{ $kategori->id }}"
                    {{ old('kategori_id', $dokumen->kategori_id) == $kategori->id ? 'selected' : '' }}>
                    {{ $kategori->nama }}
                </option>
            @endforeach
        </select>
        <br><br>

        <button type="submit">Simpan Perubahan</button>
        <a href="{{ url('/dokumen') }}">Kembali</a>
    </form>

</body>
</html>