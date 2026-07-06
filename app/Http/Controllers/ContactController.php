<?php

namespace App\Http\Controllers;

use App\Models\Contact;
use Illuminate\Http\Request;

class ContactController extends Controller
{
    public function index()
    {
        $generalSettings = \App\Models\GeneralSetting::first();
        return view('Frontend.contact', compact('generalSettings'));
    }

    public function validateField(Request $request)
    {
        $field = $request->input('field');
        $value = $request->input('value');

        $valid = true;
        $message = '';

        switch ($field) {
            case 'name':
                if (strlen($value) < 2) {
                    $valid = false;
                    $message = 'Name must be at least 2 characters';
                }
                break;

            case 'email':
                if (!filter_var($value, FILTER_VALIDATE_EMAIL)) {
                    $valid = false;
                    $message = 'Please enter a valid email address';
                }
                break;

            case 'phone':
                $cleanPhone = preg_replace('/\D/', '', $value);
                if (strlen($cleanPhone) < 10) {
                    $valid = false;
                    $message = 'Please enter a valid phone number';
                }
                break;

            case 'subject':
                if (strlen($value) < 3) {
                    $valid = false;
                    $message = 'Subject must be at least 3 characters';
                }
                break;

            case 'message':
                if (strlen($value) < 10) {
                    $valid = false;
                    $message = 'Message must be at least 10 characters';
                }
                break;
        }

        return response()->json([
            'valid' => $valid,
            'message' => $message
        ]);
    }

    public function submit(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|min:2',
            'email' => 'required|email',
            'phone' => 'required|min:10',
            'subject' => 'required|min:3',
            'message' => 'required|min:10',
        ]);

        try {
            // Save to database or send email here
            Contact::create($validated);
            // Or Mail::to($admin)->send(new ContactMail($validated));

            return response()->json([
                'success' => true,
                'message' => 'Message sent successfully'
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to send message: ' . $e->getMessage()
            ], 500);
        }
    }
}
