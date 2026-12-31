<?php

namespace App\Http\Controllers\manage;

use App\Http\Controllers\Controller;
use App\Models\ContactUs;
use Illuminate\Http\Request;

class ContactUsController extends Controller
{
    public function index(Request $request)
    {
        $query = ContactUs::query();

        if ($request->filled('q')) {
            $query->where('name', 'like', '%' . $request->q . '%');
        }

        $messages = $query->latest('id')->paginate(15)->appends($request->query());

        return view('manage.contactus.index', compact('messages'));
    }

    public function show(ContactUs $contact)
    {
        if (! $contact->isread) {
            $contact->update(['isread' => 1]);
        }

        return view('manage.contactus.show', compact('contact'));
    }

    public function destroy(ContactUs $contact)
    {
        $contact->delete();

        return redirect()->route('contactus.index')->with('success', 'پیام حذف شد.');
    }
}
