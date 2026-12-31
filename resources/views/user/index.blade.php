<x-app-layout>
<div class="max-w-xl mx-auto p-6">
  @include('pesan')
  <form method="POST" action="{{ route('user.store') }}" class="flex flex-col gap-2 mb-4">
    @csrf
    <input type="text" name="name" placeholder="Nama">
    <input type="email" name="email" placeholder="Email">
    <input type="password" name="password" placeholder="Password (min. 8)">
    <select name="role"><option>staff</option><option>admin</option><option>pimpinan</option></select>
    <button class="py-2 bg-gray-800 text-white rounded">Buat akun</button>
  </form>
  @foreach($users as $u)
    <p class="border-b py-2">{{ $u->name }} ({{ $u->email }}), {{ $u->role }}</p>
  @endforeach
</div>
</x-app-layout>