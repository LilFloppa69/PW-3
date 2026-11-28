
<html>
    <head>
        <title>Ubah {{ $produk->nama }}</title>
    </head>
    <body>
        <h2>Ubah Data Produk</h2>
        <div>
            <form action="/produk/{{ $produk->id }}/ubah"
                  method="post"
                  enctype="multipart/form-data">

                @method('PUT')
                @csrf

                <div>
                    <label>Foto produk</label><br>
                    <input type="file" name="file_foto" accept="image/*">
                    @if ($produk->file_foto)
                        <p>Foto saat ini: {{ $produk->file_foto }}</p>
                    @endif
                </div>
                <br>

                <div>
                    <label>Nama produk</label><br>
                    <input type="text" name="nama"
                        value="{{ $produk->nama }}">
                </div>
                <br>

                <div>
                    <label>Harga produk</label><br>
                    <input type="number" name="harga"
                        value="{{ $produk->harga }}">
                </div>
                <br>

                <div>
                    <label>Stok produk</label><br>
                    <input type="number" name="stok"
                        value="{{ $produk->stok }}">
                </div>
                <br>

                <div>
                    <label>Tersedia?</label>

                    <input id="ya" type="radio"
                        name="tersedia" value="1"
                        {{ $produk->tersedia ? 'checked' : '' }}>
                    <label for="ya">Ya</label>

                    <input id="tidak" type="radio"
                        name="tersedia" value="0"
                        {{ $produk->tersedia ? '' : 'checked' }}>
                    <label for="tidak">Tidak</label>
                </div>
                <br>

                <div>
                    <label>Deskripsi produk</label><br>
                    <textarea name="deskripsi">{{ $produk->deskripsi }}</textarea>
                </div>
                <br>

                <div>
                    <input type="submit" value="Ubah">
                    <a href="/produk/semuanya">Kembali</a>
                </div>

            </form>
        </div>
    </body>
</html>
