<?php

namespace App\Http\Controllers;

use App\Models\CompanyProfile;
use Illuminate\Http\Request;

class AdminCompanyProfileController extends Controller
{
    public function index()
    {
        $profiles = CompanyProfile::latest()->get();
        return view('admin.company_profile.index', compact('profiles'));
    }

    public function create()
    {
        return view('admin.company_profile.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'company_name' => 'required|string|max:255',
            'tagline' => 'nullable|string|max:255',
            'description' => 'required|string',
            'vision' => 'nullable|string',
            'mission' => 'nullable|string',
            'email' => 'nullable|email|max:255',
            'phone' => 'nullable|string|max:50',
            'address' => 'nullable|string|max:255',
            'logo' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:2048',
        ]);

        if ($request->hasFile('logo')) {
            $logoName = time() . '_' . $request->file('logo')->getClientOriginalName();
            $request->file('logo')->move(public_path('images'), $logoName);
            $validated['logo'] = $logoName;
        }

        CompanyProfile::create($validated);

        return redirect()->route('company-profile.index')->with('success', 'Profil perusahaan berhasil ditambahkan.');
    }

    public function edit($id)
    {
        $profile = CompanyProfile::findOrFail($id);
        return view('admin.company_profile.edit', compact('profile'));
    }

    public function update(Request $request, $id)
    {
        $validated = $request->validate([
            'company_name' => 'required|string|max:255',
            'tagline' => 'nullable|string|max:255',
            'description' => 'required|string',
            'vision' => 'nullable|string',
            'mission' => 'nullable|string',
            'email' => 'nullable|email|max:255',
            'phone' => 'nullable|string|max:50',
            'address' => 'nullable|string|max:255',
            'logo' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:2048',
        ]);

        $profile = CompanyProfile::findOrFail($id);

        if ($request->hasFile('logo')) {
            $logoName = time() . '_' . $request->file('logo')->getClientOriginalName();
            $request->file('logo')->move(public_path('images'), $logoName);
            $validated['logo'] = $logoName;
        } else {
            $validated['logo'] = $profile->logo;
        }

        $profile->update($validated);

        return redirect()->route('company-profile.index')->with('success', 'Profil perusahaan berhasil diperbarui.');
    }

    public function destroy($id)
    {
        $profile = CompanyProfile::findOrFail($id);
        $profile->delete();

        return redirect()->route('company-profile.index')->with('success', 'Profil perusahaan berhasil dihapus.');
    }
}
