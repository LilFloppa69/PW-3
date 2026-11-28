
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>{{ $title }}</title>
</head>
<body>

    <h2>Tambah Data Produk</h2>

    @if ($errors->any())
        <div style="color: red">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="/produk/simpan"
          method="POST"
          enctype="multipart/form-data">

        @csrf

        <table style="width:100%">

            <tr>
                <td>Foto Produk</td>
                <td>
                    <input type="file" name="file_foto" accept="image/*">
                </td>
            </tr>

            <tr>
                <td>Nama Produk</td>
                <td>
                    <input type="text" name="nama" required>
                </td>
            </tr>

            <tr>
                <td>Harga Produk</td>
                <td>
                    <input type="number" name="harga" required>
                </td>
            </tr>

            <tr>
                <td>Stok Produk</td>
                <td>
                    <input type="number" name="stok" required>
                </td>
            </tr>

            <tr>
                <td>Tersedia?</td>
                <td>
                    <input id="ya" type="radio"
                           name="tersedia" value="1" checked>
                    <label for="ya">Ya</label>

                    <input id="tidak" type="radio"
                           name="tersedia" value="0">
                    <label for="tidak">Tidak</label>
                </td>
            </tr>

            <tr>
                <td>Deskripsi</td>
                <td>
                    <textarea name="deskripsi"></textarea>
                </td>
            </tr>

            <tr>
                <td>
                    <button type="submit">Simpan</button>
                    <a href="/produk/semuanya">Kembali</a>
                </td>
            </tr>

        </table>

    </form>

</body>
</html>
