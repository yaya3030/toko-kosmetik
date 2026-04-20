<h2>Tambah Produk</h2>

<form action="{{ route('produk.store') }}" method="POST">
@csrf

<input type="text" name="nama_produk" placeholder="Nama"><br>
<input type="text" name="kategori" placeholder="Kategori"><br>
<input type="number" name="harga" placeholder="Harga"><br>
<input type="number" name="stok" placeholder="Stok"><br>

<button>Simpan</button>
</form>