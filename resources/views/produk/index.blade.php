<h2>Data Produk Kosmetik</h2>

<a href="{{ route('produk.create') }}">Tambah</a>

<table border="1">
<tr>
    <th>No</th>
    <th>Nama</th>
    <th>Kategori</th>
    <th>Harga</th>
    <th>Stok</th>
    <th>Aksi</th>
</tr>

@foreach($produk as $p)
<tr>
    <td>{{ $loop->iteration }}</td>
    <td>{{ $p->nama_produk }}</td>
    <td>{{ $p->kategori }}</td>
    <td>{{ $p->harga }}</td>
    <td>{{ $p->stok }}</td>
    <td>
        <a href="{{ route('produk.show',$p->id) }}">Detail</a>
        <a href="{{ route('produk.edit',$p->id) }}">Edit</a>

        <form action="{{ route('produk.destroy',$p->id) }}" method="POST">
            @csrf
            @method('DELETE')
            <button>Hapus</button>
        </form>
    </td>
</tr>
@endforeach

</table>

{{ $produk->links() }}