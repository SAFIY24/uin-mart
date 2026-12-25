                <form
                    method="POST"
                    action="{{ route('register.submit') }}"
                    class="um-login-form"
                >
                    @csrf

                    <!-- 1. NAMA PENGGUNA -->
                    <div class="um-login-field">

                        <label for="reg-username">
                            Nama Pengguna
                        </label>

                        <input
                            id="reg-username"
                            type="text"
                            name="username"
                            value="{{ old('username') }}"
                            placeholder="Masukkan nama pengguna"
                            autocomplete="username"
                            maxlength="100"
                            @error('username') aria-invalid="true" @enderror
                            required
                            autofocus
                        >

                        @error('username')
                            <small class="um-register-field-error">
                                {{ $message }}
                            </small>
                        @enderror
                    </div>

                    <!-- 2. NIM -->
                    <div class="um-login-field">

                        <label for="reg-nim">
                            NIM (Nomor Induk Mahasiswa)
                        </label>

                        <input
                            id="reg-nim"
                            type="text"
                            name="nim"
                            value="{{ old('nim') }}"
                            placeholder="Masukkan NIM mahasiswa"
                            inputmode="numeric"
                            pattern="[0-9]{6,20}"
                            minlength="6"
                            maxlength="20"
                            autocomplete="off"
                            @error('nim') aria-invalid="true" @enderror
                            required
                        >

                        @error('nim')
                            <small class="um-register-field-error">
                                {{ $message }}
                            </small>
                        @enderror
                    </div>

                    <!-- 3. EMAIL -->
                    <div class="um-login-field">

                        <label for="reg-email">
                            Email
                        </label>

                        <input
                            id="reg-email"
                            type="email"
                            name="email"
                            value="{{ old('email') }}"
                            placeholder="Masukkan alamat email"
                            autocomplete="email"
                            maxlength="150"
                            @error('email') aria-invalid="true" @enderror
                            required
                        >

                        @error('email')
                            <small class="um-register-field-error">
                                {{ $message }}
                            </small>
                        @enderror
                    </div>

                    <!-- 4. PASSWORD -->
                    <div class="um-login-field">

                        <label for="reg-password">
                            Kata Sandi
                        </label>

                        <div class="um-login-password-wrap">

                            <input
                                id="reg-password"
                                type="password"
                                name="password"
                                placeholder="Minimal 8 karakter"
                                autocomplete="new-password"
                                minlength="8"
                                @error('password') aria-invalid="true" @enderror
                                required
                            >

                            <button
                                type="button"
                                class="um-login-eye"
                                data-toggle-password="reg-password"
                                aria-label="Tampilkan kata sandi"
                                aria-controls="reg-password"
                                aria-pressed="false"
                            >
                                <svg
                                    viewBox="0 0 24 24"
                                    fill="none"
                                    stroke="currentColor"
                                    stroke-width="1.8"
                                    aria-hidden="true"
                                >
                                    <path d="M2 12s3.5-6 10-6 10 6 10 6-3.5 6-10 6S2 12 2 12Z"/>
                                    <circle cx="12" cy="12" r="3"/>
                                </svg>
                            </button>

                        </div>

                        @error('password')
                            <small class="um-register-field-error">
                                {{ $message }}
                            </small>
                        @enderror
                    </div>

                    <!-- 5. KONFIRMASI PASSWORD -->
                    <div class="um-login-field">

                        <label for="reg-confirm">
                            Konfirmasi Kata Sandi
                        </label>

                        <div class="um-login-password-wrap">

                            <input
                                id="reg-confirm"
                                type="password"
                                name="password_confirmation"
                                placeholder="Ulangi kata sandi"
                                autocomplete="new-password"
                                minlength="8"
                                required
                            >

                            <button
                                type="button"
                                class="um-login-eye"
                                data-toggle-password="reg-confirm"
                                aria-label="Tampilkan konfirmasi kata sandi"
                                aria-controls="reg-confirm"
                                aria-pressed="false"
                            >
                                <svg
                                    viewBox="0 0 24 24"
                                    fill="none"
                                    stroke="currentColor"
                                    stroke-width="1.8"
                                    aria-hidden="true"
                                >
                                    <path d="M2 12s3.5-6 10-6 10 6 10 6-3.5 6-10 6S2 12 2 12Z"/>
                                    <circle cx="12" cy="12" r="3"/>
                                </svg>
                            </button>

                        </div>
                    </div>

                    <!-- NÚT ĐĂNG KÝ -->
                    <button
                        type="submit"
                        class="um-login-submit"
                    >
                        Daftar Sekarang
                        <span aria-hidden="true">→</span>
                    </button>

                </form>
