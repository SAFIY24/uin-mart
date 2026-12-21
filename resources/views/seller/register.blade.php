
@extends('layouts.app')

@section('content')
<div style="max-width:700px;margin:40px auto;padding:30px;background:white;border:1px solid #eee;border-radius:14px;">

    <h1 style="color:#800e19;">
        Daftar Menjadi Penjual
    </h1>

    <p>
        Mulai berjualan di UIN Mart.
        Pengajuan Anda akan diperiksa oleh Admin.
    </p>

    @if(session('success'))
        <p style="color:green;">{{ session('success') }}</p>
    @endif

    @if($errors->any())
        <ul style="color:red;">
            @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    @endif

    @if($application && $application->status === 'pending')

        <h3>Menunggu Persetujuan Admin</h3>
        <p>Nama Toko: {{ $application->shop_name }}</p>

    @elseif($application && $application->status === 'approved')

        <h3 style="color:green;">Akun Penjual Disetujui!</h3>
        <p>Nama Toko: {{ $application->shop_name }}</p>

    @elseif($application && $application->status === 'suspended')

        <h3 style="color:red;">Akun Penjual Ditangguhkan</h3>
        <p>{{ $application->admin_note }}</p>

    @else

        @if($application && $application->status === 'rejected')
            <p style="color:red;">
                Pengajuan ditolak:
                {{ $application->admin_note }}
            </p>
            <p>
                Silakan perbaiki data berikut dan kirim kembali pengajuan Anda.
            </p>
        @endif

        <form
            action="{{ route('seller.register.store') }}"
            method="POST"
            enctype="multipart/form-data"
        >
            @csrf

            <h3>Data Identitas Pemilik</h3>

            <p>
                <label>Nama Lengkap Sesuai KTP</label>
                <input
                    type="text"
                    name="full_name"
                    value="{{ old('full_name', $application?->full_name) }}"
                    maxlength="150"
                    required
                    style="display:block;width:100%;padding:12px;box-sizing:border-box;"
                >
            </p>

            <p>
                <label>Nomor Induk Kependudukan (NIK)</label>
                <input
                    type="text"
                    name="nik"
                    value="{{ old('nik', $application?->nik) }}"
                    inputmode="numeric"
                    pattern="[0-9]{16}"
                    minlength="16"
                    maxlength="16"
                    required
                    style="display:block;width:100%;padding:12px;box-sizing:border-box;"
                >
                <small>NIK harus terdiri dari 16 angka.</small>
            </p>

            <p>
                <label>Alamat Lengkap Sesuai KTP</label>
                <textarea
                    name="address"
                    maxlength="2000"
                    required
                    style="display:block;width:100%;padding:12px;box-sizing:border-box;"
                >{{ old('address', $application?->address) }}</textarea>
            </p>

            <p>
                <label>Foto KTP</label>
                <input
                    type="file"
                    name="ktp_photo"
                    accept=".jpg,.jpeg,.png,image/jpeg,image/png"
                    required
                    style="display:block;width:100%;padding:12px;box-sizing:border-box;"
                >
                <small>Format JPG, JPEG, atau PNG. Maksimal 2 MB.</small>
            </p>

            <h3>Data Toko</h3>

            <p>
                <label>Nama Toko</label>
                <input
                    type="text"
                    name="shop_name"
                    value="{{ old('shop_name', $application?->shop_name) }}"
                    maxlength="150"
                    required
                    style="display:block;width:100%;padding:12px;box-sizing:border-box;"
                >
            </p>

            <p>
                <label>Nomor Telepon</label>
                <input
                    type="tel"
                    name="phone"
                    value="{{ old('phone', $application?->phone) }}"
                    maxlength="30"
                    required
                    style="display:block;width:100%;padding:12px;box-sizing:border-box;"
                >
            </p>

            <p>
                <label>Deskripsi Toko (Opsional)</label>
                <textarea
                    name="description"
                    maxlength="2000"
                    style="display:block;width:100%;padding:12px;box-sizing:border-box;"
                >{{ old('description', $application?->description) }}</textarea>
            </p>

            <button
                type="submit"
                style="background:#800e19;color:white;padding:13px 20px;border:0;border-radius:8px;"
            >
                Ajukan Pendaftaran
            </button>
        </form>

    @endif

    <p>
        <a href="{{ route('home') }}" class="uin-back-home">
            Kembali ke Beranda
        </a>
    </p>

</div>
@endsection
