<h2>Edit Produk</h2>

<form action="{{ route('produk.update',$produk->id) }}" method="POST">
@csrf
@method('PUT')

<input type="text" name="nama_produk" value="{{ $produk->nama_produk }}"><br>
<input type="text" name="kategori" value="{{ $produk->kategori }}"><br>
<input type="number" name="harga" value="{{ $produk->harga }}"><br>
<input type="number" name="stok" value="{{ $produk->stok }}"><br>

<button>Update</button>
</form>