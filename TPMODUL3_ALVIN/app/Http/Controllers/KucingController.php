<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Kucing;

class KucingController extends Controller
{
    //
    public function index()
    {
        $kucings = Kucing::all();
        return view('DaftarKucing', ['kucings' => $kucings]);
    }

    public function show($id)
    {
        $kucing = Kucing::find($id);
        return view('DetailKucing', ['kucing' => $kucing]);
    }
}