<?php

namespace App\Http\Controllers\Staf;

use App\Http\Controllers\Controller;
use App\Models\Dosen;
use Illuminate\Http\Request;

class DosenController extends Controller
{
    public function index()
{
    $dosens = Dosen::all(); // Mengambil semua data dosen
    return view('staf.dosen.index', compact('dosens'));
}
}
