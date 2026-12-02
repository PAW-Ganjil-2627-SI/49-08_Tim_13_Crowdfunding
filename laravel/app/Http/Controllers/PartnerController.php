<?php

namespace App\Http\Controllers;

use App\Models\Partner;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class PartnerController extends Controller
{
    public function index(Request $request)
    {
        $partners = Partner::when($request->q, function ($query, $q) {
                $query->where('nama_lembaga', 'like', "%$q%");
            })
            ->latest()
            ->get();

        return view('partners.index', compact('partners'));
    }

    public function publik(Request $request)
    {
        $partners = Partner::when($request->q, function ($query, $q) {
                $query->where('nama_lembaga', 'like', "%$q%");
            })
            ->latest()
            ->get();

        return view('partners.public', compact('partners'));
    }

    public function create()
    {
        return view('partners.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'nama_lembaga' => 'required|string|max:255',
            'alamat'       => 'required|string',
            'deskripsi'    => 'required|string',
            'nama_pic'     => 'required|string|max:255',
            'telepon_pic'  => 'required|string|max:30',
            'logo'         => 'nullable|image|max:2048',
        ]);

        if ($request->hasFile('logo')) {
            $data['logo'] = $request->file('logo')->store('partners', 'public');
        }

        Partner::create($data);

        return redirect()->route('partners.index')->with('success', 'Data berhasil ditambahkan');
    }

    public function show(Partner $partner)
    {
        return view('partners.show', compact('partner'));
    }

    public function edit(Partner $partner)
    {
        return view('partners.edit', compact('partner'));
    }

    public function update(Request $request, Partner $partner)
    {
        $data = $request->validate([
            'nama_lembaga' => 'required|string|max:255',
            'alamat'       => 'required|string',
            'deskripsi'    => 'required|string',
            'nama_pic'     => 'required|string|max:255',
            'telepon_pic'  => 'required|string|max:30',
            'logo'         => 'nullable|image|max:2048',
        ]);

        if ($request->hasFile('logo')) {
            if ($partner->logo) {
                Storage::disk('public')->delete($partner->logo);
            }
            $data['logo'] = $request->file('logo')->store('partners', 'public');
        }

        $partner->update($data);

        return redirect()->route('partners.index')->with('success', 'Data berhasil diperbarui');
    }

    public function destroy(Partner $partner)
    {
        if ($partner->logo) {
            Storage::disk('public')->delete($partner->logo);
        }
        $partner->delete();

        return redirect()->route('partners.index')->with('success', 'Data berhasil dihapus');
    }
}