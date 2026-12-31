<?php
namespace App\Http\Controllers;

use App\Models\{Kategori, Platform, Publikasi};
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class PublikasiController extends Controller
{
    public function index(Request $request)
    {
        $publikasis = $this->query($request)->paginate(10)->withQueryString();
        return view('publikasi.index', $this->pilihan() + compact('publikasis'));
    }

    public function cetak(Request $request)
    {
        $publikasis = $this->query($request)->get();
        return view('publikasi.cetak', compact('publikasis'));
    }

    public function create()
    {
        return view('publikasi.form', $this->pilihan() + ['publikasi' => new Publikasi]);
    }

    public function store(Request $request)
    {
        $data = $this->validasi($request);
        $data['bukti_foto'] = $request->file('bukti_foto')->store('bukti-tayang', 'public');
        $request->user()->publikasis()->create($data);

        return to_route('publikasi.index')->with('sukses', 'Data disimpan.');
    }

    public function edit(Request $request, Publikasi $publikasi)
    {
        abort_unless($publikasi->bolehDiubahOleh($request->user()), 403);
        return view('publikasi.form', $this->pilihan() + compact('publikasi'));
    }

    public function update(Request $request, Publikasi $publikasi)
    {
        abort_unless($publikasi->bolehDiubahOleh($request->user()), 403);
        $data = $this->validasi($request, $publikasi);

        if ($request->hasFile('bukti_foto')) {
            Storage::disk('public')->delete($publikasi->bukti_foto);
            $data['bukti_foto'] = $request->file('bukti_foto')->store('bukti-tayang', 'public');
        }
        $publikasi->update($data);

        return to_route('publikasi.index')->with('sukses', 'Data diperbarui.');
    }

    public function destroy(Request $request, Publikasi $publikasi)
    {
        abort_unless($publikasi->bolehDiubahOleh($request->user()), 403);
        Storage::disk('public')->delete($publikasi->bukti_foto);
        $publikasi->delete();

        return back()->with('sukses', 'Data dihapus.');
    }

    // Method private: hanya dipakai di dalam class ini (enkapsulasi)
    private function query(Request $request)
    {
        return Publikasi::with(['user', 'platform', 'kategori'])
            ->filter($request->query())
            ->latest('tanggal_tayang');
    }

    private function pilihan(): array
    {
        return ['platforms' => Platform::all(), 'kategoris' => Kategori::all()];
    }

    private function validasi(Request $request, ?Publikasi $publikasi = null): array
    {
        return $request->validate([
            'platform_id'    => ['required', 'exists:platforms,id'],
            'kategori_id'    => ['required', 'exists:kategoris,id'],
            'judul_konten'   => ['required', 'string', 'max:255'],
            'tanggal_tayang' => ['required', 'date'],
            'link_publikasi' => ['required', 'url:http,https', 'max:500',
                Rule::unique('publikasis', 'link_publikasi')->ignore($publikasi)],
            'bukti_foto'     => [$publikasi ? 'nullable' : 'required', 'image', 'max:2048'],
            'keterangan'     => ['nullable', 'string'],
        ]);
    }
}