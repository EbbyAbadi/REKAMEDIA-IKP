<?php
namespace App\Http\Controllers;

use App\Models\Kategori;

class KategoriController extends MasterController
{
    protected function model(): string { return Kategori::class; }
    protected function judul(): string { return 'Kategori'; }
    protected function rute(): string  { return 'kategori'; }
}