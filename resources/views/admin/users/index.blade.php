@extends('layouts.admin')

@section('title', 'Kelola Admin & Pegawai — ' . config('atelier.brand_name'))

@section('content')
    <div class="flex flex-col justify-between gap-4 sm:flex-row sm:items-center">
        <div>
            <h1 class="font-serif text-3xl font-semibold text-charcoal sm:text-4xl">Kelola Admin / Pegawai</h1>
            <p class="mt-1 text-sm text-taupe">Tambahkan akun pegawai baru, reset kata sandi, atau hapus akses pegawai. Akun Pemilik (Superadmin) tidak dapat dihapus.</p>
        </div>

        <a href="{{ route('admin.portfolios.index') }}"
           class="inline-flex items-center justify-center rounded-full border border-sand bg-white px-5 py-2.5 text-xs font-semibold uppercase tracking-[0.14em] text-charcoal transition hover:border-bronze hover:text-bronze">
            &larr; Kembali ke Portofolio
        </a>
    </div>

    <div class="mt-8 grid gap-8 lg:grid-cols-12 lg:items-start">
        {{-- Form Tambah Pegawai --}}
        <div class="lg:col-span-5">
            <div class="rounded-3xl border border-sand bg-white p-6 shadow-sm">
                <h2 class="font-serif text-2xl font-semibold text-charcoal">Tambah Pegawai Baru</h2>
                <p class="mt-1 text-xs text-taupe">Pegawai dapat login dan mengelola portofolio, kategori, serta testimoni.</p>

                @if ($errors->any())
                    <div class="mt-4 rounded-xl border border-red-200 bg-red-50 p-3 text-xs text-red-800">
                        <ul class="list-disc space-y-1 pl-4">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form action="{{ route('admin.users.store') }}" method="POST" class="mt-5 space-y-4">
                    @csrf

                    <div>
                        <label for="name" class="block text-xs font-semibold uppercase tracking-[0.14em] text-taupe">
                            Nama Lengkap
                        </label>
                        <input
                            id="name"
                            type="text"
                            name="name"
                            value="{{ old('name') }}"
                            required
                            placeholder="Contoh: Sinta Dewi"
                            class="mt-1.5 w-full rounded-xl border border-sand bg-ivory/60 px-4 py-2.5 text-sm focus:border-bronze focus:bg-white focus:outline-none"
                        >
                    </div>

                    <div>
                        <label for="username" class="block text-xs font-semibold uppercase tracking-[0.14em] text-taupe">
                            Username Login
                        </label>
                        <input
                            id="username"
                            type="text"
                            name="username"
                            value="{{ old('username') }}"
                            required
                            placeholder="Contoh: sintapegawai"
                            class="mt-1.5 w-full rounded-xl border border-sand bg-ivory/60 px-4 py-2.5 text-sm focus:border-bronze focus:bg-white focus:outline-none"
                        >
                    </div>

                    <div>
                        <label for="email" class="block text-xs font-semibold uppercase tracking-[0.14em] text-taupe">
                            Email (Opsional)
                        </label>
                        <input
                            id="email"
                            type="email"
                            name="email"
                            value="{{ old('email') }}"
                            placeholder="sinta@alya.test"
                            class="mt-1.5 w-full rounded-xl border border-sand bg-ivory/60 px-4 py-2.5 text-sm focus:border-bronze focus:bg-white focus:outline-none"
                        >
                    </div>

                    <div>
                        <label for="new-employee-password" class="block text-xs font-semibold uppercase tracking-[0.14em] text-taupe">
                            Kata Sandi Awal
                        </label>
                        <div class="relative mt-1.5">
                            <input
                                id="new-employee-password"
                                type="password"
                                name="password"
                                required
                                placeholder="Minimal 6 karakter"
                                class="w-full rounded-xl border border-sand bg-ivory/60 px-4 py-2.5 pr-11 text-sm focus:border-bronze focus:bg-white focus:outline-none"
                            >
                            <button type="button"
                                    onclick="window.togglePasswordVisibility('new-employee-password', this)"
                                    aria-label="Tampilkan atau sembunyikan kata sandi"
                                    class="absolute right-3 top-1/2 -translate-y-1/2 text-taupe transition hover:text-bronze">
                                <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M2.036 12.322a1.012 1.012 0 0 1 0-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178Z"/>
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z"/>
                                </svg>
                            </button>
                        </div>
                    </div>

                    <button type="submit"
                            class="w-full rounded-full bg-bronze px-6 py-3 text-xs font-semibold uppercase tracking-[0.14em] text-white shadow-sm transition hover:bg-bronze-dark">
                        Tambah Akun Pegawai
                    </button>
                </form>
            </div>
        </div>

        {{-- Daftar Akun --}}
        <div class="lg:col-span-7">
            <div class="overflow-hidden rounded-3xl border border-sand bg-white shadow-sm">
                <div class="divide-y divide-sand/70">
                    @foreach ($users as $user)
                        <div class="p-5 sm:p-6">
                            <div class="flex flex-col justify-between gap-4 sm:flex-row sm:items-center">
                                <div>
                                    <div class="flex flex-wrap items-center gap-2">
                                        <span class="font-serif text-xl font-semibold text-charcoal">{{ $user->name }}</span>
                                        <span class="rounded-full px-2.5 py-0.5 text-[10px] font-semibold uppercase tracking-[0.12em] {{ $user->isSuperadmin() ? 'bg-charcoal text-ivory' : 'bg-linen text-bronze' }}">
                                            {{ $user->isSuperadmin() ? 'Pemilik (Superadmin)' : 'Pegawai (Admin)' }}
                                        </span>
                                    </div>
                                    <p class="mt-1 text-xs text-taupe">
                                        Username: <strong class="text-charcoal">{{ $user->username ?? '-' }}</strong>
                                        @if ($user->email)
                                            &middot; Email: {{ $user->email }}
                                        @endif
                                    </p>
                                </div>

                                @if (! $user->isSuperadmin() && $user->id !== auth()->id())
                                    <form action="{{ route('admin.users.destroy', $user) }}" method="POST"
                                          onsubmit="return confirm('Hapus akun pegawai {{ addslashes($user->name) }}?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit"
                                                class="rounded-xl border border-red-200 bg-red-50 px-3.5 py-2 text-xs font-semibold text-red-700 transition hover:bg-red-100">
                                            Hapus Pegawai
                                        </button>
                                    </form>
                                @endif
                            </div>

                            @if (! $user->isSuperadmin())
                                <form action="{{ route('admin.users.reset-password', $user) }}" method="POST"
                                      class="mt-4 flex flex-col gap-2 border-t border-sand/60 pt-4 sm:flex-row sm:items-center">
                                    @csrf
                                    @method('PATCH')
                                    <div class="relative flex-1">
                                        <input
                                            id="reset-pass-{{ $user->id }}"
                                            type="password"
                                            name="password"
                                            required
                                            placeholder="Kata sandi baru (min. 6 karakter)"
                                            class="w-full rounded-xl border border-sand bg-ivory/60 px-3.5 py-2 pr-10 text-xs focus:border-bronze focus:bg-white focus:outline-none"
                                        >
                                        <button type="button"
                                                onclick="window.togglePasswordVisibility('reset-pass-{{ $user->id }}', this)"
                                                aria-label="Tampilkan atau sembunyikan kata sandi"
                                                class="absolute right-2.5 top-1/2 -translate-y-1/2 text-taupe transition hover:text-bronze">
                                            <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M2.036 12.322a1.012 1.012 0 0 1 0-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178Z"/>
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z"/>
                                            </svg>
                                        </button>
                                    </div>
                                    <button type="submit"
                                            class="rounded-xl border border-bronze/40 bg-linen px-4 py-2 text-xs font-semibold text-bronze transition hover:bg-bronze hover:text-white">
                                        Reset Password
                                    </button>
                                </form>
                            @endif
                        </div>
                    @endforeach
                </div>

                @if ($users->hasPages())
                    <div class="border-t border-sand p-5">
                        {{ $users->links() }}
                    </div>
                @endif
            </div>
        </div>
    </div>

    <script>
        window.togglePasswordVisibility = function (inputId, btn) {
            const input = document.getElementById(inputId);
            if (!input) {
                return;
            }
            const isPassword = input.type === 'password';
            input.type = isPassword ? 'text' : 'password';
            btn.classList.toggle('text-bronze', isPassword);
        };
    </script>
@endsection
