<?php

// app/Http/Controllers/ContactController.php
namespace App\Http\Controllers;

use App\Models\Contact;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;

class ContactController extends Controller
{
    public function create()
    {
        return view('contact.create');
    }

    public function store(Request $request)
    {
        // Nếu đã đăng nhập: chỉ cần message (name/email auto-fill)
        $baseRules = ['message' => ['required','string','min:10','max:5000']];
        $guestRules = ['name' => ['required','string','max:100'],
                       'email'=> ['required','email','max:255'],
                       'phone'=> ['nullable','string','max:30'],
                       'subject'=>['nullable','string','max:150']];
        $rules = $request->user() ? $baseRules : ($baseRules + $guestRules);

        $data = $request->validate($rules);

        if ($user = $request->user()) {
            $data['user_id'] = $user->id;
            $data['name']   = $user->name ?? 'User #'.$user->id;
            $data['email']  = $user->email;
        }

        $data['ip'] = $request->ip();
        $data['user_agent'] = (string) $request->userAgent();

        $contact = Contact::create($data);

        // (Tuỳ chọn) gửi mail cho admin
        // Mail::to(config('mail.from.address'))->queue(new \App\Mail\ContactCreated($contact));

        return back()->with('success','Đã gửi yêu cầu. Admin sẽ phản hồi sớm nhất!');
    }

    // Admin
    public function index()
    {
        $contacts = Contact::latest()->paginate(20);
        return view('admin.contacts.index', compact('contacts'));
    }
    public function show(Contact $contact)
    {
        return view('admin.contacts.show', compact('contact'));
    }
}
