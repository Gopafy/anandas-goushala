<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Pooja;
use App\Models\PoojaRegistration;
use App\Services\PoojaService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class AdminPoojaController extends Controller
{
    private function escapeLike(string $value): string
    {
        return addcslashes($value, '%_\\');
    }

    private function rules(): array
    {
        return [
            'name'        => 'required|string|max:255',
            'description' => 'nullable|string|max:300',
            'price'       => 'required|numeric|min:0|max:10000000',
            'image'       => 'nullable|image|max:5120',
            'status'      => 'required|in:active,inactive',
        ];
    }

    public function index(Request $request)
    {
        $query = Pooja::query();
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }
        if ($request->filled('search')) {
            $search = $this->escapeLike((string) $request->search);
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('description', 'like', "%{$search}%");
            });
        }
        $poojas = $query->latest()->paginate(15)->withQueryString();
        return view('admin.poojas.index', compact('poojas'));
    }

    public function create()
    {
        return view('admin.poojas.create');
    }

    public function store(Request $request)
    {
        $data = collect($request->validate($this->rules()))->except('image')->all();

        if ($request->hasFile('image')) {
            $data['image_path'] = $request->file('image')->store('poojas', 'public');
        }

        Pooja::create($data);

        return redirect()->route('admin.poojas.index')->with('success', 'Pooja created successfully.');
    }

    public function edit(Pooja $pooja)
    {
        return view('admin.poojas.edit', compact('pooja'));
    }

    public function update(Request $request, Pooja $pooja)
    {
        $data = collect($request->validate($this->rules()))->except('image')->all();

        if ($request->hasFile('image')) {
            if ($pooja->image_path) {
                Storage::disk('public')->delete($pooja->image_path);
            }
            $data['image_path'] = $request->file('image')->store('poojas', 'public');
        }

        $pooja->update($data);

        return redirect()->route('admin.poojas.index')->with('success', 'Pooja updated successfully.');
    }

    public function destroy(Pooja $pooja)
    {
        if ($pooja->registrations()->exists()) {
            return back()->with('error', 'This pooja has bookings. Mark it inactive instead of deleting it.');
        }

        if ($pooja->image_path) {
            Storage::disk('public')->delete($pooja->image_path);
        }
        $pooja->delete();

        return redirect()->route('admin.poojas.index')->with('success', 'Pooja deleted successfully.');
    }

    public function registrations(Request $request)
    {
        $query = PoojaRegistration::with('pooja');
        if ($request->filled('pooja_id')) {
            $query->where('pooja_id', $request->pooja_id);
        }
        if ($request->filled('payment_status')) {
            $query->where('payment_status', $request->payment_status);
        }
        if ($request->filled('search')) {
            $search = $this->escapeLike((string) $request->search);
            $query->where(function ($q) use ($search) {
                $q->where('participant_name', 'like', "%{$search}%")
                  ->orWhere('participant_email', 'like', "%{$search}%")
                  ->orWhere('participant_phone', 'like', "%{$search}%")
                  ->orWhere('gotra', 'like', "%{$search}%");
            });
        }
        $registrations = $query->latest()->paginate(15)->withQueryString();
        $poojas = Pooja::all();

        return view('admin.poojas.registrations', compact('registrations', 'poojas'));
    }

    public function approve(PoojaRegistration $registration)
    {
        if ($registration->payment_status === 'paid') {
            return back()->with('error', 'Booking is already paid.');
        }

        app(PoojaService::class)->markAsPaid($registration, [
            'order_id'   => $registration->gateway_order_id ?? 'MANUAL',
            'payment_id' => $registration->gateway_payment_id ?? 'MANUAL_' . now()->timestamp,
            'signature'  => $registration->gateway_signature ?? 'MANUAL_APPROVED',
        ]);

        return back()->with('success', 'Booking approved. Confirmation email sent.');
    }

    public function reject(Request $request, PoojaRegistration $registration)
    {
        $request->validate(['reason' => 'nullable|string|max:500']);

        if ($registration->payment_status === 'paid') {
            return back()->with('error', 'A paid booking cannot be rejected.');
        }

        $registration->update([
            'payment_status'   => 'failed',
            'rejection_reason' => $request->reason ?? '',
        ]);

        return back()->with('success', 'Booking payment rejected.');
    }

    public function screenshot(PoojaRegistration $registration)
    {
        return AdminFile::stream($registration->payment_screenshot);
    }
}
