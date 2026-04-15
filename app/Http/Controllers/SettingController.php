<?php

namespace App\Http\Controllers;

use App\Models\Setting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class SettingController extends Controller
{
    public function index()
    {
        $setting = Setting::getSetting();
        return view('admin.settings.index', compact('setting'));
    }

    public function update(Request $request)
    {
        $request->validate([
            'nama_perusahaan'       => 'required|string|max:255',
            'alamat'                => 'nullable|string|max:500',
            'telepon'               => 'nullable|string|max:20',
            'nama_penandatangan'    => 'nullable|string|max:255',
            'jabatan_penandatangan' => 'nullable|string|max:255',
            'tanda_tangan'          => 'nullable|image|mimes:png|max:2048',
        ]);

        $setting = Setting::getSetting();

        // Upload tanda tangan jika ada
        if ($request->hasFile('tanda_tangan')) {
            // Hapus file lama jika ada
            if ($setting->tanda_tangan) {
                Storage::disk('public')->delete($setting->tanda_tangan);
            }
            $path = $request->file('tanda_tangan')
                            ->store('settings', 'public');
            $setting->tanda_tangan = $path;
        }

        $setting->nama_perusahaan       = $request->nama_perusahaan;
        $setting->alamat                = $request->alamat;
        $setting->telepon               = $request->telepon;
        $setting->nama_penandatangan    = $request->nama_penandatangan;
        $setting->jabatan_penandatangan = $request->jabatan_penandatangan;
        $setting->save();

        return redirect()->route('admin.settings.index')
                         ->with('success', 'Pengaturan berhasil disimpan.');
    }
}
