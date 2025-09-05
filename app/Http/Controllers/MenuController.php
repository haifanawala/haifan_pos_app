<?php

namespace App\Http\Controllers;

use App\Models\Menu;
use Illuminate\Http\Request;

class MenuController extends Controller {
    public function index() {
        $menus = Menu::all();
        return view('menus.index', compact('menus'));
    }

    public function create() {
        return view('menus.create');
    }

    public function store(Request $request) {
        $request->validate([
            'name' => 'required|string|max:255',
            'category' => 'required|in:makanan,minuman',
            'price' => 'required|numeric|min:0',
            'description' => 'nullable|string|max:1000',
        ]);
        Menu::create($request->all());
        return redirect()->route('menus.index')->with('success','Menu berhasil ditambahkan');
    }

    public function show(Menu $menu) {
        return view('menus.show', compact('menu'));
    }

    public function edit(Menu $menu) {
        return view('menus.edit', compact('menu'));
    }

    public function update(Request $request, Menu $menu) {
        $request->validate([
            'name' => 'required|string|max:255',
            'category' => 'required|in:makanan,minuman',
            'price' => 'required|numeric|min:0',
            'description' => 'nullable|string|max:1000',
        ]);
        $menu->update($request->all());
        return redirect()->route('menus.index')->with('success','Menu berhasil diupdate');
    }

    public function destroy(Menu $menu) {
        $menu->delete();
        return redirect()->route('menus.index')->with('success','Menu berhasil dihapus');
    }
}