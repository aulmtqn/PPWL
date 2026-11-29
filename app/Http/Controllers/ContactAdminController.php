<?php

namespace App\Http\Controllers;

use App\Models\Contact;
use Illuminate\Http\Request;

class ContactAdminController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->query('search');
        $status = $request->query('status');
        $filterError = null;

        if ($status !== null && $status !== '' && ! in_array($status, ['unread', 'read'], true)) {
            $filterError = 'Status filter pesan tidak dikenali. Pilih Semua, Belum dibaca, atau Sudah dibaca.';
        }

        $contacts = Contact::query()
            ->when($search, fn ($query, $s) =>
                $query->where(fn ($w) => $w->where('name', 'like', "%{$s}%")
                    ->orWhere('email', 'like', "%{$s}%")
                    ->orWhere('subject', 'like', "%{$s}%")))
            ->when($status === 'unread', fn ($query) => $query->where('is_read', false))
            ->when($status === 'read', fn ($query) => $query->where('is_read', true))
            ->latest()
            ->paginate(10)
            ->withQueryString();

        $unreadCount = Contact::where('is_read', false)->count();

        return view('posts.contacts.index', compact('contacts', 'search', 'status', 'filterError', 'unreadCount'));
    }

    public function show(Contact $contact)
    {
        if (! $contact->is_read) {
            $contact->update(['is_read' => true]);
        }

        return view('posts.contacts.show', compact('contact'));
    }
}
