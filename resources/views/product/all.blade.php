<html> 
    <head> 
        <title>{{ $title }}</title> 
    </head> 
    <body> 
        <table border="1" style="width: 100%"> 
            <tr> 
                <th>No</th> 
                <th>Nama Produk</th> 
                <th>Stok</th> 
                <th>Harga</th> 
                <th>Tersedia</th> 
                <th> 
                    <a href="/produk/tambah">Tambah Produk</a> 
                </th> 
            </tr> 
            @foreach ($data as $index => $produk) 
                <tr> 
                    <td>{{ $index + 1 }}</td> 
                    <td>{{ $produk->nama }}</td> 
                    <td>{{ $produk->stok }}</td> 
                    <td>{{ $produk->harga }}</td> 
                    <td>{{ $produk->tersedia ? 'Ya' : 'Tidak' }}</td> 
                    <th scope="col"> 
                        <a href="/produk/{{ $produk->id }}/ubah">Ubah</a> 
                    </th> 
                </tr> 
            @endforeach 
        </table> 
    </body> 
</html> 