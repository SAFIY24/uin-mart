 
@extends('layouts.app')

@section('content')
<style>
    .guest-profile {
        max-width: 900px;
        margin: 45px auto;
        padding: 20px;
    }

    .guest-profile-card {
        background: #fff;
        border-radius: 16px;
        padding: 45px 25px;
        text-align: center;
        box-shadow: 0 4px 20px rgba(0, 0, 0, 0.06);
        border: 1px solid #eee;
    }

    .guest-profile-icon {
        width: 85px;
        height: 85px;
        margin: 0 auto 20px;
        border-radius: 50%;
        background: #f8eeee;
        color: #7b252d;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 38px;
    }

    .guest-profile-card h2 {
        color: #292929;
        font-size: 25px;
        margin-bottom: 12px;
    }

    .guest-profile-card p {
        color: #777;
        max-width: 520px;
        margin: 0 auto 25px;
        line-height: 1.7;
    }

    .guest-profile-actions {
        display: flex;
        justify-content: center;
        gap: 12px;
        flex-wrap: wrap;
    }

    .guest-profile-actions a {
        display: inline-block;
        padding: 12px 28px;
        border-radius: 8px;
        text-decoration: none;
        font-weight: 600;
        transition: 0.2s;
    }

    .guest-login {
        background: #7b252d;
        color: white;
    }

    .guest-register {
        background: #f5f1f1;
        color: #7b252d;
        border: 1px solid #7b252d;
    }

    .guest-login:hover {
        background: #5f1b22;
        color: white;
    }

    .guest-register:hover {
        background: #eee5e5;
        color: #7b252d;
    }

    @media (max-width: 576px) {
        .guest-profile {
            margin: 20px auto;
        }

        .guest-profile-card {
            padding: 35px 18px;
        }

        .guest-profile-actions a {
            width: 100%;
        }
    }
</style>

<div class="guest-profile">
    <div class="guest-profile-card">

        <div class="guest-profile-icon">
            <i class="fas fa-user"></i>
        </div>

        <h2>Profil Pengguna</h2>

        <p>
            Silakan masuk ke akun UIN Mart untuk melihat dan mengelola
            informasi profil Anda. Jika belum memiliki akun, silakan
            lakukan pendaftaran terlebih dahulu.
        </p>

        <div class="guest-profile-actions">
            <a href="{{ route('login') }}" class="guest-login">
                Masuk
            </a>

            <a href="{{ route('register') }}" class="guest-register">
                Daftar
            </a>
        </div>

    </div>
</div>
@endsection