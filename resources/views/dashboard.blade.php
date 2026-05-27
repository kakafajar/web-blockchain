<x-app-layout>
    <style>
        /* Custom Certificate Modal Styles */
        .cert-modal-backdrop {
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            z-index: 9999;
            align-items: center;
            justify-content: center;
            padding: 1.5rem;
            background-color: rgba(15, 23, 42, 0.75);
            backdrop-filter: blur(4px);
            transition: opacity 0.3s ease;
        }

        .cert-paper {
            background-color: #faf6ee;
            background-image: radial-gradient(#faf6ee 70%, #f3ebda 100%);
            box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.35);
            max-width: 780px;
            width: 100%;
            max-height: 92vh;
            overflow-y: auto;
            position: relative;
            border-radius: 6px;
            padding: 8px;
            box-sizing: border-box;
            transition: transform 0.3s ease;
        }

        .cert-outer-border {
            border: 4px double #aa7c11;
            padding: 6px;
            border-radius: 4px;
            height: 100%;
            box-sizing: border-box;
        }

        .cert-inner-border {
            border: 1px solid #aa7c11;
            padding: 1.25rem 0.75rem;
            position: relative;
            box-sizing: border-box;
            background-image: radial-gradient(circle, rgba(170, 124, 17, 0.02) 0%, rgba(250, 246, 238, 0) 80%);
        }

        @media (min-width: 640px) {
            .cert-inner-border {
                padding: 2.25rem 2rem;
            }
        }

        /* Gold corners decoration */
        .cert-corner {
            position: absolute;
            width: 28px;
            height: 28px;
            border: 2px solid #aa7c11;
            box-sizing: border-box;
        }
        .cert-corner-tl { top: 10px; left: 10px; border-right: none; border-bottom: none; }
        .cert-corner-tr { top: 10px; right: 10px; border-left: none; border-bottom: none; }
        .cert-corner-bl { bottom: 10px; left: 10px; border-right: none; border-top: none; }
        .cert-corner-br { bottom: 10px; right: 10px; border-left: none; border-top: none; }

        .cert-watermark {
            position: absolute;
            top: 52%;
            left: 50%;
            transform: translate(-50%, -50%);
            width: 320px;
            height: 320px;
            opacity: 0.05;
            pointer-events: none;
            z-index: 0;
        }

        .cert-content {
            position: relative;
            z-index: 10;
            color: #2d2618;
            font-family: 'Georgia', 'Times New Roman', Times, serif;
        }

        .cert-header {
            text-align: center;
            margin-bottom: 1.5rem;
        }

        .cert-logo {
            width: 55px;
            height: 55px;
            margin: 0 auto 0.5rem auto;
            color: #aa7c11;
        }

        .cert-title-1 {
            font-size: 13px;
            font-weight: 700;
            letter-spacing: 0.12em;
            color: #4b3d21;
            margin-bottom: 2px;
            font-family: system-ui, -apple-system, sans-serif;
        }

        .cert-title-2 {
            font-size: 10px;
            font-weight: 700;
            letter-spacing: 0.06em;
            color: #6b5c3e;
            margin-bottom: 8px;
            font-family: system-ui, -apple-system, sans-serif;
        }

        .cert-doc-type {
            font-size: 17px;
            font-weight: 800;
            text-decoration: underline;
            letter-spacing: 0.04em;
            color: #1a0f00;
            margin-top: 12px;
            margin-bottom: 4px;
        }

        .cert-doc-sub {
            font-size: 9px;
            font-family: system-ui, -apple-system, sans-serif;
            font-weight: 700;
            color: #6b5c3e;
            letter-spacing: 0.05em;
        }

        .cert-intro {
            font-size: 11px;
            line-height: 1.6;
            text-align: justify;
            margin-bottom: 1.5rem;
            padding: 0 0.5rem;
            font-style: italic;
            color: #473c28;
        }

        /* Form detail rows */
        .cert-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 1.5rem;
            font-size: 11.5px;
        }

        .cert-table td {
            padding: 5px 8px;
            vertical-align: top;
            line-height: 1.4;
        }

        .cert-label {
            width: 32%;
            font-weight: 700;
            color: #473c28;
        }

        .cert-separator {
            width: 15px;
            text-align: center;
            color: #473c28;
        }

        .cert-value {
            color: #1f1a10;
        }

        .cert-value-mono {
            font-family: SFMono-Regular, Consolas, "Liberation Mono", Menlo, monospace;
            font-size: 9px;
            background-color: rgba(170, 124, 17, 0.04);
            padding: 2px 6px;
            border-radius: 4px;
            border: 1px solid rgba(170, 124, 17, 0.12);
            word-break: break-all;
            display: inline-block;
        }

        /* Footer Section */
        .cert-footer {
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 1.5rem;
            margin-top: 1.5rem;
            padding-top: 1.25rem;
            border-top: 1px solid rgba(170, 124, 17, 0.15);
            text-align: center;
        }

        @media (min-width: 640px) {
            .cert-footer {
                flex-direction: row;
                justify-content: space-between;
                align-items: flex-end;
                gap: 0;
                text-align: left;
            }
        }

        .cert-qr-container {
            width: 95px;
            text-align: center;
        }

        .cert-qr-box {
            background-color: #ffffff;
            padding: 4px;
            border: 1px solid #dcd1be;
            border-radius: 4px;
            display: inline-block;
            box-shadow: 0 2px 4px rgba(0,0,0,0.03);
        }

        .cert-qr-caption {
            font-size: 8px;
            color: #6b5c3e;
            margin-top: 4px;
            font-family: system-ui, -apple-system, sans-serif;
            font-weight: 700;
            letter-spacing: 0.05em;
        }

        .cert-spec-container {
            font-size: 8.5px;
            color: #5c4e35;
            font-family: system-ui, -apple-system, sans-serif;
            max-width: 170px;
            line-height: 1.4;
            text-align: center;
        }

        @media (min-width: 640px) {
            .cert-spec-container {
                text-align: left;
            }
        }

        .cert-sig-container {
            width: 100%;
            max-width: 250px;
            text-align: center;
            font-size: 9.5px;
            line-height: 1.45;
            position: relative;
            margin-top: 1rem;
        }

        @media (min-width: 640px) {
            .cert-sig-container {
                text-align: left;
                margin-top: 0;
            }
        }

        .cert-sig-title {
            font-weight: 700;
            color: #473c28;
            margin-bottom: 35px;
            font-family: system-ui, -apple-system, sans-serif;
        }

        .cert-sig-stamp {
            position: absolute;
            top: -12px;
            left: 50%;
            transform: translateX(-50%);
            width: 75px;
            height: 75px;
            opacity: 0.22;
            pointer-events: none;
        }

        @media (min-width: 640px) {
            .cert-sig-stamp {
                left: 25px;
                transform: none;
                top: 12px;
            }
        }

        .cert-sig-name {
            font-weight: 700;
            text-decoration: underline;
            color: #1f1a10;
        }

        .cert-sig-desc {
            color: #6b5c3e;
            font-size: 8.5px;
            font-family: system-ui, -apple-system, sans-serif;
            font-weight: 600;
        }

        /* Custom Detail Karya Modal Compact Styling */
        .detail-modal-card {
            max-width: 560px !important;
            width: 100% !important;
            background-color: #ffffff !important;
            border-radius: 24px !important;
            border: 1px solid #e2e8f0 !important;
            box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.25) !important;
            display: flex !important;
            flex-direction: column !important;
            padding: 16px !important;
            max-height: 90vh !important;
            box-sizing: border-box !important;
            position: relative !important;
            transition: transform 0.3s ease !important;
        }

        @media (min-width: 640px) {
            .detail-modal-card {
                padding: 24px !important;
                max-height: 80vh !important;
            }
        }

        .detail-modal-body {
            overflow-y: auto !important;
            flex: 1 !important;
            padding-right: 8px !important;
            margin-top: 16px !important;
            margin-bottom: 16px !important;
        }

        .detail-image-container {
            background-color: #f8fafc !important;
            border: 1px solid #e2e8f0 !important;
            border-radius: 16px !important;
            overflow: hidden !important;
            display: flex !important;
            align-items: center !important;
            justify-content: center !important;
            height: 240px !important;
            position: relative !important;
            flex-shrink: 0 !important;
        }

        .detail-image-container img {
            width: 100% !important;
            height: 100% !important;
            object-fit: contain !important;
            border-radius: 12px !important;
        }
    </style>

    <div class="py-12 bg-slate-50 min-h-screen text-slate-800">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-8">
            
            <!-- Alert Success Session -->
            @if (session('success'))
                <div class="p-4 bg-emerald-50 border border-emerald-200 rounded-2xl text-emerald-800 text-sm flex gap-3 items-center shadow-sm">
                    <svg class="w-5 h-5 text-emerald-650 shrink-0 animate-bounce" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                    <div class="font-semibold">
                        {{ session('success') }}
                    </div>
                </div>
            @endif

            <!-- Top Dashboard Header Area -->
            <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-6 pb-6 border-b border-slate-200">
                <div>
                    <h2 class="text-3xl font-black tracking-wider text-slate-900">
                        BLOCK<span class="bg-clip-text text-transparent bg-gradient-to-r from-blue-600 to-indigo-650">COPY</span>ID
                    </h2>
                    <p class="mt-1 text-sm text-slate-500 font-semibold">
                        Aplikasi Pendaftaran Hak Cipta Digital Berbasis Blockchain — <span class="text-transparent bg-clip-text bg-gradient-to-r from-blue-600 to-indigo-650 font-bold">Lindungi Karya, Hargai Karya</span>
                    </p>
                </div>
                <div class="w-full md:w-auto">
                    <a href="{{ route('karya.create') }}" class="w-full md:w-auto inline-flex items-center justify-center gap-2 px-6 py-3.5 bg-gradient-to-r from-blue-600 to-indigo-600 hover:from-blue-700 hover:to-indigo-700 text-white font-bold text-sm rounded-2xl transition duration-300 shadow-md shadow-blue-500/10 hover:shadow-lg hover:shadow-blue-500/20 hover:-translate-y-0.5">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
                        Daftarkan Karya Baru
                    </a>
                </div>
            </div>

            <!-- Stats Widgets Panel -->
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-6">
                <!-- Stat 1: Total Karya -->
                <div class="p-6 bg-white border border-slate-200/80 rounded-3xl shadow-[0_10px_30px_rgba(8,112,184,0.03)] hover:shadow-[0_15px_35px_rgba(8,112,184,0.07)] hover:-translate-y-1 transition duration-300 relative overflow-hidden group">
                    <!-- Top Gradient Accent -->
                    <div class="absolute top-0 left-0 h-[5px] w-full bg-gradient-to-r from-blue-500 to-indigo-500"></div>
                    <div class="absolute -right-4 -bottom-4 text-slate-100 group-hover:scale-110 transition duration-300">
                        <svg class="w-24 h-24" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"></path></svg>
                    </div>
                    <div class="flex items-center gap-3">
                        <div class="w-10 h-10 rounded-xl bg-gradient-to-br from-blue-500/10 to-indigo-500/10 text-blue-650 flex items-center justify-center font-bold">
                            📦
                        </div>
                        <p class="text-xs font-bold text-slate-500 uppercase tracking-wider">Total Karya</p>
                    </div>
                    <p class="mt-4 text-4xl font-black text-slate-800">{{ $karyas->count() }}</p>
                    <p class="mt-1.5 text-[10px] text-slate-400 font-semibold">Karya terdaftar di dashboard Anda</p>
                </div>
                
                <!-- Stat 2: Tersertifikasi (Minted) -->
                <div class="p-6 bg-white border border-slate-200/80 rounded-3xl shadow-[0_10px_30px_rgba(16,185,129,0.03)] hover:shadow-[0_15px_35px_rgba(16,185,129,0.07)] hover:-translate-y-1 transition duration-300 relative overflow-hidden group">
                    <!-- Top Gradient Accent -->
                    <div class="absolute top-0 left-0 h-[5px] w-full bg-gradient-to-r from-emerald-500 to-teal-500"></div>
                    <div class="absolute -right-4 -bottom-4 text-slate-100 group-hover:scale-110 transition duration-300">
                        <svg class="w-24 h-24" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"></path></svg>
                    </div>
                    <div class="flex items-center gap-3">
                        <div class="w-10 h-10 rounded-xl bg-gradient-to-br from-emerald-500/10 to-teal-500/10 text-emerald-600 flex items-center justify-center font-bold">
                            🛡️
                        </div>
                        <p class="text-xs font-bold text-slate-500 uppercase tracking-wider">Tersertifikasi</p>
                    </div>
                    <p class="mt-4 text-4xl font-black text-emerald-600">{{ $karyas->where('status', 'Minted')->count() }}</p>
                    <p class="mt-1.5 text-[10px] text-slate-400 font-semibold">Terbit di Ethereum blockchain</p>
                </div>

                <!-- Stat 3: Menunggu (Verified / Pending) -->
                <div class="p-6 bg-white border border-slate-200/80 rounded-3xl shadow-[0_10px_30px_rgba(245,158,11,0.03)] hover:shadow-[0_15px_35px_rgba(245,158,11,0.07)] hover:-translate-y-1 transition duration-300 relative overflow-hidden group">
                    <!-- Top Gradient Accent -->
                    <div class="absolute top-0 left-0 h-[5px] w-full bg-gradient-to-r from-amber-500 to-orange-500"></div>
                    <div class="absolute -right-4 -bottom-4 text-slate-100 group-hover:scale-110 transition duration-300">
                        <svg class="w-24 h-24" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                    </div>
                    <div class="flex items-center gap-3">
                        <div class="w-10 h-10 rounded-xl bg-gradient-to-br from-amber-500/10 to-orange-500/10 text-amber-600 flex items-center justify-center font-bold">
                            ⏳
                        </div>
                        <p class="text-xs font-bold text-slate-500 uppercase tracking-wider">Menunggu Minting</p>
                    </div>
                    <p class="mt-4 text-4xl font-black text-amber-650">{{ $karyas->where('status', 'Verified')->count() }}</p>
                    <p class="mt-1.5 text-[10px] text-slate-400 font-semibold">Menunggu dicetak secara on-chain</p>
                </div>
            </div>

            <!-- Two-Column Layout: Table Collection (Left) & Sidebar (Right) -->
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
                
                <!-- Left Section: Collection Table -->
                <div class="lg:col-span-2 bg-white border border-slate-200 rounded-3xl shadow-sm overflow-hidden flex flex-col justify-between">
                    <div>
                        <!-- Tabs Header -->
                        <div class="border-b border-slate-150 flex flex-col sm:flex-row sm:items-center justify-between px-6 py-4 gap-3 bg-slate-50/50">
                            <div class="flex gap-2 flex-wrap">
                                <button type="button" id="tab-my-karyas" class="px-4 py-2 text-xs font-black rounded-xl transition duration-200 bg-white shadow-sm border border-slate-200 text-blue-600" onclick="switchDashboardTab('my-karyas')">
                                    Karya Saya ({{ $karyas->count() }})
                                </button>
                                <button type="button" id="tab-marketplace" class="px-4 py-2 text-xs font-extrabold rounded-xl transition duration-200 text-slate-550 hover:text-slate-700" onclick="switchDashboardTab('marketplace')">
                                    Jelajahi Marketplace ({{ $marketplaceKaryas->count() }})
                                </button>
                                <button type="button" id="tab-my-licenses" class="px-4 py-2 text-xs font-extrabold rounded-xl transition duration-200 text-slate-550 hover:text-slate-700" onclick="switchDashboardTab('my-licenses')">
                                    Lisensi Saya ({{ $purchasedLicenses->count() }})
                                </button>
                            </div>
                            <span class="text-[10px] text-slate-400 font-black uppercase tracking-wider self-center hidden lg:inline-block">Simulasi Blockchain</span>
                        </div>

                        <!-- SECTION: Karya Saya -->
                        <div id="section-my-karyas" class="tab-content-section">
                            @if ($karyas->isEmpty())
                                <!-- Empty State -->
                                <div class="p-16 text-center">
                                    <div class="w-16 h-16 rounded-full bg-slate-50 border border-slate-200 text-slate-400 flex items-center justify-center mx-auto mb-4">
                                        <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0a2 2 0 012 2v4a2 2 0 01-2 2H4a2 2 0 01-2-2v-4a2 2 0 012-2m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707.293l-2.414-2.414A1 1 0 006.586 13H4"></path></svg>
                                    </div>
                                    <h4 class="text-base font-bold text-slate-700">Belum ada karya terdaftar</h4>
                                    <p class="text-xs text-slate-500 mt-1.5 max-w-xs mx-auto">
                                        Mulai lindungi karya cipta kreatif digital Anda. Daftarkan dan verifikasi orisinalitas sekarang juga!
                                    </p>
                                    <a href="{{ route('karya.create') }}" class="mt-5 inline-flex px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white font-bold text-xs rounded-xl transition duration-200 shadow-sm">
                                        Mulai Registrasi
                                    </a>
                                </div>
                            @else
                                <!-- Table content for Desktop View (Karya Saya) -->
                                <div class="overflow-x-auto hidden md:block">
                                    <table class="w-full text-left border-collapse">
                                        <thead>
                                            <tr class="bg-slate-50 text-slate-500 text-[10px] uppercase font-bold tracking-wider border-b border-slate-100">
                                                <th class="py-4 px-6">Detail Karya</th>
                                                <th class="py-4 px-6">Bukti SHA-256</th>
                                                <th class="py-4 px-6">Status</th>
                                                <th class="py-4 px-6 text-right">Aksi</th>
                                            </tr>
                                        </thead>
                                        <tbody class="divide-y divide-slate-100 text-sm">
                                            @foreach ($karyas as $karya)
                                                <tr class="hover:bg-slate-50/50 transition duration-150">
                                                    <!-- Title and Description -->
                                                    <td class="py-5 px-6 max-w-xs">
                                                        <div class="flex items-start gap-3">
                                                            @if($karya->file_path && ($karya->jenis_karya == 'Gambar' || preg_match('/\.(jpg|jpeg|png|gif|webp|svg)$/i', $karya->file_path)))
                                                                <div class="w-12 h-12 rounded-xl overflow-hidden border border-slate-200 shadow-sm shrink-0 bg-slate-100 flex items-center justify-center cursor-pointer hover:opacity-90" onclick="showKaryaDetail({{ json_encode($karya) }})" title="Klik untuk lihat detail">
                                                                    <img src="/storage/{{ str_replace('public/', '', $karya->file_path) }}" class="w-full h-full object-cover">
                                                                </div>
                                                            @else
                                                                <div class="w-12 h-12 rounded-xl bg-blue-50 text-blue-600 flex items-center justify-center text-lg shrink-0 font-bold cursor-pointer hover:bg-blue-100 transition" onclick="showKaryaDetail({{ json_encode($karya) }})" title="Klik untuk lihat detail">
                                                                    @if($karya->jenis_karya == 'Gambar') 🖼️ @elseif($karya->jenis_karya == 'Musik') 🎵 @elseif($karya->jenis_karya == 'Tulisan') 📄 @elseif($karya->jenis_karya == 'Video') 🎬 @else 📦 @endif
                                                                </div>
                                                            @endif
                                                            <div class="overflow-hidden">
                                                                <p class="font-bold text-slate-750 truncate hover:text-blue-650 cursor-pointer" onclick="showKaryaDetail({{ json_encode($karya) }})" title="{{ $karya->judul }}">{{ $karya->judul }}</p>
                                                                <p class="text-xs text-slate-455 truncate mt-0.5">{{ $karya->deskripsi }}</p>
                                                                <p class="text-[10px] text-slate-400 mt-2 font-semibold">
                                                                    Didaftarkan: {{ $karya->created_at->translatedFormat('d M Y, H:i') }} WIB
                                                                </p>
                                                            </div>
                                                        </div>
                                                    </td>
                                                    
                                                    <!-- File Hash (SHA-256) -->
                                                    <td class="py-5 px-6 font-mono text-[10px] text-slate-655 max-w-[150px]">
                                                        <div class="flex items-center gap-1.5 bg-slate-50 p-2 rounded-xl border border-slate-200/60 shadow-inner">
                                                            <span class="truncate" title="{{ $karya->file_hash }}">{{ $karya->file_hash }}</span>
                                                            <button type="button" onclick="navigator.clipboard.writeText('{{ $karya->file_hash }}'); alert('Hash SHA-256 disalin!');" class="text-slate-450 hover:text-blue-600 transition" title="Salin hash">
                                                                📋
                                                            </button>
                                                        </div>
                                                    </td>

                                                    <!-- Status Badge -->
                                                    <td class="py-5 px-6">
                                                        @if ($karya->status === 'Verified')
                                                            <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full text-[11px] font-bold bg-amber-50 text-amber-700 border border-amber-100 shadow-sm">
                                                                Verified
                                                            </span>
                                                        @elseif ($karya->status === 'Minted')
                                                            <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full text-[11px] font-bold bg-emerald-50 text-emerald-700 border border-emerald-100 shadow-sm">
                                                                Sertifikasi
                                                            </span>
                                                        @else
                                                            <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full text-[11px] font-bold bg-slate-100 text-slate-500 border border-slate-200">
                                                                {{ $karya->status }}
                                                            </span>
                                                        @endif
                                                    </td>

                                                    <!-- Actions -->
                                                    <td class="py-5 px-6 text-right whitespace-nowrap space-x-1.5">
                                                        <button type="button" onclick="showKaryaDetail({{ json_encode($karya) }})" class="inline-flex px-3 py-1.5 border border-slate-200 bg-white hover:bg-slate-50 text-slate-655 font-bold text-xs rounded-xl transition duration-200 shadow-sm">
                                                            Detail
                                                        </button>
                                                        @if ($karya->status === 'Verified')
                                                            <a href="{{ route('karya.mint', $karya->id) }}" class="inline-flex px-3.5 py-1.5 bg-gradient-to-r from-blue-655 to-indigo-655 hover:from-blue-700 hover:to-indigo-700 text-white font-bold text-xs rounded-xl transition duration-200 shadow-md">
                                                                Mint Token
                                                            </a>
                                                        @elseif ($karya->status === 'Minted')
                                                            <button type="button" onclick="showOnChainCertificate({{ json_encode($karya) }})" class="inline-flex px-3.5 py-1.5 border border-blue-150 bg-blue-50/50 hover:bg-blue-100/50 text-blue-700 font-bold text-xs rounded-xl transition duration-200 shadow-sm">
                                                                Lihat Sertifikat
                                                            </button>
                                                        @endif
                                                    </td>
                                                </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>

                                <!-- Mobile Cards List (Karya Saya) -->
                                <div class="md:hidden divide-y divide-slate-100">
                                    @foreach ($karyas as $karya)
                                        <div class="p-4 flex flex-col gap-3">
                                             <!-- Top Header: Type Badge & Date -->
                                             <div class="flex items-center justify-between">
                                                 <span class="inline-flex items-center gap-1.5 px-2 py-0.5 bg-gradient-to-r from-blue-50 to-indigo-50 border border-blue-100 text-blue-700 text-[10px] font-extrabold rounded-full uppercase tracking-wider">
                                                     @if($karya->jenis_karya == 'Gambar') 🖼️ @elseif($karya->jenis_karya == 'Musik') 🎵 @elseif($karya->jenis_karya == 'Tulisan') 📄 @elseif($karya->jenis_karya == 'Video') 🎬 @else 📦 @endif
                                                     {{ $karya->jenis_karya ?? 'Karya' }}
                                                 </span>
                                                 <span class="text-[10px] text-slate-400 font-semibold">
                                                     {{ $karya->created_at->translatedFormat('d M Y, H:i') }} WIB
                                                 </span>
                                             </div>

                                             <!-- Title, Description & Preview Image -->
                                             <div class="flex gap-3 items-start">
                                                 @if($karya->file_path && ($karya->jenis_karya == 'Gambar' || preg_match('/\.(jpg|jpeg|png|gif|webp|svg)$/i', $karya->file_path)))
                                                     <div class="w-12 h-12 rounded-xl overflow-hidden border border-slate-200 shadow-sm shrink-0 bg-slate-100 flex items-center justify-center cursor-pointer" onclick="showKaryaDetail({{ json_encode($karya) }})">
                                                         <img src="/storage/{{ str_replace('public/', '', $karya->file_path) }}" class="w-full h-full object-cover">
                                                     </div>
                                                 @else
                                                     <div class="w-12 h-12 rounded-xl bg-gradient-to-br from-blue-50/50 to-indigo-50/50 text-blue-600 flex items-center justify-center text-lg shrink-0 font-bold cursor-pointer border border-slate-100 shadow-sm" onclick="showKaryaDetail({{ json_encode($karya) }})">
                                                         @if($karya->jenis_karya == 'Gambar') 🖼️ @elseif($karya->jenis_karya == 'Musik') 🎵 @elseif($karya->jenis_karya == 'Tulisan') 📄 @elseif($karya->jenis_karya == 'Video') 🎬 @else 📦 @endif
                                                     </div>
                                                 @endif
                                                 <div class="overflow-hidden flex-1">
                                                     <h4 class="font-bold text-slate-800 hover:text-blue-650 transition cursor-pointer text-sm" onclick="showKaryaDetail({{ json_encode($karya) }})">{{ $karya->judul }}</h4>
                                                     <p class="text-xs text-slate-500 mt-0.5 line-clamp-2 leading-relaxed">{{ $karya->deskripsi }}</p>
                                                 </div>
                                             </div>

                                             <!-- SHA-256 Hash box -->
                                             <div class="bg-slate-50 p-2.5 rounded-xl border border-slate-200/60 shadow-inner flex items-center justify-between gap-2 font-mono text-[9px] text-slate-655">
                                                 <span class="truncate block w-full text-slate-500" title="{{ $karya->file_hash }}"><strong class="text-slate-400">Hash:</strong> {{ $karya->file_hash }}</span>
                                                 <button type="button" onclick="navigator.clipboard.writeText('{{ $karya->file_hash }}'); alert('Hash SHA-256 disalin!');" class="text-slate-450 hover:text-blue-650 text-xs transition p-1 shrink-0" title="Salin hash">
                                                     📋
                                                 </button>
                                             </div>

                                             <!-- Status Badge & Actions row -->
                                             <div class="flex items-center justify-between pt-1">
                                                 <div>
                                                     @if ($karya->status === 'Verified')
                                                         <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full text-[10px] font-bold bg-amber-50 text-amber-700 border border-amber-100 shadow-sm">
                                                             Verified
                                                         </span>
                                                     @elseif ($karya->status === 'Minted')
                                                         <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full text-[10px] font-bold bg-emerald-50 text-emerald-700 border border-emerald-100 shadow-sm">
                                                             Sertifikasi
                                                         </span>
                                                     @else
                                                         <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full text-[10px] font-bold bg-slate-100 text-slate-500 border border-slate-200">
                                                             {{ $karya->status }}
                                                         </span>
                                                     @endif
                                                 </div>
                                                 <div class="flex gap-2">
                                                     <button type="button" onclick="showKaryaDetail({{ json_encode($karya) }})" class="px-3 py-1.5 border border-slate-255 bg-white hover:bg-slate-50 text-slate-655 font-bold text-xs rounded-xl transition shadow-sm">
                                                         Detail
                                                     </button>
                                                     @if ($karya->status === 'Verified')
                                                         <a href="{{ route('karya.mint', $karya->id) }}" class="px-3.5 py-1.5 bg-gradient-to-r from-blue-600 to-indigo-600 hover:from-blue-700 hover:to-indigo-700 text-white font-bold text-xs rounded-xl transition shadow-md">
                                                             Mint Token
                                                         </a>
                                                     @elseif ($karya->status === 'Minted')
                                                         <button type="button" onclick="showOnChainCertificate({{ json_encode($karya) }})" class="px-3.5 py-1.5 border border-blue-150 bg-blue-50/50 hover:bg-blue-100/50 text-blue-700 font-bold text-xs rounded-xl transition shadow-sm">
                                                             Sertifikat
                                                         </button>
                                                     @endif
                                                 </div>
                                             </div>
                                        </div>
                                    @endforeach
                                </div>
                            @endif
                        </div>

                        <!-- SECTION: Marketplace -->
                        <div id="section-marketplace" class="tab-content-section hidden">
                            @if ($marketplaceKaryas->isEmpty())
                                <div class="p-16 text-center">
                                    <div class="w-16 h-16 rounded-full bg-slate-50 border border-slate-200 text-slate-450 flex items-center justify-center mx-auto mb-4 text-xl">
                                        🌍
                                    </div>
                                    <h4 class="text-base font-bold text-slate-700">Belum ada karya di Marketplace</h4>
                                    <p class="text-xs text-slate-550 mt-1.5 max-w-xs mx-auto">
                                        Karya komersial buatan pencipta lain yang telah diterbitkan secara on-chain di blockchain akan muncul di sini.
                                    </p>
                                </div>
                            @else
                                <!-- Table for Desktop View (Marketplace) -->
                                <div class="overflow-x-auto hidden md:block">
                                    <table class="w-full text-left border-collapse">
                                        <thead>
                                            <tr class="bg-slate-50 text-slate-500 text-[10px] uppercase font-bold tracking-wider border-b border-slate-100">
                                                <th class="py-4 px-6">Detail Karya</th>
                                                <th class="py-4 px-6">Lisensi & Harga</th>
                                                <th class="py-4 px-6">Kreator & Wallet</th>
                                                <th class="py-4 px-6 text-right">Aksi</th>
                                            </tr>
                                        </thead>
                                        <tbody class="divide-y divide-slate-100 text-sm">
                                            @foreach ($marketplaceKaryas as $karya)
                                                <tr class="hover:bg-slate-50/50 transition duration-150">
                                                    <!-- Detail Karya -->
                                                    <td class="py-5 px-6 max-w-xs">
                                                        <div class="flex items-start gap-3">
                                                            @if($karya->file_path && ($karya->jenis_karya == 'Gambar' || preg_match('/\.(jpg|jpeg|png|gif|webp|svg)$/i', $karya->file_path)))
                                                                <div class="w-12 h-12 rounded-xl overflow-hidden border border-slate-200 shadow-sm shrink-0 bg-slate-100 flex items-center justify-center cursor-pointer hover:opacity-90" onclick="showKaryaDetail({{ json_encode($karya) }})">
                                                                    <img src="/storage/{{ str_replace('public/', '', $karya->file_path) }}" class="w-full h-full object-cover">
                                                                </div>
                                                            @else
                                                                <div class="w-12 h-12 rounded-xl bg-blue-50 text-blue-600 flex items-center justify-center text-lg shrink-0 font-bold cursor-pointer hover:bg-blue-100 transition" onclick="showKaryaDetail({{ json_encode($karya) }})">
                                                                    @if($karya->jenis_karya == 'Gambar') 🖼️ @elseif($karya->jenis_karya == 'Musik') 🎵 @elseif($karya->jenis_karya == 'Tulisan') 📄 @elseif($karya->jenis_karya == 'Video') 🎬 @else 📦 @endif
                                                                </div>
                                                            @endif
                                                            <div class="overflow-hidden">
                                                                <p class="font-bold text-slate-750 truncate hover:text-blue-650 cursor-pointer" onclick="showKaryaDetail({{ json_encode($karya) }})">{{ $karya->judul }}</p>
                                                                <p class="text-xs text-slate-455 truncate mt-0.5">{{ $karya->deskripsi }}</p>
                                                                <p class="text-[10px] text-slate-400 mt-2 font-semibold">
                                                                    Jenis: <span class="text-slate-550 font-bold">{{ $karya->jenis_karya }}</span>
                                                                </p>
                                                            </div>
                                                        </div>
                                                    </td>

                                                    <!-- Price -->
                                                    <td class="py-5 px-6">
                                                        <div class="font-semibold text-slate-700">Lisensi Komersial</div>
                                                        <div class="text-xs font-bold text-blue-600 mt-0.5">Rp 1.500.000</div>
                                                        <div class="text-[9px] text-slate-400 mt-0.5">~0.05 ETH</div>
                                                    </td>

                                                    <!-- Creator & Wallet -->
                                                    <td class="py-5 px-6 max-w-[150px]">
                                                        <div class="font-bold text-slate-700">{{ $karya->user->name ?? 'Kreator Lain' }}</div>
                                                        <div class="text-[10px] text-slate-455 font-mono truncate mt-1 bg-slate-50 px-2 py-0.5 rounded border border-slate-100 inline-block max-w-full" title="{{ $karya->wallet_address }}">
                                                            {{ $karya->wallet_address ? substr($karya->wallet_address, 0, 6) . '...' . substr($karya->wallet_address, -4) : 'Belum Minting' }}
                                                        </div>
                                                    </td>

                                                    <!-- Actions -->
                                                    <td class="py-5 px-6 text-right whitespace-nowrap space-x-1.5">
                                                        <button type="button" onclick="showKaryaDetail({{ json_encode($karya) }})" class="inline-flex px-3 py-1.5 border border-slate-200 bg-white hover:bg-slate-50 text-slate-655 font-bold text-xs rounded-xl transition duration-200 shadow-sm">
                                                            Detail
                                                        </button>
                                                        
                                                        @if(in_array($karya->id, $purchasedLicenseKaryaIds))
                                                            <button type="button" disabled class="inline-flex px-3.5 py-1.5 bg-emerald-50 text-emerald-700 border border-emerald-200 font-extrabold text-xs rounded-xl shadow-inner cursor-not-allowed">
                                                                ✓ Lisensi Aktif
                                                            </button>
                                                        @else
                                                            <button type="button" onclick="openPurchaseLicenseModal({{ json_encode($karya) }})" class="inline-flex px-3.5 py-1.5 bg-gradient-to-r from-blue-600 to-indigo-600 hover:from-blue-700 hover:to-indigo-700 text-white font-extrabold text-xs rounded-xl transition duration-200 shadow-md">
                                                                Beli Lisensi
                                                            </button>
                                                        @endif
                                                    </td>
                                                </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>

                                <!-- Mobile Cards View (Marketplace) -->
                                <div class="md:hidden divide-y divide-slate-100">
                                    @foreach ($marketplaceKaryas as $karya)
                                        <div class="p-4 flex flex-col gap-3">
                                            <!-- Top Header -->
                                            <div class="flex items-center justify-between">
                                                <span class="inline-flex items-center gap-1.5 px-2 py-0.5 bg-gradient-to-r from-blue-50 to-indigo-50 border border-blue-100 text-blue-700 text-[10px] font-extrabold rounded-full uppercase tracking-wider">
                                                     @if($karya->jenis_karya == 'Gambar') 🖼️ @elseif($karya->jenis_karya == 'Musik') 🎵 @elseif($karya->jenis_karya == 'Tulisan') 📄 @elseif($karya->jenis_karya == 'Video') 🎬 @else 📦 @endif
                                                     {{ $karya->jenis_karya ?? 'Karya' }}
                                                </span>
                                                <span class="text-xs font-bold text-blue-600">Rp 1.500.000</span>
                                            </div>

                                             <!-- Details -->
                                             <div class="flex gap-3 items-start">
                                                 @if($karya->file_path && ($karya->jenis_karya == 'Gambar' || preg_match('/\.(jpg|jpeg|png|gif|webp|svg)$/i', $karya->file_path)))
                                                     <div class="w-12 h-12 rounded-xl overflow-hidden border border-slate-200 shadow-sm shrink-0 bg-slate-100 flex items-center justify-center cursor-pointer" onclick="showKaryaDetail({{ json_encode($karya) }})">
                                                         <img src="/storage/{{ str_replace('public/', '', $karya->file_path) }}" class="w-full h-full object-cover">
                                                     </div>
                                                 @else
                                                     <div class="w-12 h-12 rounded-xl bg-gradient-to-br from-blue-50/50 to-indigo-50/50 text-blue-600 flex items-center justify-center text-lg shrink-0 font-bold cursor-pointer border border-slate-100 shadow-sm" onclick="showKaryaDetail({{ json_encode($karya) }})">
                                                         @if($karya->jenis_karya == 'Gambar') 🖼️ @elseif($karya->jenis_karya == 'Musik') 🎵 @elseif($karya->jenis_karya == 'Tulisan') 📄 @elseif($karya->jenis_karya == 'Video') 🎬 @else 📦 @endif
                                                     </div>
                                                 @endif
                                                 <div class="overflow-hidden flex-1">
                                                     <h4 class="font-bold text-slate-800 hover:text-blue-650 transition cursor-pointer text-sm" onclick="showKaryaDetail({{ json_encode($karya) }})">{{ $karya->judul }}</h4>
                                                     <p class="text-xs text-slate-505 mt-0.5 line-clamp-2 leading-relaxed">{{ $karya->deskripsi }}</p>
                                                     <p class="text-[10px] text-slate-400 mt-1 font-semibold">Oleh: {{ $karya->user->name ?? 'Kreator Lain' }}</p>
                                                 </div>
                                             </div>

                                             <!-- Actions -->
                                             <div class="flex items-center justify-between pt-1">
                                                 <button type="button" onclick="showKaryaDetail({{ json_encode($karya) }})" class="px-3 py-1.5 border border-slate-250 bg-white hover:bg-slate-50 text-slate-655 font-bold text-xs rounded-xl transition shadow-sm">
                                                     Detail
                                                 </button>
                                                 @if(in_array($karya->id, $purchasedLicenseKaryaIds))
                                                     <button type="button" disabled class="px-3.5 py-1.5 bg-emerald-50 text-emerald-700 border border-emerald-200 font-extrabold text-xs rounded-xl shadow-inner cursor-not-allowed">
                                                         ✓ Lisensi Aktif
                                                     </button>
                                                 @else
                                                     <button type="button" onclick="openPurchaseLicenseModal({{ json_encode($karya) }})" class="px-3.5 py-1.5 bg-gradient-to-r from-blue-600 to-indigo-600 hover:from-blue-700 hover:to-indigo-700 text-white font-extrabold text-xs rounded-xl transition shadow-md">
                                                         Beli Lisensi
                                                     </button>
                                                 @endif
                                             </div>
                                        </div>
                                    @endforeach
                                </div>
                            @endif
                        </div>

                        <!-- SECTION: Lisensi Saya -->
                        <div id="section-my-licenses" class="tab-content-section hidden">
                            @if ($purchasedLicenses->isEmpty())
                                <!-- Empty State -->
                                <div class="p-16 text-center">
                                    <div class="w-16 h-16 rounded-full bg-slate-50 border border-slate-200 text-slate-400 flex items-center justify-center mx-auto mb-4">
                                        <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                                    </div>
                                    <h4 class="text-base font-bold text-slate-700">Belum memiliki lisensi</h4>
                                    <p class="text-xs text-slate-550 mt-1.5 max-w-xs mx-auto">
                                        Anda belum membeli lisensi komersial untuk karya apapun. Jelajahi Marketplace untuk mendukung kreator lain!
                                    </p>
                                    <button type="button" onclick="switchDashboardTab('marketplace')" class="mt-5 inline-flex px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white font-bold text-xs rounded-xl transition duration-200 shadow-sm">
                                        Jelajahi Marketplace
                                    </button>
                                </div>
                            @else
                                <!-- Table content for Desktop View (Lisensi Saya) -->
                                <div class="overflow-x-auto hidden md:block">
                                    <table class="w-full text-left border-collapse">
                                        <thead>
                                            <tr class="bg-slate-50 text-slate-500 text-[10px] uppercase font-bold tracking-wider border-b border-slate-100">
                                                <th class="py-4 px-6">Karya & Kreator</th>
                                                <th class="py-4 px-6">Harga Lisensi</th>
                                                <th class="py-4 px-6">Tx Hash Blockchain</th>
                                                <th class="py-4 px-6 text-right">Aksi</th>
                                            </tr>
                                        </thead>
                                        <tbody class="divide-y divide-slate-100 text-sm">
                                            @foreach ($purchasedLicenses as $license)
                                                <tr class="hover:bg-slate-50/50 transition duration-150">
                                                    <!-- Title and Creator -->
                                                    <td class="py-5 px-6 max-w-xs">
                                                        <div class="flex items-start gap-3">
                                                            @if($license->karya->file_path && ($license->karya->jenis_karya == 'Gambar' || preg_match('/\.(jpg|jpeg|png|gif|webp|svg)$/i', $license->karya->file_path)))
                                                                <div class="w-12 h-12 rounded-xl overflow-hidden border border-slate-200 shadow-sm shrink-0 bg-slate-100 flex items-center justify-center cursor-pointer" onclick="showKaryaDetail({{ json_encode($license->karya) }})">
                                                                    <img src="/storage/{{ str_replace('public/', '', $license->karya->file_path) }}" class="w-full h-full object-cover">
                                                                </div>
                                                            @else
                                                                <div class="w-12 h-12 rounded-xl bg-blue-50 text-blue-600 flex items-center justify-center text-lg shrink-0 font-bold cursor-pointer" onclick="showKaryaDetail({{ json_encode($license->karya) }})">
                                                                    @if($license->karya->jenis_karya == 'Gambar') 🖼️ @elseif($license->karya->jenis_karya == 'Musik') 🎵 @elseif($license->karya->jenis_karya == 'Tulisan') 📄 @elseif($license->karya->jenis_karya == 'Video') 🎬 @else 📦 @endif
                                                                </div>
                                                            @endif
                                                            <div class="overflow-hidden">
                                                                <p class="font-bold text-slate-750 truncate hover:text-blue-650 cursor-pointer" onclick="showKaryaDetail({{ json_encode($license->karya) }})">{{ $license->karya->judul }}</p>
                                                                <p class="text-xs text-slate-455 truncate mt-0.5">Kreator: {{ $license->karya->user->name ?? 'Kreator Lain' }}</p>
                                                                <p class="text-[10px] text-slate-400 mt-2 font-semibold">
                                                                    Dibeli: {{ $license->created_at->translatedFormat('d M Y, H:i') }} WIB
                                                                </p>
                                                            </div>
                                                        </div>
                                                    </td>
                                                    
                                                    <!-- Price Paid -->
                                                    <td class="py-5 px-6">
                                                        <div class="font-bold text-slate-800">Rp {{ number_format($license->price, 0, ',', '.') }}</div>
                                                        <div class="text-[10px] text-slate-400 mt-0.5">~{{ number_format(($license->price / 30000000), 4, '.', '') }} ETH</div>
                                                    </td>

                                                    <!-- Tx Hash -->
                                                    <td class="py-5 px-6 font-mono text-[10px] text-slate-655 max-w-[150px]">
                                                        <div class="flex items-center gap-1.5 bg-slate-50 p-2 rounded-xl border border-slate-200/60 shadow-inner">
                                                            <span class="truncate" title="{{ $license->tx_hash }}">{{ $license->tx_hash }}</span>
                                                            <button type="button" onclick="navigator.clipboard.writeText('{{ $license->tx_hash }}'); alert('Tx Hash disalin!');" class="text-slate-450 hover:text-blue-600 transition" title="Salin hash">
                                                                📋
                                                            </button>
                                                        </div>
                                                    </td>

                                                    <!-- Action -->
                                                    <td class="py-5 px-6 text-right whitespace-nowrap">
                                                        <button type="button" onclick="showLicenseCertificate({{ json_encode($license) }}, {{ json_encode($license->karya) }})" class="inline-flex px-3.5 py-1.5 border border-indigo-150 bg-indigo-50/50 hover:bg-indigo-100/50 text-indigo-700 font-bold text-xs rounded-xl transition duration-200 shadow-sm">
                                                            Sertifikat Lisensi
                                                        </button>
                                                    </td>
                                                </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>

                                <!-- Mobile Cards List (Lisensi Saya) -->
                                <div class="md:hidden divide-y divide-slate-100">
                                    @foreach ($purchasedLicenses as $license)
                                        <div class="p-4 flex flex-col gap-3">
                                            <!-- Top Header -->
                                            <div class="flex items-center justify-between">
                                                <span class="inline-flex items-center gap-1.5 px-2 py-0.5 bg-gradient-to-r from-indigo-50 to-blue-50 border border-indigo-100 text-indigo-700 text-[10px] font-extrabold rounded-full uppercase tracking-wider">
                                                    Lisensi Komersial
                                                </span>
                                                <span class="text-[10px] text-slate-400 font-semibold">
                                                    {{ $license->created_at->translatedFormat('d M Y') }}
                                                </span>
                                            </div>

                                            <!-- Details -->
                                            <div class="flex gap-3 items-start">
                                                @if($license->karya->file_path && ($license->karya->jenis_karya == 'Gambar' || preg_match('/\.(jpg|jpeg|png|gif|webp|svg)$/i', $license->karya->file_path)))
                                                    <div class="w-12 h-12 rounded-xl overflow-hidden border border-slate-200 shadow-sm shrink-0 bg-slate-100 flex items-center justify-center cursor-pointer" onclick="showKaryaDetail({{ json_encode($license->karya) }})">
                                                        <img src="/storage/{{ str_replace('public/', '', $license->karya->file_path) }}" class="w-full h-full object-cover">
                                                    </div>
                                                @else
                                                    <div class="w-12 h-12 rounded-xl bg-blue-50 text-blue-600 flex items-center justify-center text-lg shrink-0 font-bold cursor-pointer" onclick="showKaryaDetail({{ json_encode($license->karya) }})">
                                                        @if($license->karya->jenis_karya == 'Gambar') 🖼️ @elseif($license->karya->jenis_karya == 'Musik') 🎵 @elseif($license->karya->jenis_karya == 'Tulisan') 📄 @elseif($license->karya->jenis_karya == 'Video') 🎬 @else 📦 @endif
                                                    </div>
                                                @endif
                                                <div class="overflow-hidden flex-1">
                                                    <h4 class="font-bold text-slate-800 text-sm" onclick="showKaryaDetail({{ json_encode($license->karya) }})">{{ $license->karya->judul }}</h4>
                                                    <p class="text-xs text-slate-505 mt-0.5">Kreator: {{ $license->karya->user->name ?? 'Kreator Lain' }}</p>
                                                    <p class="text-[10px] text-slate-600 font-bold mt-1">Harga: Rp {{ number_format($license->price, 0, ',', '.') }}</p>
                                                </div>
                                            </div>

                                            <!-- Actions -->
                                            <div class="flex items-center justify-between pt-1">
                                                <button type="button" onclick="showKaryaDetail({{ json_encode($license->karya) }})" class="px-3 py-1.5 border border-slate-250 bg-white hover:bg-slate-50 text-slate-655 font-bold text-xs rounded-xl transition shadow-sm">
                                                    Detail Karya
                                                </button>
                                                <button type="button" onclick="showLicenseCertificate({{ json_encode($license) }}, {{ json_encode($license->karya) }})" class="px-3.5 py-1.5 bg-indigo-50 hover:bg-indigo-100 text-indigo-700 font-bold text-xs rounded-xl transition shadow-md border border-indigo-150">
                                                    Lihat Sertifikat
                                                </button>
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                            @endif
                        </div>
                    </div>
                </div>

                <!-- Right Section: Sidebar Widgets -->
                <div class="lg:col-span-1 space-y-6">
                    
                    <!-- Royalti Panel Widget -->
                    <div class="p-6 bg-white border border-slate-200 rounded-3xl shadow-sm relative overflow-hidden">
                        <h3 class="text-sm font-extrabold text-slate-800 uppercase tracking-wider mb-4">Royalti Saya</h3>
                        
                        <div class="space-y-4">
                            <div>
                                <p class="text-xs text-slate-455 font-bold">Total Royalti Terkumpul</p>
                                <p class="text-2xl font-black text-blue-900 mt-1">Rp {{ number_format($totalRoyalti, 0, ',', '.') }}</p>
                            </div>

                            <!-- Decorative mockup SVG chart representing micro-earnings -->
                            <div class="w-full h-16 mt-2">
                                <svg class="w-full h-full" viewBox="0 0 100 30" preserveAspectRatio="none">
                                    <defs>
                                        <linearGradient id="chartGrad" x1="0" y1="0" x2="0" y2="1">
                                            <stop offset="0%" stop-color="#3b82f6" stop-opacity="0.2"/>
                                            <stop offset="100%" stop-color="#3b82f6" stop-opacity="0"/>
                                        </linearGradient>
                                    </defs>
                                    <path d="M 0 25 C 20 18, 40 28, 60 10 C 80 5, 90 12, 100 2" fill="none" stroke="#2563eb" stroke-width="2.5" stroke-linecap="round"></path>
                                    <path d="M 0 25 C 20 18, 40 28, 60 10 C 80 5, 90 12, 100 2 L 100 30 L 0 30 Z" fill="url(#chartGrad)"></path>
                                </svg>
                            </div>

                            <p class="text-[10px] text-slate-455 leading-relaxed">
                                Pendapatan royalti dihitung otomatis dari pendistribusian karya berlisensi komersial dan skema pembagian lisensi CC.
                            </p>
                        </div>
                    </div>

                    <!-- Report Infringement Widget -->
                    <div class="p-6 bg-white border border-slate-200 rounded-3xl shadow-sm relative overflow-hidden">
                        <div class="flex items-start gap-3.5 mb-4">
                            <div class="w-10 h-10 rounded-xl bg-rose-50 text-rose-600 flex items-center justify-center font-bold text-sm shrink-0">
                                📢
                            </div>
                            <div>
                                <h3 class="text-sm font-extrabold text-slate-800 uppercase tracking-wider">Laporkan Pelanggaran</h3>
                                <p class="text-[10px] text-slate-400 font-semibold mt-0.5">Anti-Plagiarism Registry</p>
                            </div>
                        </div>
                        
                        <p class="text-xs text-slate-500 leading-relaxed mb-4">
                            Menemukan karya Anda disalahgunakan atau diplagiasi tanpa izin secara ilegal oleh pihak lain? Laporkan segera ke blockchain resolver kami.
                        </p>

                        <button onclick="alert('Fitur Laporan Pelanggaran sedang dipersiapkan dan akan terintegrasi ke Smart Contract di fase pengembangan berikutnya.')" class="w-full py-2.5 bg-rose-50 hover:bg-rose-100 text-rose-650 font-bold text-xs rounded-xl transition border border-rose-150 flex items-center justify-center gap-1.5">
                            Buat Laporan Baru
                        </button>
                    </div>
            </div>
        </div>
    </div>

    <!-- Detail Karya Modal -->
    <div id="detail-karya-modal" class="cert-modal-backdrop hidden opacity-0">
        <div class="detail-modal-card">
            <!-- Close button -->
            <button onclick="closeDetailKaryaModal()" class="absolute top-5 right-5 text-slate-400 hover:text-slate-700 text-2xl font-bold font-sans z-50">×</button>
            
            <!-- Header (Fixed) -->
            <div class="flex items-center justify-between pb-4 border-b border-slate-100 mb-4 shrink-0">
                <div>
                    <span id="detail-karya-badge" class="px-3 py-1 bg-blue-50 text-blue-600 font-extrabold text-[10px] rounded-full uppercase tracking-wider">Gambar</span>
                    <h3 id="detail-karya-title" class="text-xl font-extrabold text-slate-800 mt-2">Detail Karya</h3>
                </div>
            </div>

            <!-- Body (Scrollable) -->
            <div class="detail-modal-body">
                <!-- Image Preview (Medium Size, Fixed Max Height) -->
                <div class="detail-image-container">
                    <img id="detail-karya-img" src="" class="hidden" alt="Preview Karya">
                    <div id="detail-karya-file-fallback" class="flex flex-col items-center gap-2 text-slate-400 p-8 text-center">
                        <span class="text-5xl">📄</span>
                        <p class="text-xs font-bold text-slate-500">Berkas Karya</p>
                    </div>
                </div>

                <!-- Metadata Details (Grid format) -->
                <div class="bg-slate-50/70 border border-slate-150 rounded-2xl p-5 mt-5 space-y-3.5">
                    <!-- Jenis Karya -->
                    <div class="flex justify-between items-center py-1 border-b border-slate-100">
                        <span class="text-xs font-bold text-slate-400 uppercase tracking-wider">Jenis Karya</span>
                        <span id="detail-karya-meta-type" class="text-xs font-bold text-slate-700">Gambar</span>
                    </div>

                    <!-- Pencipta -->
                    <div class="flex justify-between items-center py-1 border-b border-slate-100">
                        <span class="text-xs font-bold text-slate-400 uppercase tracking-wider">Pencipta</span>
                        <span id="detail-karya-meta-creator" class="text-xs font-semibold text-slate-800">{{ Auth::user()->name }}</span>
                    </div>

                    <!-- Tanggal Daftar -->
                    <div class="flex justify-between items-center py-1 border-b border-slate-100">
                        <span class="text-xs font-bold text-slate-400 uppercase tracking-wider">Tanggal Daftar</span>
                        <span id="detail-karya-meta-date" class="text-xs font-medium text-slate-700">26 Mei 2026</span>
                    </div>

                    <!-- Blockchain ID -->
                    <div class="flex flex-col py-1 border-b border-slate-100">
                        <span class="text-xs font-bold text-slate-400 uppercase tracking-wider mb-1">Blockchain ID</span>
                        <span id="detail-karya-meta-blockchain-id" class="text-xs font-mono bg-white px-2 py-1 border border-slate-200 rounded-lg text-slate-600 truncate max-w-full" title="">-</span>
                    </div>

                    <!-- Status -->
                    <div class="flex justify-between items-center py-1">
                        <span class="text-xs font-bold text-slate-400 uppercase tracking-wider">Status</span>
                        <span id="detail-karya-meta-status" class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full text-[11px] font-extrabold shadow-sm">
                            Tersertifikasi
                        </span>
                    </div>
                </div>

                <!-- Description Box -->
                <div class="mt-5 space-y-1">
                    <h4 class="text-xs font-bold text-slate-400 uppercase tracking-wider">Deskripsi</h4>
                    <div class="bg-white border border-slate-200 rounded-2xl p-4 shadow-sm">
                        <p id="detail-karya-desc" class="text-xs text-slate-600 leading-relaxed whitespace-pre-line">
                            Deskripsi...
                        </p>
                    </div>
                </div>

                <!-- License Box -->
                <div class="mt-5 space-y-1">
                    <h4 class="text-xs font-bold text-slate-400 uppercase tracking-wider">Klausul Lisensi</h4>
                    <div class="bg-blue-50/50 border border-blue-100 rounded-2xl p-4 shadow-sm">
                        <p id="detail-karya-license" class="text-xs text-slate-655 italic leading-relaxed">
                            Lisensi...
                        </p>
                    </div>
                </div>
            </div>

            <!-- Footer (Fixed) -->
            <div class="flex justify-center mt-4 pt-3 border-t border-slate-100 shrink-0">
                <button type="button" onclick="closeDetailKaryaModal()" class="px-8 py-2.5 bg-blue-600 hover:bg-blue-700 text-white font-sans font-bold text-xs rounded-xl transition duration-200 shadow-md">
                    Tutup Detail
                </button>
            </div>
        </div>
    </div>

    <!-- Purchase License Modal (Blockchain Simulation) -->
    <div id="purchase-license-modal" class="fixed inset-0 z-50 bg-slate-900/60 backdrop-blur-sm hidden items-center justify-center p-4 transition-all duration-300 opacity-0">
        <div class="bg-white rounded-3xl max-w-lg w-full overflow-hidden shadow-2xl border border-slate-100 flex flex-col transform scale-95 duration-300">
            <!-- Modal Header -->
            <div class="px-6 py-5 border-b border-slate-100 flex items-center justify-between bg-slate-50/50">
                <div class="flex items-center gap-2">
                    <span class="text-xl">💳</span>
                    <h3 class="text-base font-black text-slate-800">Beli Lisensi Komersial (Simulasi Blockchain)</h3>
                </div>
                <button type="button" onclick="closePurchaseLicenseModal()" class="text-slate-400 hover:text-slate-700 text-xl font-bold font-sans">×</button>
            </div>

            <!-- Modal Content -->
            <div class="p-6 overflow-y-auto max-h-[70vh] space-y-4" style="padding: 24px; display: flex; flex-direction: column; gap: 16px;">
                <!-- Warning / Info Alert -->
                <div class="p-3.5 bg-blue-50/75 border border-blue-100 rounded-2xl flex gap-3 text-xs text-blue-700 leading-relaxed" style="padding: 14px; gap: 12px; border-radius: 16px; border: 1px solid #dbeafe; background-color: rgba(239, 246, 255, 0.75); display: flex;">
                    <span class="text-lg shrink-0 mt-0.5">ℹ️</span>
                    <div>
                        Dengan membeli lisensi, Anda mendapatkan hak komersial penuh atas karya cipta ini secara on-chain. Royalti sebesar <strong class="text-blue-800">Rp 1.500.000 (0.05 ETH)</strong> akan langsung dikirim ke wallet pencipta.
                    </div>
                </div>

                <!-- Karya Preview Card -->
                <div class="bg-slate-50 border border-slate-200/60 rounded-2xl p-4 flex gap-3.5 items-center" style="padding: 16px; gap: 14px; border-radius: 16px; border: 1px solid #e2e8f0; background-color: #f8fafc; display: flex; align-items: center;">
                    <div class="w-14 h-14 rounded-xl overflow-hidden border border-slate-200 shadow-sm shrink-0 bg-white flex items-center justify-center" id="purchase-karya-preview-box" style="width: 56px; height: 56px; border-radius: 12px; overflow: hidden; background-color: #ffffff; display: flex; align-items: center; justify-content: center; border: 1px solid #e2e8f0;">
                        <img src="" id="purchase-karya-img" class="w-full h-full object-cover hidden">
                        <span id="purchase-karya-emoji" class="text-2xl">📦</span>
                    </div>
                    <div class="overflow-hidden flex-1" style="flex: 1; min-width: 0;">
                        <h4 class="font-black text-slate-800 text-sm truncate" id="purchase-karya-title">Judul Karya</h4>
                        <p class="text-xs text-slate-450 mt-0.5 truncate" id="purchase-karya-desc">Deskripsi karya...</p>
                        <p class="text-[10px] text-slate-400 mt-2 font-bold">
                            Kreator: <span id="purchase-karya-creator-name" class="text-slate-700 font-extrabold">Nama Kreator</span>
                        </p>
                    </div>
                </div>

                <!-- Form Inputs -->
                <form id="purchase-license-form" onsubmit="submitPurchaseLicense(event)" class="space-y-4">
                    @csrf
                    <input type="hidden" id="purchase-karya-id" name="karya_id">
                    
                    <div>
                        <label class="block text-xs font-black text-slate-500 uppercase tracking-wider mb-2">Wallet Alamat Pembeli (Anda)</label>
                        <div style="position: relative; display: flex; align-items: center; width: 100%;">
                            <input type="text" id="buyer-wallet" required class="w-full bg-slate-50 border border-slate-250 rounded-xl px-4 py-3 text-xs font-mono focus:bg-white focus:ring-2 focus:ring-blue-100 focus:border-blue-500 transition duration-150 text-slate-700" style="padding-right: 85px; width: 100%; box-sizing: border-box;" value="0x71C7656EC7ab88b098defB751B7401B5f6d8976F">
                            <div style="position: absolute; right: 12px; top: 50%; transform: translateY(-50%); font-size: 9px; font-weight: bold; background-color: rgba(226, 232, 240, 0.85); color: #64748b; padding: 4px 8px; border-radius: 6px; border: 1px solid #cbd5e1; pointer-events: none; font-family: sans-serif; line-height: 1; z-index: 10;">
                                ETHEREUM
                            </div>
                        </div>
                        <p class="text-[10px] text-slate-400 mt-1.5 leading-normal">
                            Gunakan alamat wallet simulasi di atas atau masukkan alamat wallet Ethereum Anda sendiri.
                        </p>
                    </div>

                    <!-- Blockchain Transaction Status Box -->
                    <div id="purchase-blockchain-terminal" class="bg-slate-900 text-emerald-400 font-mono text-[10px] rounded-2xl border border-slate-800 hidden space-y-1.5 shadow-inner" style="padding: 16px; border-radius: 16px; background-color: #0f172a; border: 1px solid #1e293b; color: #34d399; font-family: monospace; font-size: 10px;">
                        <div class="flex items-center justify-between text-[8px] uppercase tracking-wider text-slate-400 font-sans font-bold border-b border-slate-800 pb-1 mb-2" style="display: flex; align-items: center; justify-content: space-between; font-size: 8px; color: #94a3b8; border-bottom: 1px solid #1e293b; padding-bottom: 6px; margin-bottom: 10px; font-family: sans-serif; font-weight: bold; text-transform: uppercase; letter-spacing: 0.05em;">
                            <span>Web3 RPC Provider Console</span>
                            <span class="animate-pulse flex items-center gap-1" style="display: flex; align-items: center; gap: 4px;"><span class="w-1.5 h-1.5 rounded-full bg-emerald-500" style="width: 6px; height: 6px; border-radius: 9999px; background-color: #10b981;"></span> Connected</span>
                        </div>
                        <div id="terminal-lines" class="space-y-1"></div>
                    </div>

                    <!-- Action buttons -->
                    <div class="flex items-center gap-3 pt-3 border-t border-slate-100" id="purchase-action-buttons">
                        <button type="button" onclick="closePurchaseLicenseModal()" class="w-1/2 py-3 border border-slate-250 hover:bg-slate-50 text-slate-655 font-bold text-xs rounded-xl transition duration-200">
                            Batal
                        </button>
                        <button type="submit" class="w-1/2 py-3 bg-gradient-to-r from-blue-600 to-indigo-600 hover:from-blue-700 hover:to-indigo-700 text-white font-extrabold text-xs rounded-xl shadow-md transition duration-200 flex items-center justify-center gap-1.5">
                            Bayar & Klaim Lisensi
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- On-chain Certificate Modal (BLOCKCOPYID Digital Registry Layout) -->
    <div id="certificate-modal" class="cert-modal-backdrop hidden opacity-0">
        <div class="cert-paper transform scale-95 duration-300">
            <!-- Close button -->
            <button onclick="closeCertificateModal()" class="absolute top-5 right-5 text-slate-400 hover:text-slate-700 text-2xl font-bold font-sans z-50">×</button>
            
            <div class="cert-outer-border">
                <div class="cert-inner-border">
                    <!-- Lock Placeholder for Verified but Unminted works -->
                    <div id="cert-lock-placeholder" class="absolute inset-0 bg-slate-50/95 backdrop-blur-[1px] flex flex-col items-center justify-center p-8 text-center z-40 hidden">
                        <div class="w-16 h-16 rounded-full bg-amber-50 border border-amber-250 text-amber-600 flex items-center justify-center text-2xl mb-3 animate-pulse">
                            🔒
                        </div>
                        <h4 class="text-sm font-extrabold text-slate-800">Sertifikat Belum Diterbitkan</h4>
                        <p class="text-xs text-slate-500 mt-2 max-w-[260px] leading-relaxed">
                            Karya ini telah terverifikasi secara substantif. Silakan lakukan proses <strong>Mint Token</strong> terlebih dahulu untuk menerbitkan sertifikat hak cipta on-chain.
                        </p>
                    </div>

                    <!-- Gold corners decoration -->
                    <div class="cert-corner cert-corner-tl"></div>
                    <div class="cert-corner cert-corner-tr"></div>
                    <div class="cert-corner cert-corner-bl"></div>
                    <div class="cert-corner cert-corner-br"></div>
                    
                    <!-- Emblem Copyright/Seal Watermark -->
                    <svg class="cert-watermark" viewBox="0 0 100 100" fill="none" stroke="#aa7c11" stroke-width="0.8">
                        <circle cx="50" cy="50" r="45" stroke-dasharray="2,2"/>
                        <circle cx="50" cy="50" r="41"/>
                        <circle cx="50" cy="50" r="38"/>
                        <!-- Large Copyright 'C' in the center -->
                        <text x="50" y="58.5" font-size="26" font-family="serif" font-weight="bold" text-anchor="middle" fill="#aa7c11" fill-opacity="0.08" stroke="none">©</text>
                        <!-- Shield boundary -->
                        <path d="M50 22 C62 22, 68 25, 68 35 C68 55, 50 68, 50 68 C50 68, 32 55, 32 35 C32 25, 38 22, 50 22 Z" fill="none" stroke="#aa7c11" stroke-width="0.6"/>
                    </svg>

                    <!-- Content -->
                    <div class="cert-content">
                        <!-- Header -->
                        <div class="cert-header">
                            <!-- Gold Copyright Logo Crest representation -->
                            <svg class="cert-logo" viewBox="0 0 100 100" fill="none" stroke="#aa7c11" stroke-width="1.8">
                                <circle cx="50" cy="50" r="44"/>
                                <circle cx="50" cy="50" r="40" stroke-dasharray="2,2"/>
                                <text x="50" y="59" font-size="24" font-family="sans-serif" font-weight="bold" text-anchor="middle" fill="#aa7c11" stroke="none">©</text>
                            </svg>
                            <h5 class="cert-title-2">BLOCKCOPYID DIGITAL REGISTRY SERVICE</h5>
                            <h2 class="cert-doc-type" id="cert-doc-type">SURAT PENETAPAN HAK CIPTA DIGITAL</h2>
                            <p class="cert-doc-sub">REGISTERED ON-CHAIN SECURITIES</p>
                        </div>

                        <!-- Legal Introduction -->
                        <p class="cert-intro" id="cert-intro">
                            Berdasarkan hasil pembuktian orisinalitas berkas digital dan pencatatan kepemilikan aset pada BLOCKCOPYID decentralized ledger system, dengan ini menerangkan bahwa karya cipta di bawah ini telah terdaftar secara sah secara on-chain:
                        </p>

                        <!-- Details Table -->
                        <table class="cert-table">
                            <tr>
                                <td class="cert-label" id="cert-reg-no-label">I. Nomor & Tanggal Permohonan</td>
                                <td class="cert-separator">:</td>
                                <td class="cert-value" id="cert-reg-no">REG/BC/2026/05/...</td>
                            </tr>
                            <tr>
                                <td class="cert-label" id="cert-owner-label">II. Pemegang Hak Cipta (Pencipta)</td>
                                <td class="cert-separator">:</td>
                                <td class="cert-value">
                                    <div class="font-bold text-slate-800" id="cert-owner-name">{{ Auth::user()->name }}</div>
                                    <div class="cert-value-mono mt-1" id="cert-wallet">0x...</div>
                                </td>
                            </tr>
                            <tr id="cert-licensee-row" class="hidden">
                                <td class="cert-label" id="cert-licensee-label">III. Pemegang Lisensi Komersial</td>
                                <td class="cert-separator">:</td>
                                <td class="cert-value">
                                    <div class="font-bold text-slate-800" id="cert-licensee-name">Nama Pembeli</div>
                                    <div class="cert-value-mono mt-1" id="cert-licensee-wallet">0x...</div>
                                </td>
                            </tr>
                            <tr>
                                <td class="cert-label">IV. Jenis Ciptaan</td>
                                <td class="cert-separator">:</td>
                                <td class="cert-value font-bold text-slate-700" id="cert-type">Gambar</td>
                            </tr>
                            <tr>
                                <td class="cert-label">V. Judul Ciptaan</td>
                                <td class="cert-separator">:</td>
                                <td class="cert-value font-bold text-blue-900 italic" id="cert-title">Judul Karya</td>
                            </tr>
                            <tr>
                                <td class="cert-label">V. Sidik Jari Digital (SHA-256)</td>
                                <td class="cert-separator">:</td>
                                <td class="cert-value">
                                    <div class="cert-value-mono" id="cert-hash">SHA...</div>
                                </td>
                            </tr>
                            <tr>
                                <td class="cert-label">VI. IPFS Metadata CID</td>
                                <td class="cert-separator">:</td>
                                <td class="cert-value font-mono">
                                    <div class="cert-value-mono" id="cert-ipfs">Qm...</div>
                                </td>
                            </tr>
                            <tr>
                                <td class="cert-label">VII. Jangka Waktu Perlindungan</td>
                                <td class="cert-separator">:</td>
                                <td class="cert-value text-slate-500 italic">
                                    Berlaku secara digital terenkripsi selama karya tersimpan pada BLOCKCOPYID decentralized blockchain registry.
                                </td>
                            </tr>
                            <tr>
                                <td class="cert-label">VIII. Transaksi Hash Blockchain</td>
                                <td class="cert-separator">:</td>
                                <td class="cert-value font-mono">
                                    <div class="cert-value-mono" id="cert-tx">0x...</div>
                                </td>
                            </tr>
                        </table>

                        <!-- Footer Section -->
                        <div class="cert-footer">
                            <!-- QR Code verification link -->
                            <div class="cert-qr-container">
                                <div class="cert-qr-box">
                                    <svg class="w-16 h-16 text-slate-800" viewBox="0 0 29 29" fill="currentColor">
                                        <path d="M0 0h7v7H0zm1 1v5h5V1zm8 0h1v1H9zm1 1h1v1h-1zm-2 1h1v1H8zm3 0h1v1h-1zm-2 2h1v1H9zm2 0h1v1h-1zm-3 2h1v1H8zm15-7h7v7h-7zm1 1v5h5V1zm-9 0h1v1h-1zm2 0h1v1h-1zm-2 2h1v1h-1zm2 1h1v1h-1zm-2 2h1v1h-1zm2 0h1v1h-1zm-10 8h1v1H9zm1 1h1v1h-1zm-2 1h1v1H8zm3 0h1v1h-1zm-2 2h1v1H9zm2 0h1v1h-1zm-3 2h1v1H8zm15 7h7v7h-7zm1 1v5h5V22zm-8-7h1v1h-1zm2 0h1v1h-1zm-2 2h1v1h-1zm2 1h1v1h-1zm-2 2h1v1h-1zm2 0h1v1h-1zM0 22h7v7H0zm1 1v5h5v-5z" />
                                        <circle cx="14.5" cy="14.5" r="2" class="text-blue-650" />
                                    </svg>
                                </div>
                                <p class="cert-qr-caption">SCAN TO VERIFY</p>
                            </div>

                            <!-- Smart Contract Details Spec -->
                            <div class="cert-spec-container self-center">
                                <p class="font-bold text-slate-700">BLOCKCHAIN VERIFICATION:</p>
                                <p>Standard: Ethereum ERC-721</p>
                                <p>Contract: <span class="font-mono">0xc648...9d24</span></p>
                                <p class="italic text-[8px] mt-1 text-slate-450">Diverifikasi secara konsensus melalui smart contract desentralisasi.</p>
                            </div>

                            <!-- Signature Block -->
                            <div class="cert-sig-container">
                                <!-- Blue ink stamp seal SVG -->
                                <svg class="cert-sig-stamp" viewBox="0 0 100 100" fill="none" stroke="#2563eb" stroke-width="1">
                                    <circle cx="50" cy="50" r="42" stroke-dasharray="3,2"/>
                                    <circle cx="50" cy="50" r="38"/>
                                    <text x="50" y="44" font-size="5" font-family="sans-serif" font-weight="bold" text-anchor="middle" fill="#2563eb" fill-opacity="0.65">BLOCKCOPYID</text>
                                    <text x="50" y="52" font-size="4" font-family="sans-serif" text-anchor="middle" fill="#2563eb" fill-opacity="0.65">REGISTRY SEALS</text>
                                    <text x="50" y="60" font-size="3.5" font-family="sans-serif" font-weight="bold" text-anchor="middle" fill="#2563eb" fill-opacity="0.65">ON-CHAIN VERIFIED</text>
                                </svg>

                                <p class="cert-sig-title">
                                    BLOCKCOPYID CHAIN REGISTRY SYSTEM<br>
                                    Direktur Verifikasi Hak Cipta Digital
                                </p>
                                
                                <div class="relative pl-1 h-12 flex items-end">
                                    <!-- Dynamic Signature Image -->
                                    <img id="cert-signature-img" class="w-24 h-12 object-contain absolute -top-8 left-2 opacity-80" src="" alt="Tanda Tangan Pencipta">
                                    
                                    <!-- Fallback Blue ink stylized signature representation -->
                                    <svg id="cert-signature-fallback" class="w-24 h-8 text-blue-600 opacity-65 absolute -top-5 left-2 hidden" viewBox="0 0 100 40" fill="none" stroke="currentColor" stroke-width="1.8">
                                        <path d="M5 25 C 20 5, 35 35, 50 15 S 75 5, 95 30" stroke-linecap="round"></path>
                                        <path d="M20 20 L 80 20" stroke-linecap="round"></path>
                                    </svg>
                                    <p class="cert-sig-name" id="cert-sig-owner-name">{{ Auth::user()->name }}</p>
                                </div>
                                <p class="cert-sig-desc">Sistem Pencatatan Hak Cipta Terenkripsi</p>
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- Tutup Button at bottom -->
                <div class="flex justify-center mt-5 mb-1">
                    <button type="button" onclick="closeCertificateModal()" class="px-8 py-2.5 bg-blue-600 hover:bg-blue-700 text-white font-sans font-bold text-xs rounded-xl transition duration-200 shadow-md flex items-center gap-1.5">
                        Tutup Sertifikat
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal script -->
    <script>
        function showKaryaDetail(karya) {
            document.getElementById('detail-karya-title').textContent = karya.judul;
            
            const badge = document.getElementById('detail-karya-badge');
            const metaType = document.getElementById('detail-karya-meta-type');
            badge.textContent = karya.jenis_karya || 'Gambar';
            metaType.textContent = karya.jenis_karya || 'Gambar';

            // Tanggal Daftar formatting
            const dateObj = new Date(karya.created_at);
            const dateStr = dateObj.toLocaleDateString('id-ID', {day: 'numeric', month: 'long', year: 'numeric'}) + ', ' + dateObj.toLocaleTimeString('id-ID', {hour: '2-digit', minute: '2-digit'});
            document.getElementById('detail-karya-meta-date').textContent = dateStr;

            // Blockchain ID mapping
            const blockchainIdEl = document.getElementById('detail-karya-meta-blockchain-id');
            if (karya.status === 'Minted') {
                blockchainIdEl.textContent = karya.wallet_address || '-';
                blockchainIdEl.title = karya.wallet_address || '';
            } else {
                blockchainIdEl.textContent = 'Belum Terbit (Menunggu Minting)';
                blockchainIdEl.title = '';
            }

            // Status mapping
            const statusEl = document.getElementById('detail-karya-meta-status');
            statusEl.className = 'inline-flex items-center gap-1 px-3 py-1 rounded-full text-xs font-extrabold shadow-sm';
            if (karya.status === 'Minted') {
                statusEl.textContent = 'Tersertifikasi';
                statusEl.classList.add('bg-emerald-50', 'text-emerald-700', 'border', 'border-emerald-100');
            } else if (karya.status === 'Verified') {
                statusEl.textContent = 'Verified';
                statusEl.classList.add('bg-amber-50', 'text-amber-700', 'border', 'border-amber-100');
            } else {
                statusEl.textContent = karya.status;
                statusEl.classList.add('bg-slate-100', 'text-slate-600', 'border', 'border-slate-200');
            }

            document.getElementById('detail-karya-desc').textContent = karya.deskripsi;
            document.getElementById('detail-karya-license').textContent = karya.klausul_lisensi || 'Tidak ada klausul lisensi khusus.';

            const imgEl = document.getElementById('detail-karya-img');
            const fallbackEl = document.getElementById('detail-karya-file-fallback');

            if (karya.file_path && (karya.jenis_karya === 'Gambar' || karya.file_path.match(/\.(jpg|jpeg|png|gif|webp|svg)$/i))) {
                imgEl.src = `/storage/${karya.file_path.replace('public/', '')}`;
                imgEl.classList.remove('hidden');
                fallbackEl.classList.add('hidden');
            } else {
                imgEl.src = '';
                imgEl.classList.add('hidden');
                fallbackEl.classList.remove('hidden');
                // Adjust fallback emoji based on type
                const emojiEl = fallbackEl.querySelector('span');
                if (karya.jenis_karya === 'Musik') {
                    emojiEl.textContent = '🎵';
                    fallbackEl.querySelector('p').textContent = 'File Musik / Audio';
                } else if (karya.jenis_karya === 'Video') {
                    emojiEl.textContent = '🎬';
                    fallbackEl.querySelector('p').textContent = 'File Video / Animasi';
                } else if (karya.jenis_karya === 'Tulisan') {
                    emojiEl.textContent = '📄';
                    fallbackEl.querySelector('p').textContent = 'Berkas Dokumen / Tulisan';
                } else {
                    emojiEl.textContent = '📦';
                    fallbackEl.querySelector('p').textContent = 'Berkas Karya';
                }
            }

            const modal = document.getElementById('detail-karya-modal');
            modal.classList.remove('hidden');
            modal.classList.add('flex');
            setTimeout(() => {
                modal.classList.remove('opacity-0');
                modal.firstElementChild.classList.remove('scale-95');
            }, 50);
        }

        function closeDetailKaryaModal() {
            const modal = document.getElementById('detail-karya-modal');
            modal.classList.add('opacity-0');
            modal.firstElementChild.classList.add('scale-95');
            setTimeout(() => {
                modal.classList.remove('flex');
                modal.classList.add('hidden');
            }, 300);
        }

        function switchDashboardTab(tabName) {
            // Hide all tab content sections
            document.querySelectorAll('.tab-content-section').forEach(el => el.classList.add('hidden'));
            
            // Show the target section
            document.getElementById(`section-${tabName}`).classList.remove('hidden');

            // Reset tab button styles
            const tabMyKaryas = document.getElementById('tab-my-karyas');
            const tabMarketplace = document.getElementById('tab-marketplace');
            const tabMyLicenses = document.getElementById('tab-my-licenses');

            const activeClass = "px-4 py-2 text-xs font-black rounded-xl transition duration-200 bg-white shadow-sm border border-slate-200 text-blue-600";
            const inactiveClass = "px-4 py-2 text-xs font-extrabold rounded-xl transition duration-200 text-slate-550 hover:text-slate-700";

            tabMyKaryas.className = tabName === 'my-karyas' ? activeClass : inactiveClass;
            tabMarketplace.className = tabName === 'marketplace' ? activeClass : inactiveClass;
            tabMyLicenses.className = tabName === 'my-licenses' ? activeClass : inactiveClass;
        }

        function openPurchaseLicenseModal(karya) {
            document.getElementById('purchase-karya-id').value = karya.id;
            document.getElementById('purchase-karya-title').textContent = karya.judul;
            document.getElementById('purchase-karya-desc').textContent = karya.deskripsi;
            document.getElementById('purchase-karya-creator-name').textContent = karya.user ? karya.user.name : 'Kreator Lain';

            const imgEl = document.getElementById('purchase-karya-img');
            const emojiEl = document.getElementById('purchase-karya-emoji');

            if (karya.file_path && (karya.jenis_karya === 'Gambar' || karya.file_path.match(/\.(jpg|jpeg|png|gif|webp|svg)$/i))) {
                imgEl.src = `/storage/${karya.file_path.replace('public/', '')}`;
                imgEl.classList.remove('hidden');
                emojiEl.classList.add('hidden');
            } else {
                imgEl.src = '';
                imgEl.classList.add('hidden');
                emojiEl.classList.remove('hidden');
                if (karya.jenis_karya === 'Musik') emojiEl.textContent = '🎵';
                else if (karya.jenis_karya === 'Video') emojiEl.textContent = '🎬';
                else if (karya.jenis_karya === 'Tulisan') emojiEl.textContent = '📄';
                else emojiEl.textContent = '📦';
            }

            // Reset Terminal and buttons
            document.getElementById('purchase-blockchain-terminal').classList.add('hidden');
            document.getElementById('terminal-lines').innerHTML = '';
            document.getElementById('purchase-action-buttons').classList.remove('hidden');

            const modal = document.getElementById('purchase-license-modal');
            modal.classList.remove('hidden');
            modal.classList.add('flex');
            setTimeout(() => {
                modal.classList.remove('opacity-0');
                modal.firstElementChild.classList.remove('scale-95');
            }, 50);
        }

        function closePurchaseLicenseModal() {
            const modal = document.getElementById('purchase-license-modal');
            modal.classList.add('opacity-0');
            modal.firstElementChild.classList.add('scale-95');
            setTimeout(() => {
                modal.classList.remove('flex');
                modal.classList.add('hidden');
            }, 300);
        }

        function writeTerminalLine(text, delay = 0, isBold = false) {
            return new Promise((resolve) => {
                setTimeout(() => {
                    const terminal = document.getElementById('terminal-lines');
                    const line = document.createElement('div');
                    line.className = isBold ? 'font-bold text-white' : '';
                    line.innerHTML = `> ${text}`;
                    terminal.appendChild(line);
                    // scroll to bottom
                    terminal.parentElement.scrollTop = terminal.parentElement.scrollHeight;
                    resolve();
                }, delay);
            });
        }

        async function submitPurchaseLicense(event) {
            event.preventDefault();
            const actionButtons = document.getElementById('purchase-action-buttons');
            const terminal = document.getElementById('purchase-blockchain-terminal');
            const karyaId = document.getElementById('purchase-karya-id').value;
            const buyerWallet = document.getElementById('buyer-wallet').value;
            const token = document.querySelector('input[name="_token"]').value;

            // Hide action buttons & Show terminal
            actionButtons.classList.add('hidden');
            terminal.classList.remove('hidden');

            // Web3 RPC simulation logs
            await writeTerminalLine('Memulai inisialisasi transaksi Web3...', 300);
            await writeTerminalLine(`Menghubungkan ke wallet: ${buyerWallet}`, 400);
            await writeTerminalLine('Mengestimasi gas fee transaksi... (Gas Limit: 85,000)', 400);
            await writeTerminalLine('Gas fee terestimasi: 0.00032 ETH (Gas Price: 15 Gwei)', 300);
            await writeTerminalLine('Menunggu persetujuan tanda tangan transaksi di wallet Anda...', 500, true);
            await writeTerminalLine('Tanda tangan disetujui secara digital. Mengirim transaksi ke blockchain...', 800);
            await writeTerminalLine('Broadcasting raw transaction payload...', 400);
            await writeTerminalLine('Transaksi dimasukkan dalam Block mempool...', 300);
            
            // Send AJAX request to persist license in the database
            try {
                const response = await fetch(`/karya/${karyaId}/buy-license`, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': token
                    },
                    body: JSON.stringify({
                        wallet_address: buyerWallet
                    })
                });

                const data = await response.json();

                if (response.ok && data.success) {
                    await writeTerminalLine('Status: Transaksi Sukses! Dimasukkan ke Block #' + Math.floor(Math.random() * 100000 + 19800000), 500, true);
                    await writeTerminalLine(`Tx Hash: ${data.tx_hash}`, 300);
                    await writeTerminalLine('Royalti lisensi komersial berhasil dipindahkan ke dompet Kreator.', 300);
                    await writeTerminalLine('Mengalihkan halaman...', 800);
                    setTimeout(() => {
                        window.location.reload();
                    }, 1200);
                } else {
                    await writeTerminalLine('Kesalahan API: ' + (data.message || 'Transaksi gagal.'), 300, true);
                    actionButtons.classList.remove('hidden');
                }
            } catch (err) {
                await writeTerminalLine('Kesalahan RPC Network: ' + err.message, 300, true);
                actionButtons.classList.remove('hidden');
            }
        }

        function showOnChainCertificate(karya) {
            // Reset to Copyright Certificate layout
            document.getElementById('cert-doc-type').textContent = "SURAT PENETAPAN HAK CIPTA DIGITAL";
            document.getElementById('cert-intro').textContent = "Berdasarkan hasil pembuktian orisinalitas berkas digital dan pencatatan kepemilikan aset pada BLOCKCOPYID decentralized ledger system, dengan ini menerangkan bahwa karya cipta di bawah ini telah terdaftar secara sah secara on-chain:";
            document.getElementById('cert-reg-no-label').textContent = "I. Nomor & Tanggal Permohonan";
            document.getElementById('cert-owner-label').textContent = "II. Pemegang Hak Cipta (Pencipta)";
            document.getElementById('cert-licensee-row').classList.add('hidden');

            document.getElementById('cert-title').textContent = karya.judul;
            document.getElementById('cert-wallet').textContent = karya.wallet_address || 'Belum Terbit (Menunggu Minting)';
            document.getElementById('cert-hash').textContent = karya.file_hash;
            document.getElementById('cert-ipfs').textContent = karya.ipfs_hash || 'Belum Terbit (Menunggu Minting)';
            document.getElementById('cert-tx').textContent = karya.tx_hash || 'Belum Terbit (Menunggu Minting)';

            // Format registration no & date
            const dateObj = new Date(karya.created_at);
            const dateStr = dateObj.toLocaleDateString('id-ID', {day: 'numeric', month: 'long', year: 'numeric'});
            document.getElementById('cert-reg-no').textContent = `REG/BC/2026/05/${karya.id} - ${dateStr}`;
            
            // Update type
            document.getElementById('cert-type').textContent = karya.jenis_karya || 'Gambar';

            // Signature image update
            const certSigImg = document.getElementById('cert-signature-img');
            const certSigFallback = document.getElementById('cert-signature-fallback');
            const certSigOwnerName = document.getElementById('cert-sig-owner-name');

            // Update owner name on signature block based on creator
            if (karya.user && karya.user.name) {
                certSigOwnerName.textContent = karya.user.name;
                document.getElementById('cert-owner-name').textContent = karya.user.name;
            } else {
                certSigOwnerName.textContent = "{{ Auth::user()->name }}";
                document.getElementById('cert-owner-name').textContent = "{{ Auth::user()->name }}";
            }

            if (karya.signature_image) {
                certSigImg.src = karya.signature_image;
                certSigImg.classList.remove('hidden');
                certSigFallback.classList.add('hidden');
            } else {
                certSigImg.src = '';
                certSigImg.classList.add('hidden');
                certSigFallback.classList.remove('hidden');
            }

            // Lock placeholder if Verified
            const lockPlaceholder = document.getElementById('cert-lock-placeholder');
            if (lockPlaceholder) {
                if (karya.status === 'Verified') {
                    lockPlaceholder.classList.remove('hidden');
                } else {
                    lockPlaceholder.classList.add('hidden');
                }
            }

            const modal = document.getElementById('certificate-modal');
            modal.classList.remove('hidden');
            modal.classList.add('flex');
            setTimeout(() => {
                modal.classList.remove('opacity-0');
                modal.firstElementChild.classList.remove('scale-95');
            }, 50);
        }

        function showLicenseCertificate(license, karya) {
            // Set to License Certificate layout
            document.getElementById('cert-doc-type').textContent = "SERTIFIKAT LISENSI KOMERSIAL DIGITAL";
            document.getElementById('cert-intro').textContent = "Berdasarkan transaksi transfer hak guna komersial digital (on-chain license acquisition) pada BLOCKCOPYID decentralized ledger system, dengan ini menerangkan bahwa pemegang lisensi di bawah ini berhak atas penggunaan komersial karya cipta berikut:";
            document.getElementById('cert-reg-no-label').textContent = "I. Nomor & Tanggal Lisensi";
            document.getElementById('cert-owner-label').textContent = "II. Pencipta / Pemberi Lisensi";
            
            // Set Licensee row values and show it
            document.getElementById('cert-licensee-name').textContent = "{{ Auth::user()->name }}";
            document.getElementById('cert-licensee-wallet').textContent = "0x71C7656EC7ab88b098defB751B7401B5f6d8976F";
            document.getElementById('cert-licensee-row').classList.remove('hidden');

            document.getElementById('cert-title').textContent = karya.judul;
            document.getElementById('cert-wallet').textContent = karya.wallet_address || '0xc648439df689d24'; // fallback address if missing
            document.getElementById('cert-hash').textContent = karya.file_hash;
            document.getElementById('cert-ipfs').textContent = karya.ipfs_hash || 'QmYwAPJzv5CZ1A3m9X3V3eNCSvw8LHVj122';
            document.getElementById('cert-tx').textContent = license.tx_hash;

            // Format license no & date
            const dateObj = new Date(license.created_at);
            const dateStr = dateObj.toLocaleDateString('id-ID', {day: 'numeric', month: 'long', year: 'numeric'});
            document.getElementById('cert-reg-no').textContent = `LIC/BC/2026/05/${license.id} - ${dateStr}`;
            
            // Update type
            document.getElementById('cert-type').textContent = karya.jenis_karya || 'Gambar';

            // Signature image update
            const certSigImg = document.getElementById('cert-signature-img');
            const certSigFallback = document.getElementById('cert-signature-fallback');
            const certSigOwnerName = document.getElementById('cert-sig-owner-name');

            // Set creator name
            const creatorName = karya.user ? karya.user.name : 'Kreator Lain';
            certSigOwnerName.textContent = creatorName;
            document.getElementById('cert-owner-name').textContent = creatorName;

            if (karya.signature_image) {
                certSigImg.src = karya.signature_image;
                certSigImg.classList.remove('hidden');
                certSigFallback.classList.add('hidden');
            } else {
                certSigImg.src = '';
                certSigImg.classList.add('hidden');
                certSigFallback.classList.remove('hidden');
            }

            // Lock placeholder always hidden for bought licenses
            const lockPlaceholder = document.getElementById('cert-lock-placeholder');
            if (lockPlaceholder) {
                lockPlaceholder.classList.add('hidden');
            }

            const modal = document.getElementById('certificate-modal');
            modal.classList.remove('hidden');
            modal.classList.add('flex');
            setTimeout(() => {
                modal.classList.remove('opacity-0');
                modal.firstElementChild.classList.remove('scale-95');
            }, 50);
        }

        function closeCertificateModal() {
            const modal = document.getElementById('certificate-modal');
            modal.classList.add('opacity-0');
            modal.firstElementChild.classList.add('scale-95');
            setTimeout(() => {
                modal.classList.remove('flex');
                modal.classList.add('hidden');
            }, 300);
        }
    </script>
</x-app-layout>
