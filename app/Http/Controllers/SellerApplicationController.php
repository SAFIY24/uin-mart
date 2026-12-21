<?php

namespace App\Http\Controllers;

use App\Models\SellerApplication;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class SellerApplicationController extends Controller
{
    // Halaman pendaftaran penjual
    public function create(Request $request)
    {
        $application = SellerApplication::where(
            'user_id',
            $request->user()->id
        )->first();

        return view('seller.register', compact('application'));
    }

    // Simpan pengajuan penjual
    public function store(Request $request)
    {
        $user = $request->user();

        $application = SellerApplication::where(
            'user_id',
            $user->id
        )->first();

        // Cegah pengajuan ulang jika masih diproses,
        // sudah disetujui, atau sedang ditangguhkan.
        if ($application && in_array(
            $application->status,
            ['pending', 'approved', 'suspended'],
            true
        )) {
            return redirect()
                ->route('seller.register')
                ->withErrors([
                    'seller' => 'Pengajuan Anda sudah terdaftar.'
                ]);
        }

        // Validasi data identitas dan toko.
        $data = $request->validate([
            'full_name' => 'required|string|max:150',
            'nik' => ['required', 'regex:/^[0-9]{16}$/'],
            'address' => 'required|string|max:2000',
            'ktp_photo' => 'required|image|mimes:jpg,jpeg,png|max:2048',
            'shop_name' => 'required|string|max:150',
            'phone' => 'required|string|max:30',
            'description' => 'nullable|string|max:2000',
        ], [
            'full_name.required' => 'Nama lengkap wajib diisi.',
            'nik.required' => 'NIK wajib diisi.',
            'nik.regex' => 'NIK harus terdiri dari 16 angka.',
            'address.required' => 'Alamat lengkap wajib diisi.',
            'ktp_photo.required' => 'Foto KTP wajib diunggah.',
            'ktp_photo.image' => 'File yang diunggah harus berupa gambar.',
            'ktp_photo.mimes' => 'Foto KTP harus berformat JPG, JPEG, atau PNG.',
            'ktp_photo.max' => 'Ukuran foto KTP maksimal 2 MB.',
        ]);

        $photo = $data['ktp_photo'];
        unset($data['ktp_photo']);

        // Simpan foto KTP ke disk privat.
        $photoPath = $photo->store('seller-ktp', 'local');

        if (!$photoPath) {
            return back()
                ->withInput()
                ->withErrors([
                    'ktp_photo' => 'Foto KTP gagal disimpan. Silakan coba kembali.'
                ]);
        }

        $data['ktp_photo'] = $photoPath;

        if ($application && $application->status === 'rejected') {
            $oldPhoto = $application->ktp_photo;

            // Pengajuan ditolak boleh diperbaiki dan diajukan ulang.
            $application->update([
                ...$data,
                'status' => 'pending',
                'reviewed_by' => null,
                'reviewed_at' => null,
                'admin_note' => null,
            ]);

            // Hapus foto lama setelah data berhasil diperbarui.
            if ($oldPhoto && $oldPhoto !== $photoPath) {
                Storage::disk('local')->delete($oldPhoto);
            }
        } else {
            SellerApplication::create([
                'user_id' => $user->id,
                ...$data,
                'status' => 'pending',
            ]);
        }

        return redirect()
            ->route('seller.register')
            ->with('success', 'Pengajuan penjual berhasil dikirim.');
    }
}
