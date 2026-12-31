<?php
namespace App\Http\Controllers;

use App\Models\Platform;

class PlatformController extends MasterController
{
    protected function model(): string { return Platform::class; }
    protected function judul(): string { return 'Platform'; }
    protected function rute(): string  { return 'platform'; }
}