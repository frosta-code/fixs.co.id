<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\SiteSetting;

class SiteSettingController extends Controller
{
    public function index()
    {
        $settings = SiteSetting::all()->pluck('value', 'key')->toArray();
        return view('admin.settings.index', compact('settings'));
    }

    public function update(Request $request)
    {
        $fields = [
            'site_name',
            'site_tagline',
            'company_address',
            'company_phone',
            'company_phone_clean',
            'company_email',
            'social_facebook',
            'social_twitter',
            'social_instagram',
            'social_youtube',
            'footer_about',
            'copyright_text'
        ];

        foreach ($fields as $field) {
            if ($request->has($field)) {
                SiteSetting::set($field, $request->input($field));
            }
        }

        if ($request->hasFile('site_logo')) {
            $file = $request->file('site_logo');
            $fileName = 'logo_' . time() . '.' . $file->getClientOriginalExtension();
            $file->move(public_path('assets/images'), $fileName);
            SiteSetting::set('site_logo', '/assets/images/' . $fileName);
        }

        return redirect()->route('admin.settings.index')->with('success', 'Pengaturan website berhasil disimpan!');
    }
}

