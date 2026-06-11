<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SMARTtabungan - Masuk Sistem</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
</head>
<body class="bg-slate-900 font-sans antialiased min-h-screen flex items-center justify-center p-4 sm:p-6">

    <div class="w-full max-w-4xl bg-slate-800 rounded-2xl shadow-2xl overflow-hidden grid md:grid-cols-2">
        
        <div class="hidden md:flex flex-col justify-between p-8 bg-gradient-to-br from-indigo-900 via-slate-850 to-emerald-900 text-white relative overflow-hidden">
            <div class="absolute -top-10 -left-10 w-40 h-40 bg-white/5 rounded-full blur-xl"></div>
            <div class="absolute -bottom-10 -right-10 w-52 h-52 bg-emerald-500/10 rounded-full blur-2xl"></div>

            <div class="flex items-center space-x-3 z-10">
                <div class="bg-amber-500 p-2.5 rounded-xl shadow-lg shadow-amber-500/20">
                    <i class="bi bi-wallet2 text-xl text-slate-900"></i>
                </div>
                <span class="text-2xl font-black tracking-wider bg-clip-text text-transparent bg-gradient-to-r from-amber-400 to-emerald-400">
                    SMARTtabungan
                </span>
            </div>

            <div class="my-auto space-y-4 z-10">
                <h1 class="text-3xl font-extrabold leading-tight">
                    Kelola Finansial <br>
                    <span class="text-amber-400">Lebih Cerdas</span> & Terarah.
                </h1>
                <p class="text-slate-300 text-sm leading-relaxed">
                    Pantau saldo rekening, alokasikan dana magang, dan wujudkan target impianmu dalam satu dasbor terintegrasi.
                </p>
            </div>

            <div class="text-xs text-slate-400 z-10 flex items-center justify-between">
                <span>Vokasi Tangguh © 2026</span>
                <span class="flex items-center gap-1">
                    <i class="bi bi-shield-check text-emerald-400"></i> Secure System
                </span>
            </div>
        </div>

        <div class="p-8 sm:p-12 flex flex-col justify-center bg-slate-800">
            <div class="mb-8">
                <div class="flex items-center space-x-2 md:hidden mb-4">
                    <i class="bi bi-wallet2 text-2xl text-amber-400"></i>
                    <span class="text-xl font-bold text-white">SMARTtabungan</span>
                </div>
                <h2 class="text-2xl font-bold text-white tracking-tight">Selamat Datang!</h2>
                <p class="text-slate-400 text-sm mt-1">Silakan masuk menggunakan akun terdaftar Anda.</p>
            </div>

            @if ($errors->any())
                <div class="mb-6 p-4 bg-red-500/10 border border-red-500/30 text-sm text-red-400 rounded-xl flex items-start space-x-2">
                    <i class="bi bi-exclamation-triangle-fill mt-0.5 flex-shrink-0"></i>
                    <ul>
                        @foreach ($errors->all() as $error)
                            <li class="font-medium">{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form method="POST" action="{{ url('/login') }}" class="space-y-5">
                @csrf

                <div>
                    <label class="block text-xs font-semibold uppercase tracking-wider text-slate-400 mb-2" for="email">
                        Alamat Email
                    </label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-slate-500">
                            <i class="bi bi-envelope"></i>
                        </div>
                        <input 
                            class="w-full bg-slate-900 border border-slate-700 focus:border-amber-500 focus:ring-2 focus:ring-amber-500/20 rounded-xl shadow-sm block pl-10 pr-4 py-3 text-white placeholder-slate-500 text-sm transition duration-200 outline-none" 
                            id="email" 
                            type="email" 
                            name="email" 
                            placeholder="nama@gmail.com"
                            value="{{ old('email') }}" 
                            required 
                            autofocus 
                        />
                    </div>
                </div>

                <div>
                    <div class="flex justify-between items-center mb-2">
                        <label class="block text-xs font-semibold uppercase tracking-wider text-slate-400" for="password">
                            Kata Sandi
                        </label>
                    </div>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-slate-500">
                            <i class="bi bi-lock"></i>
                        </div>
                        <input 
                            class="w-full bg-slate-900 border border-slate-700 focus:border-amber-500 focus:ring-2 focus:ring-amber-500/20 rounded-xl shadow-sm block pl-10 pr-4 py-3 text-white placeholder-slate-500 text-sm transition duration-200 outline-none" 
                            id="password" 
                            type="password" 
                            name="password" 
                            placeholder="••••••••"
                            required 
                        />
                    </div>
                </div>

                <div class="pt-2">
                    <button 
                        type="submit" 
                        class="w-full bg-gradient-to-r from-amber-500 to-amber-600 hover:from-amber-600 hover:to-amber-700 text-slate-900 font-bold text-sm py-3 px-4 rounded-xl shadow-lg shadow-amber-500/10 hover:shadow-amber-500/20 focus:outline-none focus:ring-2 focus:ring-amber-500 focus:ring-offset-2 focus:ring-offset-slate-800 transition duration-200"
                    >
                        Masuk ke Aplikasi <i class="bi bi-arrow-right-short font-bold text-lg align-middle ml-1"></i>
                    </button>
                </div>
            </form>
        </div>

    </div>

</body>
</html>