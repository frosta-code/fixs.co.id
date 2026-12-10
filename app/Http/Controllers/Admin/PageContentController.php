<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\PageSection;

class PageContentController extends Controller
{
    public function index()
    {
        $hero = PageSection::firstOrCreate(
            ['page' => 'home', 'section_key' => 'hero'],
            [
                'title' => 'SOLUSI KONSTRUKSI & INFRASTRUKTUR TERBAIK',
                'subtitle' => 'Membangun Masa Depan dengan Presisi, Kualitas Tinggi, dan Dedikasi Penuh.',
                'content' => 'PT. Frosta Inti Kreasi hadir sebagai kontraktor terkemuka dalam pengerjaan saluran drainase, pembangunan jalan raya, panel beton pracetak, dan proyek konstruksi komersial di seluruh wilayah Indonesia.',
                'image' => '/assets/images/header-main-scaled.jpg',
                'extra_data' => [
                    'cta_text' => 'GET A QUOTE',
                    'cta_link' => '/contact-us',
                    'learn_more_text' => 'LEARN MORE',
                    'learn_more_link' => '/about'
                ]
            ]
        );

        $overview = PageSection::firstOrCreate(
            ['page' => 'home', 'section_key' => 'overview'],
            [
                'title' => 'PT. FROSTA INTI KREASI',
                'subtitle' => 'Kami Mengutamakan Kekuatan Struktur, Ketepatan Waktu, dan Kepuasan Klien',
                'content' => 'Dengan pengalaman bertahun-tahun di industri konstruksi, tim ahli kami menerapkan standar keselamatan tinggi dan teknologi rekayasa modern untuk mewujudkan proyek infrastruktur yang kokoh dan tahan lama.',
                'image' => '/assets/images/about.jpg',
                'extra_data' => [
                    'skills' => [
                        ['label' => 'Konstruksi Beton Precast', 'percentage' => 90],
                        ['label' => 'Pembangunan Saluran & Drainase', 'percentage' => 95],
                        ['label' => 'Pekerjaan Jalan & Paving Block', 'percentage' => 88]
                    ]
                ]
            ]
        );

        return view('admin.pages-editor', compact('hero', 'overview'));
    }

    public function updateHero(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'subtitle' => 'nullable|string|max:255',
            'content' => 'nullable|string',
            'cta_text' => 'nullable|string|max:50',
            'cta_link' => 'nullable|string|max:255',
            'hero_image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:5120',
        ]);

        $hero = PageSection::getSection('home', 'hero');
        $imagePath = $hero->image;

        if ($request->hasFile('hero_image')) {
            $file = $request->file('hero_image');
            $fileName = 'hero_' . time() . '.' . $file->getClientOriginalExtension();
            $file->move(public_path('assets/images'), $fileName);
            $imagePath = '/assets/images/' . $fileName;
        }

        $hero->update([
            'title' => $request->title,
            'subtitle' => $request->subtitle,
            'content' => $request->content,
            'image' => $imagePath,
            'extra_data' => [
                'cta_text' => $request->cta_text ?? 'GET A QUOTE',
                'cta_link' => $request->cta_link ?? '/contact-us',
                'learn_more_text' => $request->learn_more_text ?? 'LEARN MORE',
                'learn_more_link' => $request->learn_more_link ?? '/about',
            ]
        ]);

        return redirect()->route('admin.pages.index')->with('success', 'Konten Hero Banner berhasil diperbarui!');
    }

    public function updateOverview(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'subtitle' => 'nullable|string|max:255',
            'content' => 'nullable|string',
            'overview_image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:5120',
            'skill_label' => 'required|array',
            'skill_percentage' => 'required|array',
        ]);

        $overview = PageSection::getSection('home', 'overview');
        $imagePath = $overview->image;

        if ($request->hasFile('overview_image')) {
            $file = $request->file('overview_image');
            $fileName = 'overview_' . time() . '.' . $file->getClientOriginalExtension();
            $file->move(public_path('assets/images'), $fileName);
            $imagePath = '/assets/images/' . $fileName;
        }

        $skills = [];
        foreach ($request->skill_label as $index => $label) {
            if (!empty($label)) {
                $skills[] = [
                    'label' => $label,
                    'percentage' => (int) ($request->skill_percentage[$index] ?? 90)
                ];
            }
        }

        $overview->update([
            'title' => $request->title,
            'subtitle' => $request->subtitle,
            'content' => $request->content,
            'image' => $imagePath,
            'extra_data' => [
                'skills' => $skills
            ]
        ]);

        return redirect()->route('admin.pages.index')->with('success', 'Konten Overview & Keahlian berhasil diperbarui!');
    }
}

