                @if ($errors->any())
                    <div class="um-login-error" role="alert">
                        {{ $errors->first() }}
                    </div>
                @endif

                <form
                    method="POST"
                    action="{{ route('login.submit') }}"
                    class="um-login-form"
                >
                    @csrf

                    <!-- EMAIL HOẶC NIM -->
                    <div class="um-login-field">

                        <label for="login-identity">
                            Email atau NIM
                        </label>

                        <input
                            id="login-identity"
                            type="text"
                            name="login"
                            value="{{ old('login') }}"
                            placeholder="Masukkan email atau NIM"
                            autocomplete="username"
                            maxlength="255"
                            required
                            autofocus
                        >

                    </div>

                    <!-- PASSWORD -->
                    <div class="um-login-field">

                        <label for="login-password">
                            Kata Sandi
                        </label>

                        <div class="um-login-password-wrap">

                            <input
                                id="login-password"
                                type="password"
                                name="password"
                                placeholder="Masukkan kata sandi"
                                autocomplete="current-password"
                                required
                            >

                            <!-- HIỆN / ẨN MẬT KHẨU -->
                            <button
                                type="button"
                                class="um-login-eye"
                                id="umTogglePassword"
                                aria-label="Tampilkan kata sandi"
                                aria-pressed="false"
                                aria-controls="login-password"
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

                    <!-- GHI NHỚ ĐĂNG NHẬP -->
                    <label class="um-login-remember">

                        <input
                            type="checkbox"
                            name="remember"
                            value="1"
                            @checked(old('remember'))
                        >

                        <span>Ingat saya</span>

                    </label>

                    <!-- NÚT ĐĂNG NHẬP -->
                    <button
                        type="submit"
                        class="um-login-submit"
                    >
                        Masuk
                        <span aria-hidden="true">→</span>
                    </button>

                </form>
