<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Service;
use Illuminate\Support\Str;

class ServiceManagerController extends Controller
{
    public function index()
    {
        $services = Service::orderBy('order', 'asc')->get();
        return view('admin.services.index', compact('services'));
    }

    public function create()
    {
        return view('admin.services.form', ['service' => new Service()]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'short_description' => 'required|string',
            'percentage' => 'required|integer|min:0|max:100',
            'icon' => 'nullable|string|max:100',
            'image_file' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:5120',
        ]);

        $imagePath = '/assets/images/Untitled-2-2.jpg';
        if ($request->hasFile('image_file')) {
            $file = $request->file('image_file');
            $fileName = 'service_' . time() . '.' . $file->getClientOriginalExtension();
            $file->move(public_path('assets/images'), $fileName);
            $imagePath = '/assets/images/' . $fileName;
        }

        Service::create([
            'title' => $request->title,
            'slug' => Str::slug($request->title),
            'short_description' => $request->short_description,
            'description' => $request->description ?? $request->short_description,
            'icon' => $request->icon ?? 'fas fa-hard-hat',
            'image' => $imagePath,
            'percentage' => $request->percentage,
            'order' => $request->order ?? 0,
            'is_featured' => true,
        ]);

        return redirect()->route('admin.services.index')->with('success', 'Layanan konstruksi baru berhasil ditambahkan!');
    }

    public function edit($id)
    {
        $service = Service::findOrFail($id);
        return view('admin.services.form', compact('service'));
    }

    public function update(Request $request, $id)
    {
        $service = Service::findOrFail($id);

        $request->validate([
            'title' => 'required|string|max:255',
            'short_description' => 'required|string',
            'percentage' => 'required|integer|min:0|max:100',
            'icon' => 'nullable|string|max:100',
            'image_file' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:5120',
        ]);

        $imagePath = $service->image;
        if ($request->hasFile('image_file')) {
            $file = $request->file('image_file');
            $fileName = 'service_' . time() . '.' . $file->getClientOriginalExtension();
            $file->move(public_path('assets/images'), $fileName);
            $imagePath = '/assets/images/' . $fileName;
        }

        $service->update([
            'title' => $request->title,
            'slug' => Str::slug($request->title),
            'short_description' => $request->short_description,
            'description' => $request->description ?? $request->short_description,
            'icon' => $request->icon ?? 'fas fa-hard-hat',
            'image' => $imagePath,
            'percentage' => $request->percentage,
            'order' => $request->order ?? 0,
        ]);

        return redirect()->route('admin.services.index')->with('success', 'Layanan berhasil diperbarui!');
    }

    public function destroy($id)
    {
        $service = Service::findOrFail($id);
        $service->delete();

        return redirect()->route('admin.services.index')->with('success', 'Layanan berhasil dihapus!');
    }
}

