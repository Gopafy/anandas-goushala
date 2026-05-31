<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Pooja;
use App\Models\PoojaRegistration;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class AdminPoojaController extends Controller
{
    public function index(Request $request)
    {
        $query = Pooja::query();
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('name', 'like', "%$search%")
                  ->orWhere('description', 'like', "%$search%");
            });
        }
        $poojas = $query->latest()->paginate(15);
        return view('admin.poojas.index', compact('poojas'));
    }

    public function create()
    {
        return view('admin.poojas.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name'        => 'required|string|max:255',
            'description' => 'required|string|max:300',
            'price'       => 'required|numeric|min:0',
            'image'       => 'nullable|image|max:5120',
            'status'      => 'required|in:active,inactive',
        ]);

        $data = $request->except('image');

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
        $request->validate([
            'name'        => 'required|string|max:255',
            'description' => 'required|string|max:300',
            'price'       => 'required|numeric|min:0',
            'image'       => 'nullable|image|max:5120',
            'status'      => 'required|in:active,inactive',
        ]);

        $data = $request->except('image');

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
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('name', 'like', "%$search%")
                  ->orWhere('email', 'like', "%$search%")
                  ->orWhere('phone', 'like', "%$search%")
                  ->orWhere('gotra', 'like', "%$search%");
            });
        }
        $registrations = $query->latest()->paginate(15);
        $poojas = Pooja::all();
        
        return view('admin.poojas.registrations', compact('registrations', 'poojas'));
    }
}
