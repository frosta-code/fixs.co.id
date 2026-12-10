<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\MenuItem;

class MenuManagerController extends Controller
{
    public function index()
    {
        $rootMenus = MenuItem::whereNull('parent_id')
            ->with(['children' => function($q) {
                $q->with('children')->orderBy('order', 'asc');
            }])
            ->orderBy('order', 'asc')
            ->get();

        $allMenuItems = MenuItem::orderBy('title', 'asc')->get();

        return view('admin.menu.index', compact('rootMenus', 'allMenuItems'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'url' => 'required|string|max:255',
            'parent_id' => 'nullable|exists:menu_items,id',
            'order' => 'nullable|integer',
            'target' => 'nullable|string',
        ]);

        MenuItem::create([
            'title' => $request->title,
            'url' => $request->url,
            'parent_id' => $request->parent_id ?: null,
            'order' => $request->order ?? 0,
            'target' => $request->target ?? '_self',
            'is_active' => $request->has('is_active'),
        ]);

        return redirect()->route('admin.menu.index')->with('success', 'Menu navigasi baru berhasil ditambahkan!');
    }

    public function update(Request $request, $id)
    {
        $menu = MenuItem::findOrFail($id);

        $request->validate([
            'title' => 'required|string|max:255',
            'url' => 'required|string|max:255',
            'parent_id' => 'nullable|exists:menu_items,id',
            'order' => 'nullable|integer',
            'target' => 'nullable|string',
        ]);

        // Prevent setting self as parent
        if ($request->parent_id && $request->parent_id == $menu->id) {
            return back()->withErrors(['parent_id' => 'Menu tidak dapat menjadi sub-menu dari dirinya sendiri.']);
        }

        $menu->update([
            'title' => $request->title,
            'url' => $request->url,
            'parent_id' => $request->parent_id ?: null,
            'order' => $request->order ?? 0,
            'target' => $request->target ?? '_self',
            'is_active' => $request->has('is_active'),
        ]);

        return redirect()->route('admin.menu.index')->with('success', 'Menu navigasi berhasil diperbarui!');
    }

    public function destroy($id)
    {
        $menu = MenuItem::findOrFail($id);
        $menu->delete();

        return redirect()->route('admin.menu.index')->with('success', 'Menu berhasil dihapus!');
    }
}

