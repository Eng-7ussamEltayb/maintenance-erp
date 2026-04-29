<?php

namespace App\Http\Controllers;

use App\Models\ContactMessage;
use App\Models\Owner;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Schema;

class ContactController extends Controller
{
    public function index()
    {
        $owner = Owner::first() ?? new Owner();
        $messages = Schema::hasTable('contact_messages')
            ? ContactMessage::with('user')->latest()->take(20)->get()
            : collect();

        return view('manager.contact', compact('owner', 'messages'));
    }

    public function send(Request $request)
    {
        if (!Schema::hasTable('contact_messages')) {
            return back()->withInput()->with('error', 'جدول رسائل التواصل غير موجود بعد. يرجى تشغيل التحديث المطلوب أولاً.');
        }

        $validated = $request->validate([
            'name' => 'required|string|max:120',
            'email' => 'required|email|max:255',
            'phone' => 'nullable|string|max:40',
            'subject' => 'required|string|max:180',
            'message' => 'required|string|max:5000',
        ], [
            'name.required' => 'يرجى إدخال الاسم.',
            'email.required' => 'يرجى إدخال البريد الإلكتروني.',
            'email.email' => 'صيغة البريد الإلكتروني غير صحيحة.',
            'subject.required' => 'يرجى إدخال عنوان الرسالة.',
            'message.required' => 'يرجى كتابة محتوى الرسالة.',
        ]);

        ContactMessage::create([
            'user_id' => auth()->id(),
            'name' => $validated['name'],
            'email' => $validated['email'],
            'phone' => $validated['phone'] ?? null,
            'subject' => $validated['subject'],
            'message' => $validated['message'],
            'status' => 'new',
        ]);

        return back()->with('success', 'تم الارسال');
    }
}

