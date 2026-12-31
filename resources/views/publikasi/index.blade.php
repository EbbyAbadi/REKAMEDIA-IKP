<x-app-layout>
<div class="max-w-6xl mx-auto p-6">
  @include('pesan')
  <form method="GET" class="flex flex-wrap gap-2 mb-4">
    <input type="date" name="dari" value="{{ request('dari') }}">
    <input type="date" name="sampai" value="{{ request('sampai') }}">
    <select name="platform_id">
      <option value="">Semua platform</option>
      @foreach($platforms as $p)
        <option value="{{ $p->id }}" @selected(request('platform_id') == $p->id)>{{ $p->nama_platform }}</option>
      @endforeach
    </select>
    <select name="kategori_id">
      <option value="">Semua kategori</option>
      @foreach($kategoris as $k)
        <option value="{{ $k->id }}" @selected(request('kategori_id') == $k->id)>{{ $k->nama_kategori }}</option>
      @endforeach
    </select>
    <button class="px-4 bg-gray-800 text-white rounded">Filter</button>
    <a href="{{ route('publikasi.cetak', request()->query()) }}" target="_blank" class="p-2 underline">Cetak</a>
    @if(auth()->user()->role !== 'pimpinan')
      <a href="{{ route('publikasi.create') }}" class="p-2 underline">+ Tambah</a>
    @endif
  </form>

  <div class="overflow-x-auto bg-white rounded shadow">
  <table class="w-full text-left">
    <tr><th class="p-2">Tanggal</th><th>Judul</th><th>Platform</th><th>Kategori</th><th>Staf</th><th>Bukti</th><th>Aksi</th></tr>
    @forelse($publikasis as $item)
    <tr class="border-t">
      <td class="p-2">{{ $item->tanggal_tayang->format('d-m-Y') }}</td>
      <td>{{ $item->judul_konten }}</td>
      <td>{{ $item->platform->nama_platform }}</td>
      <td>{{ $item->kategori->nama_kategori }}</td>
      <td>{{ $item->user->name }}</td>
      <td><a href="{{ asset('storage/'.$item->bukti_foto) }}" target="_blank">
        <img src="{{ asset('storage/'.$item->bukti_foto) }}" class="h-12" alt="bukti"></a></td>
      <td>
        <a href="{{ $item->link_publikasi }}" target="_blank" class="underline">Lihat</a>
        @if($item->bolehDiubahOleh(auth()->user()))
          <a href="{{ route('publikasi.edit', $item) }}" class="underline">Ubah</a>
          <form method="POST" action="{{ route('publikasi.destroy', $item) }}" class="inline" onsubmit="return confirm('Hapus data?')">
            @csrf @method('DELETE') <button class="text-red-600">Hapus</button>
          </form>
        @endif
      </td>
    </tr>
    @empty
    <tr><td colspan="7" class="p-4">Belum ada data.</td></tr>
    @endforelse
  </table>
  </div>
  {{ $publikasis->links() }}
</div>
</x-app-layout>