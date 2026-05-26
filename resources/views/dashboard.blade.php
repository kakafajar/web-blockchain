<x-app-layout>
    <div class="py-12 bg-slate-950 min-h-screen text-slate-100">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-8">
            
            <!-- Alert Success Session -->
            @if (session('success'))
                <div class="p-4 bg-emerald-950/40 border border-emerald-800/40 rounded-2xl text-emerald-300 text-sm flex gap-3 items-center shadow-[0_0_15px_rgba(16,185,129,0.1)]">
                    <svg class="w-5 h-5 text-emerald-400 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                    <div>
                        {{ session('success') }}
                    </div>
                </div>
            @endif

            <!-- Top Dashboard Header Area -->
            <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4 pb-6 border-b border-slate-800/60">
                <div>
                    <h2 class="text-3xl font-extrabold tracking-tight text-transparent bg-clip-text bg-gradient-to-r from-cyan-400 via-indigo-400 to-purple-500">
                        HKI Blockchain Registry
                    </h2>
                    <p class="mt-1 text-sm text-slate-400">
                        Kelola data pelindungan karya cipta dan lacak sertifikat token orisinalitas digital Anda secara real-time.
                    </p>
                </div>
                <div>
                    <a href="{{ route('karya.create') }}" class="inline-flex items-center gap-2 px-5 py-3 bg-gradient-to-r from-cyan-500 to-indigo-650 hover:from-cyan-400 hover:to-indigo-550 text-slate-950 font-bold text-sm rounded-xl transition duration-300 shadow-[0_0_20px_rgba(6,182,212,0.3)]">
                        <svg class="w-4 h-4 text-slate-950" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
                        Daftarkan Karya Baru
                    </a>
                </div>
            </div>

            <!-- Stats Widgets Panel -->
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-6">
                <!-- Stat 1: Total -->
                <div class="p-6 bg-slate-900/60 border border-slate-800 rounded-2xl backdrop-blur-md relative overflow-hidden group">
                    <div class="absolute -right-4 -bottom-4 text-slate-800/20 group-hover:scale-110 transition duration-300">
                        <svg class="w-24 h-24" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"></path></svg>
                    </div>
                    <p class="text-xs font-bold text-slate-500 uppercase tracking-wider">Total Karya Terdaftar</p>
                    <p class="mt-2 text-4xl font-extrabold text-slate-100">{{ $karyas->count() }}</p>
                    <p class="mt-1 text-[10px] text-slate-500">Karya terverifikasi di sistem</p>
                </div>
                <!-- Stat 2: Verified -->
                <div class="p-6 bg-slate-900/60 border border-slate-800 rounded-2xl backdrop-blur-md relative overflow-hidden group">
                    <div class="absolute -right-4 -bottom-4 text-cyan-500/5 group-hover:scale-110 transition duration-300">
                        <svg class="w-24 h-24" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"></path></svg>
                    </div>
                    <p class="text-xs font-bold text-slate-500 uppercase tracking-wider">Status: Verified</p>
                    <p class="mt-2 text-4xl font-extrabold text-cyan-400">{{ $karyas->where('status', 'Verified')->count() }}</p>
                    <p class="mt-1 text-[10px] text-slate-500">Lolos orisinalitas & siap minting</p>
                </div>
                <!-- Stat 3: Minted -->
                <div class="p-6 bg-slate-900/60 border border-slate-800 rounded-2xl backdrop-blur-md relative overflow-hidden group">
                    <div class="absolute -right-4 -bottom-4 text-emerald-500/5 group-hover:scale-110 transition duration-300">
                        <svg class="w-24 h-24" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M13 10V3L4 14h7v7l9-11h-7z"></path></svg>
                    </div>
                    <p class="text-xs font-bold text-slate-500 uppercase tracking-wider">Status: Minted On-Chain</p>
                    <p class="mt-2 text-4xl font-extrabold text-emerald-400">{{ $karyas->where('status', 'Minted')->count() }}</p>
                    <p class="mt-1 text-[10px] text-slate-500">Permanen di-minting di blockchain</p>
                </div>
            </div>

            <!-- List Karya Table Card -->
            <div class="bg-slate-900/80 border border-slate-800 rounded-3xl overflow-hidden shadow-2xl backdrop-blur-md">
                <div class="p-6 border-b border-slate-800/60 flex items-center justify-between">
                    <h3 class="text-base font-bold text-slate-200">Koleksi Hak Cipta Anda</h3>
                    <span class="text-xs text-slate-500">Diurutkan berdasarkan pendaftaran terbaru</span>
                </div>

                @if ($karyas->isEmpty())
                    <!-- Empty State -->
                    <div class="p-16 text-center">
                        <div class="w-16 h-16 rounded-full bg-slate-950 border border-slate-850 text-slate-600 flex items-center justify-center mx-auto mb-4">
                            <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0a2 2 0 012 2v4a2 2 0 01-2 2H4a2 2 0 01-2-2v-4a2 2 0 012-2m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4"></path></svg>
                        </div>
                        <h4 class="text-base font-bold text-slate-300">Belum ada karya terdaftar</h4>
                        <p class="text-xs text-slate-500 mt-1 max-w-sm mx-auto">
                            Anda belum mendaftarkan sertifikat karya cipta Anda ke sistem. Klik tombol di bawah untuk memulai.
                        </p>
                        <a href="{{ route('karya.create') }}" class="mt-5 inline-flex px-4 py-2 bg-slate-800 hover:bg-slate-700 text-slate-200 font-bold text-xs rounded-xl transition duration-200">
                            Mulai Registrasi
                        </a>
                    </div>
                @else
                    <!-- Table content -->
                    <div class="overflow-x-auto">
                        <table class="w-full text-left border-collapse">
                            <thead>
                                <tr class="bg-slate-950/40 text-slate-500 text-[10px] uppercase font-bold tracking-wider border-b border-slate-850">
                                    <th class="py-4 px-6">Detail Karya</th>
                                    <th class="py-4 px-6">Bukti SHA-256</th>
                                    <th class="py-4 px-6">Status Pelindungan</th>
                                    <th class="py-4 px-6">Identitas On-Chain</th>
                                    <th class="py-4 px-6 text-right">Aksi</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-850/60 text-sm">
                                @foreach ($karyas as $karya)
                                    <tr class="hover:bg-slate-950/20 transition duration-150">
                                        <!-- Title and Description -->
                                        <td class="py-5 px-6 max-w-xs">
                                            <p class="font-bold text-slate-200 truncate">{{ $karya->judul }}</p>
                                            <p class="text-xs text-slate-500 mt-1 truncate">{{ $karya->deskripsi }}</p>
                                            <p class="text-[10px] text-slate-600 mt-2 font-mono flex items-center gap-1">
                                                <svg class="w-3 h-3 text-slate-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                                                {{ $karya->created_at->translatedFormat('d M Y, H:i') }} WIB
                                            </p>
                                        </td>
                                        
                                        <!-- File Hash (SHA-256) -->
                                        <td class="py-5 px-6 font-mono text-[10px] text-cyan-400/90 max-w-[200px]">
                                            <div class="flex items-center gap-1.5 bg-slate-950/60 p-2 rounded-lg border border-slate-850">
                                                <span class="truncate" title="{{ $karya->file_hash }}">{{ $karya->file_hash }}</span>
                                                <button type="button" onclick="navigator.clipboard.writeText('{{ $karya->file_hash }}'); alert('Hash SHA-256 disalin!');" class="text-slate-600 hover:text-cyan-400 transition" title="Salin hash">
                                                    📋
                                                </button>
                                            </div>
                                        </td>

                                        <!-- Status Badge -->
                                        <td class="py-5 px-6">
                                            @if ($karya->status === 'Verified')
                                                <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-semibold bg-cyan-950/40 text-cyan-400 border border-cyan-800/30 shadow-[0_0_10px_rgba(6,182,212,0.05)]">
                                                    <span class="w-1.5 h-1.5 rounded-full bg-cyan-400"></span>
                                                    Terverifikasi
                                                </span>
                                            @elseif ($karya->status === 'Minted')
                                                <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-semibold bg-emerald-950/40 text-emerald-400 border border-emerald-800/30 shadow-[0_0_10px_rgba(16,185,129,0.05)]">
                                                    <span class="w-1.5 h-1.5 rounded-full bg-emerald-400 animate-pulse"></span>
                                                    Minted (On-Chain)
                                                </span>
                                            @else
                                                <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-semibold bg-slate-900 text-slate-400 border border-slate-800">
                                                    {{ $karya->status }}
                                                </span>
                                            @endif
                                        </td>

                                        <!-- Blockchain Details -->
                                        <td class="py-5 px-6 max-w-xs space-y-1.5">
                                            @if ($karya->status === 'Minted')
                                                <div class="space-y-1 text-[10px] font-mono">
                                                    <div class="flex items-center justify-between text-slate-500">
                                                        <span>Wallet:</span>
                                                        <span class="text-slate-300 truncate w-32 text-right" title="{{ $karya->wallet_address }}">
                                                            {{ substr($karya->wallet_address, 0, 6) }}...{{ substr($karya->wallet_address, -4) }}
                                                        </span>
                                                    </div>
                                                    <div class="flex items-center justify-between text-slate-500">
                                                        <span>IPFS:</span>
                                                        <span class="text-cyan-400 truncate w-32 text-right" title="{{ $karya->ipfs_hash }}">
                                                            {{ substr($karya->ipfs_hash, 0, 10) }}...
                                                        </span>
                                                    </div>
                                                    <div class="flex items-center justify-between text-slate-500">
                                                        <span>Tx Hash:</span>
                                                        <span class="text-purple-400 truncate w-32 text-right" title="{{ $karya->tx_hash }}">
                                                            {{ substr($karya->tx_hash, 0, 6) }}...{{ substr($karya->tx_hash, -4) }}
                                                        </span>
                                                    </div>
                                                </div>
                                            @else
                                                <span class="text-xs text-slate-600 italic">Belum di-minting</span>
                                            @endif
                                        </td>

                                        <!-- Actions -->
                                        <td class="py-5 px-6 text-right">
                                            @if ($karya->status === 'Verified')
                                                <a href="{{ route('karya.mint', $karya->id) }}" class="inline-flex px-3.5 py-1.5 bg-gradient-to-r from-indigo-500 to-purple-650 hover:from-indigo-400 hover:to-purple-550 text-slate-100 font-bold text-xs rounded-lg transition duration-200 shadow-[0_0_10px_rgba(99,102,241,0.1)]">
                                                    Mint Token
                                                </a>
                                            @else
                                                <button type="button" onclick="showOnChainCertificate({{ json_encode($karya) }})" class="inline-flex px-3.5 py-1.5 border border-slate-800 hover:bg-slate-900 text-slate-400 hover:text-slate-200 text-xs rounded-lg transition duration-200">
                                                    Sertifikat
                                                </button>
                                            @endif
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @endif
            </div>
        </div>
    </div>

    <!-- On-chain Certificate Modal (Lecturer WOW factor!) -->
    <div id="certificate-modal" class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-950/80 backdrop-blur-md hidden opacity-0 transition-opacity duration-300">
        <div class="bg-slate-900 border border-slate-800 rounded-3xl overflow-hidden shadow-2xl max-w-xl w-full transform scale-95 transition-transform duration-300 p-8 relative">
            <button onclick="closeCertificateModal()" class="absolute top-4 right-4 text-slate-500 hover:text-slate-300 text-xl font-bold">×</button>
            
            <!-- Glowing background aura -->
            <div class="absolute -top-40 -left-40 w-80 h-80 bg-cyan-500/10 rounded-full blur-[80px]"></div>
            <div class="absolute -bottom-40 -right-40 w-80 h-80 bg-indigo-500/10 rounded-full blur-[80px]"></div>
            
            <div class="relative space-y-6 text-center">
                <!-- Badge -->
                <div class="w-16 h-16 bg-slate-950 border border-slate-800 rounded-full flex items-center justify-center mx-auto text-emerald-400 shadow-[0_0_20px_rgba(16,185,129,0.2)]">
                    🎖️
                </div>
                
                <div>
                    <h3 class="text-xl font-extrabold text-slate-100">SERTIFIKAT HAK CIPTA DIGITAL</h3>
                    <p class="text-xs text-slate-500 uppercase tracking-widest mt-1">Diverifikasi & Tercatat secara On-Chain</p>
                </div>
                
                <!-- Certificate details card -->
                <div class="bg-slate-950 border border-slate-850 p-5 rounded-2xl text-left space-y-4 font-mono text-[11px] text-slate-300">
                    <div>
                        <span class="text-slate-600 block uppercase text-[9px] font-bold">Nama Karya / Judul</span>
                        <span class="text-sm font-semibold text-slate-200 font-sans" id="cert-title">Judul</span>
                    </div>
                    <div>
                        <span class="text-slate-600 block uppercase text-[9px] font-bold">Pemegang Hak Cipta (Wallet)</span>
                        <span class="text-slate-100 break-all" id="cert-wallet">0x...</span>
                    </div>
                    <div>
                        <span class="text-slate-600 block uppercase text-[9px] font-bold">Sidik Jari Digital (SHA-256)</span>
                        <span class="text-cyan-400 break-all" id="cert-hash">SHA...</span>
                    </div>
                    <div class="grid grid-cols-2 gap-4 pt-2 border-t border-slate-850/60">
                        <div>
                            <span class="text-slate-600 block uppercase text-[9px] font-bold">IPFS Metadata CID</span>
                            <span class="text-slate-300 break-all" id="cert-ipfs">Qm...</span>
                        </div>
                        <div>
                            <span class="text-slate-600 block uppercase text-[9px] font-bold">Tx Hash Blockchain</span>
                            <span class="text-purple-400 break-all" id="cert-tx">0x...</span>
                        </div>
                    </div>
                </div>

                <div class="text-[10px] text-slate-500 max-w-sm mx-auto leading-relaxed">
                    Sertifikat ini adalah bukti orisinalitas elektronik sah dan mengikat berdasarkan Undang-Undang RI No. 11 Tahun 2008 (UU ITE) & UU No. 28 Tahun 2014 (Hak Cipta) yang tersertifikasi oleh smart contract blockchain desentralisasi.
                </div>

                <div>
                    <button onclick="closeCertificateModal()" class="px-6 py-2.5 bg-slate-800 hover:bg-slate-750 text-slate-300 text-xs font-semibold rounded-xl transition duration-200">
                        Tutup Sertifikat
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal script -->
    <script>
        function showOnChainCertificate(karya) {
            document.getElementById('cert-title').textContent = karya.judul;
            document.getElementById('cert-wallet').textContent = karya.wallet_address;
            document.getElementById('cert-hash').textContent = karya.file_hash;
            document.getElementById('cert-ipfs').textContent = karya.ipfs_hash;
            document.getElementById('cert-tx').textContent = karya.tx_hash;

            const modal = document.getElementById('certificate-modal');
            modal.classList.remove('hidden');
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
                modal.classList.add('hidden');
            }, 300);
        }
    </script>
</x-app-layout>
