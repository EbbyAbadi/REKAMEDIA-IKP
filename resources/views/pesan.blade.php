@if(session('sukses'))
    <p class="mb-3 text-green-600">{{ session('sukses') }}</p>
@endif

@if(session('gagal'))
    <p class="mb-3 text-red-600">{{ session('gagal') }}</p>
@endif

@foreach($errors->all() as $e)
    <p class="text-red-600">{{ $e }}</p>
@endforeach