<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

abstract class MasterController extends Controller
{
    abstract protected function model(): string;
    abstract protected function judul(): string;
    abstract protected function rute(): string;

    public function index()
    {
        return view('master.index', [
            'items' => $this->model()::all(),
            'judul' => $this->judul(),
            'rute'  => $this->rute(),
            'kolom' => $this->kolom(),
        ]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            $this->kolom() => ['required', 'max:100', Rule::unique($this->model(), $this->kolom())],
        ]);
        $this->model()::create($data);
        return back()->with('sukses', $this->judul().' ditambahkan.');
    }

    public function destroy(string $id)
    {
        $item = $this->model()::findOrFail($id);
        if ($item->publikasis()->exists()) {
            return back()->with('gagal', 'Data masih dipakai publikasi.');
        }
        $item->delete();
        return back()->with('sukses', $this->judul().' dihapus.');
    }

    private function kolom(): string
    {
        return 'nama_'.$this->rute();
    }
}