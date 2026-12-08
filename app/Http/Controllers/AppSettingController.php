<?php

namespace App\Http\Controllers;

use App\Models\AppSetting;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class AppSettingController extends Controller
{
    /**
     * Display application settings page.
     */
    public function index(): Response
    {
        $setting = AppSetting::current();

        return Inertia::render('Setting/Index', [
            'setting' => $setting,
        ]);
    }

    /**
     * Update application settings and handle logo file upload.
     */
    public function update(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'nama_pt' => 'required|string|max:255',
            'singkatan_pt' => 'nullable|string|max:50',
            'nama_yayasan' => 'nullable|string|max:255',
            'alamat' => 'nullable|string',
            'telepon' => 'nullable|string|max:50',
            'email' => 'nullable|email|max:100',
            'website' => 'nullable|string|max:100',
            'kota' => 'nullable|string|max:100',
            'logo' => 'nullable|image|mimes:jpeg,png,jpg,svg,webp|max:2048',
        ], [
            'nama_pt.required' => 'Nama Perguruan Tinggi wajib diisi.',
            'logo.image' => 'Berkas logo harus berupa gambar yang valid.',
            'logo.max' => 'Ukuran berkas logo maksimal 2 MB.',
        ]);

        $setting = AppSetting::current();

        if ($request->hasFile('logo')) {
            $file = $request->file('logo');
            $ext = $file->getClientOriginalExtension();
            $filename = 'logo_pt_'.time().'.'.$ext;

            $destDir = public_path('uploads/settings');
            if (! file_exists($destDir)) {
                mkdir($destDir, 0755, true);
            }

            // Remove previous uploaded logo if exists
            if (! empty($setting->logo_path) && file_exists(public_path($setting->logo_path))) {
                @unlink(public_path($setting->logo_path));
            }

            $file->move($destDir, $filename);
            $validated['logo_path'] = 'uploads/settings/'.$filename;
        }

        unset($validated['logo']);

        $setting->update($validated);

        return redirect()->back()->with('success', 'Pengaturan aplikasi dan identitas kampus berhasil disimpan.');
    }

    /**
     * Reset logo to system default.
     */
    public function resetLogo(): RedirectResponse
    {
        $setting = AppSetting::current();

        if (! empty($setting->logo_path) && file_exists(public_path($setting->logo_path))) {
            @unlink(public_path($setting->logo_path));
        }

        $setting->update(['logo_path' => null]);

        return redirect()->back()->with('success', 'Logo kampus berhasil direset ke logo default.');
    }
}
