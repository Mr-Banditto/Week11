<?php

namespace App\Http\Controllers;

use App\Models\Menu;
use Illuminate\Http\Request;

class MenuController extends Controller
{
    public function index()
    {
        return response()->json([
            'success' => true,
            'data' => Menu::with('restoran')->get()
        ]);
    }

    public function show($id)
    {
        $menu = Menu::with('restoran')->findOrFail($id);

        return response()->json([
            'success' => true,
            'data' => $menu
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'restoran_id' => 'required|exists:restorans,id',
            'nama' => 'required|string|min:3',
            'harga' => 'required|integer|min:1000',
            'jumlah' => 'required|integer|min:1'
        ]);

        $menu = Menu::create($validated);

        return response()->json([
            'success' => true,
            'message' => 'Menu berhasil ditambahkan',
            'data' => $menu->load('restoran')
        ]);
    }

    public function update(Request $request, $id)
    {
        $menu = Menu::findOrFail($id);

        $menu->update($request->only(['nama', 'harga', 'jumlah']));

        return response()->json([
            'success' => true,
            'data' => $menu
        ]);
    }

    public function destroy($id)
    {
        Menu::findOrFail($id)->delete();

        return response()->json([
            'success' => true,
            'message' => 'Menu berhasil dihapus'
        ]);
    }
}
