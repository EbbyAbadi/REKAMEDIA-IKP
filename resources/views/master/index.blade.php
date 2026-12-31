<x-app-layout>
<div class="max-w-xl mx-auto p-6">
  <h2 class="text-xl mb-3">Data {{ $judul }}</h2>
  @include('pesan')
  <form method="POST" action="{{ route($rute.'.store') }}" class="flex gap-2 mb-4">
    @csrf
    <input type="text" name="{{ $kolom }}" placeholder="Nama {{ $judul }}">
    <button class="px-4 bg-gray-800 text-white rounded">Tambah</button>
  </form>
  @foreach($items as $item)
    <form method="POST" action="{{ route($rute.'.destroy', $item->id) }}" class="flex justify-between border-b py-2">
      @csrf @method('DELETE')
      <span>{{ $item->$kolom }}</span> <button class="text-red-600">Hapus</button>
    </form>
  @endforeach
</div>
</x-app-layout>