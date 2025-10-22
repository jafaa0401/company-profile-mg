<?php

namespace App\Http\Controllers;

use App\Models\Contact;
use Illuminate\Http\Request;

class AdminController extends Controller
{
    public function __construct()
    {
        $this->middleware('admin');
    }

    public function dashboard()
    {
        $contacts = Contact::latest()->get();
        $stats = [
            'total_contacts' => Contact::count(),
            'today_contacts' => Contact::whereDate('created_at', today())->count(),
            'month_contacts' => Contact::whereMonth('created_at', now()->month)->count(),
        ];

        return view('admin.dashboard', compact('contacts', 'stats'));
    }

    public function contacts()
    {
        $contacts = Contact::latest()->paginate(10);
        return view('admin.contacts', compact('contacts'));
    }

    public function deleteContact($id)
    {
        $contact = Contact::findOrFail($id);
        $contact->delete();

        return redirect()->route('admin.contacts')->with('success', 'Data kontak berhasil dihapus.');
    }
}