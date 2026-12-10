<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\ContactInquiry;
use Illuminate\Support\Facades\Validator;

class ContactController extends Controller
{
    public function index()
    {
        return view('pages.contact');
    }

    public function send(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'phone' => 'nullable|string|max:50',
            'subject' => 'nullable|string|max:255',
            'message' => 'required|string|max:5000',
        ]);

        if ($validator->fails()) {
            if ($request->ajax() || $request->wantsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => $validator->errors()->first()
                ], 422);
            }
            return back()->withErrors($validator)->withInput();
        }

        $inquiry = ContactInquiry::create([
            'name' => $request->name,
            'email' => $request->email,
            'phone' => $request->phone,
            'subject' => $request->subject ?? 'Konsultasi Proyek Baru',
            'message' => $request->message,
            'is_read' => false,
        ]);

        if ($request->ajax() || $request->wantsJson()) {
            return response()->json([
                'success' => true,
                'message' => 'Terima kasih, ' . e($request->name) . '! Pesan Anda telah kami terima dan tim support@fixs.co.id akan segera menghubungi Anda.'
            ]);
        }

        return back()->with('success', 'Pesan Anda telah berhasil dikirim! Tim kami akan segera menghubungi Anda.');
    }

    public function newsletter(Request $request)
    {
        $request->validate([
            'email' => 'required|email|max:255',
        ]);

        ContactInquiry::create([
            'name' => 'Newsletter Subscriber',
            'email' => $request->email,
            'subject' => 'Newsletter Subscription',
            'message' => 'User subscribed to newsletter updates.',
            'is_read' => false,
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Terima kasih telah berlangganan newsletter PT. Frosta Inti Kreasi!'
        ]);
    }
}

