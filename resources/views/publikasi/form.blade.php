<x-app-layout>
<div class="max-w-xl mx-auto p-6 bg-white rounded shadow mt-6">
  @include('pesan')
  <form method="POST" enctype="multipart/form-data" class="flex flex-col gap-3"
    action="{{ $publikasi->exists ? route('publikasi.update', $publikasi) : route('publikasi.store') }}">
    @csrf
    @if($publikasi->exists) @method('PUT') @endif

    <label>Platform</label>
    <select name="platform_id">
      @foreach($platforms as $p)
        <option value="{{ $p->id }}" @selected(old('platform_id', $publikasi->platform_id) == $p->id)>{{ $p->nama_platform }}</option>
      @endforeach
    </select>

    <label>Kategori</label>
    <select name="kategori_id">
      @foreach($kategoris as $k)
        <option value="{{ $k->id }}" @selected(old('kategori_id', $publikasi->kategori_id) == $k->id)>{{ $k->nama_kategori }}</option>
      @endforeach
    </select>

    <label>Judul konten</label>
    <input type="text" name="judul_konten" value="{{ old('judul_konten', $publikasi->judul_konten) }}">
    <label>Tanggal tayang</label>
    <input type="date" name="tanggal_tayang" value="{{ old('tanggal_tayang', $publikasi->tanggal_tayang?->format('Y-m-d') ?? date('Y-m-d')) }}">
    <label>Tautan publikasi</label>
    <input type="url" name="link_publikasi" value="{{ old('link_publikasi', $publikasi->link_publikasi) }}">
    <label>Bukti tayang (maks. 2 MB)</label>
    <input type="file" name="bukti_foto" accept="image/*">
    <label>Keterangan</label>
    <textarea name="keterangan">{{ old('keterangan', $publikasi->keterangan) }}</textarea>
    <button class="py-2 bg-gray-800 text-white rounded">Simpan</button>
  </form>
</div>
</x-app-layout>