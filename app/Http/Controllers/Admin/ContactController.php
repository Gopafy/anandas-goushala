<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ContactEnquiry;
use App\Services\ContactService;
use Illuminate\Http\Request;

class ContactController extends Controller
{
    public function __construct(private ContactService $contactService) {}

    public function index(Request $request)
    {
        $query = ContactEnquiry::query();
        if ($request->filled('status')) {
            $request->status === 'unresponded'
                ? $query->where('is_responded', false)
                : $query->where('is_responded', true);
        }
        $enquiries = $query->latest()->paginate(20);

        return view('admin.contact.index', compact('enquiries'));
    }

    public function show(ContactEnquiry $contactEnquiry)
    {
        return view('admin.contact.show', compact('contactEnquiry'));
    }

    public function markResponded(Request $request, ContactEnquiry $contactEnquiry)
    {
        $this->contactService->markAsResponded($contactEnquiry, $request->admin_notes ?? '');

        return back()->with('success', 'Marked as responded.');
    }

    public function destroy(ContactEnquiry $contactEnquiry)
    {
        $contactEnquiry->delete();

        return back()->with('success', 'Enquiry deleted.');
    }
}
