<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\SellerApplication;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class SellerApplicationController extends Controller
{
    public function index()
    {
        $applications = SellerApplication::with('user')
            ->latest()
            ->paginate(15);

        return view('admin.sellers.index', compact('applications'));
    }

    public function update(Request $request, SellerApplication $application)
    {
        $data = $request->validate([
            'status' => [
                'required',
                Rule::in(['approved', 'rejected', 'suspended']),
            ],
            'admin_note' => 'nullable|string|max:2000',
        ]);

        if (
            $data['status'] === 'rejected'
            && empty(trim($data['admin_note'] ?? ''))
        ) {
            return back()->withErrors([
                'admin_note' => 'Alasan penolakan wajib diisi.',
            ]);
        }

        DB::transaction(function () use ($application, $data, $request) {
            $application = SellerApplication::query()
                ->lockForUpdate()
                ->findOrFail($application->id);

            // Disetujui hanya dari pengajuan pending,
            // atau dari penjual yang sedang ditangguhkan (batal tangguhkan).
            if (
                $data['status'] === 'approved'
                && !in_array($application->status, ['pending', 'suspended'], true)
            ) {
                abort(422, 'Hanya pengajuan pending atau penjual yang ditangguhkan yang dapat disetujui.');
            }

            $application->update([
                'status' => $data['status'],
                'admin_note' => $data['admin_note'] ?? null,
                'reviewed_by' => $request->user()->id,
                'reviewed_at' => now(),
            ]);
        });

        return back()->with(
            'success',
            'Status penjual berhasil diperbarui.'
        );
    }

    // Menampilkan foto KTP dari penyimpanan privat khusus admin.
    public function ktp(SellerApplication $application)
    {
        $photoPath = $application->ktp_photo;

        abort_unless(
            $photoPath && Storage::disk('local')->exists($photoPath),
            404
        );

        return Storage::disk('local')->response(
            $photoPath,
            null,
            [
                'X-Content-Type-Options' => 'nosniff',
            ],
            'inline'
        );
    }
}
