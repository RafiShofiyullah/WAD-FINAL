<?php

namespace App\Http\Controllers;

use App\Models\Meja;
use App\Models\Menu;
use Illuminate\Http\Request;

class MenuController extends Controller
{
    public function index(Request $request)
    {
        $mejas = Meja::orderBy('nomor_meja')->get();

        // Untuk satu meja: menu biasa + menu khusus meja tersebut
        $menus = Menu::with('meja')
            ->when($request->filled('meja_id'), fn ($query) => $query->where(
                fn ($q) => $q->whereNull('meja_id')->orWhere('meja_id', $request->meja_id)
            ))
            ->get();

        return view('menu.index', compact('menus', 'mejas'));
    }

    public function create()
    {
        $mejas = Meja::orderBy('nomor_meja')->get();
        return view('menu.tambah', compact('mejas'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_menu' => 'required',
            'deskripsi' => 'required',
            'harga'     => 'required',
            'halal'     => 'required',
            'meja_id'   => 'nullable|exists:meja,id',
        ]);

        Menu::create([
            'nama_menu' => $request->nama_menu,
            'deskripsi' => $request->deskripsi,
            'harga'     => $request->harga,
            'halal'     => $request->halal,
            'alergen'   => $request->alergen,
            'meja_id'   => $request->meja_id,
        ]);

        return redirect()->route('menu.index')->with('sukses', 'Menu berhasil ditambahkan.');
    }

    public function edit($id)
    {
        $menu = Menu::findOrFail($id);
        $mejas = Meja::orderBy('nomor_meja')->get();
        return view('menu.edit', compact('menu', 'mejas'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'nama_menu' => 'required',
            'deskripsi' => 'required',
            'harga'     => 'required',
            'halal'     => 'required',
            'meja_id'   => 'nullable|exists:meja,id',
        ]);

        $menu = Menu::findOrFail($id);

        $menu->update([
            'nama_menu' => $request->nama_menu,
            'deskripsi' => $request->deskripsi,
            'harga'     => $request->harga,
            'halal'     => $request->halal,
            'alergen'   => $request->alergen,
            'meja_id'   => $request->meja_id,
        ]);

        return redirect()->route('menu.index')->with('sukses', 'Menu berhasil diubah.');
    }

    public function destroy($id)
    {
        Menu::destroy($id);
        return redirect()->route('menu.index')->with('sukses', 'Menu berhasil dihapus.');
    }
}
