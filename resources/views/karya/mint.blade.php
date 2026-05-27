<x-app-layout>
    <div class="py-12 bg-gradient-to-br from-slate-50 via-blue-50/20 to-indigo-50/30 min-h-screen text-slate-800 relative overflow-hidden">
        <!-- Soft background blur auras -->
        <div class="absolute -top-40 -left-40 w-96 h-96 bg-blue-500/5 rounded-full blur-[100px] pointer-events-none"></div>
        <div class="absolute -bottom-40 -right-40 w-96 h-96 bg-indigo-500/5 rounded-full blur-[100px] pointer-events-none"></div>
        
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
            <!-- Header section -->
            <div class="mb-8 text-center">
                <h2 class="text-3xl font-black tracking-tight text-slate-900">
                    Sertifikasi <span class="bg-clip-text text-transparent bg-gradient-to-r from-blue-600 to-indigo-600">Blockchain</span>
                </h2>
                <p class="mt-2 text-sm text-slate-500 max-w-xl mx-auto font-medium">
                    Karya Anda telah lolos verifikasi substantif. Sekarang, terbitkan sertifikat digital secara permanen di blockchain sebagai bukti kepemilikan mutlak.
                </p>
            </div>

            <!-- Main Interactive Card -->
            <div class="bg-white border border-slate-200/80 rounded-3xl overflow-hidden shadow-md p-5 sm:p-8">
                <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                    <!-- Left column: Karya details -->
                    <div class="md:col-span-1 space-y-6">
                        <div class="p-5 bg-slate-50 rounded-2xl border border-slate-200/80 shadow-sm">
                            <h3 class="text-xs font-bold text-slate-500 uppercase tracking-wider mb-4 border-b border-slate-200 pb-2">Informasi Karya</h3>
                            <div class="space-y-4">
                                <div>
                                    <p class="text-[10px] text-slate-400 font-bold uppercase">Judul Karya</p>
                                    <p class="text-sm font-bold text-slate-700 mt-0.5">{{ $karya->judul }}</p>
                                </div>
                                <div>
                                    <p class="text-[10px] text-slate-400 font-bold uppercase">Jenis Karya</p>
                                    <p class="text-xs font-semibold text-slate-600 mt-0.5">{{ $karya->jenis_karya ?? 'Digital Art' }}</p>
                                </div>
                                <div>
                                    <p class="text-[10px] text-slate-400 font-bold uppercase">Tanda Bukti Digital (SHA-256)</p>
                                    <div class="mt-1 flex items-center gap-1.5 p-2 bg-white border border-slate-200 rounded-lg text-[10px] font-mono text-blue-600 select-all overflow-hidden break-all shadow-inner">
                                        {{ $karya->file_hash }}
                                    </div>
                                </div>
                                <div>
                                    <p class="text-[10px] text-slate-400 font-bold uppercase">Status Verifikasi</p>
                                    <span class="inline-block mt-1 px-2.5 py-0.5 rounded-full text-xs font-bold bg-blue-50 text-blue-600 border border-blue-100 shadow-sm">
                                        {{ $karya->status }}
                                    </span>
                                </div>
                            </div>
                        </div>

                        <!-- Step tracker -->
                        <div class="p-5 bg-slate-50 rounded-2xl border border-slate-200/80 shadow-sm">
                            <h3 class="text-xs font-bold text-slate-550 uppercase tracking-wider mb-4 border-b border-slate-200 pb-2">Langkah Sertifikasi</h3>
                            <div class="space-y-4">
                                <div class="flex items-center gap-3" id="step-sig-indicator">
                                    <div class="w-6 h-6 rounded-full bg-white border border-slate-200 text-[10px] font-bold text-slate-450 flex items-center justify-center shrink-0" id="step-sig-num">1</div>
                                    <p class="text-xs font-medium text-slate-550" id="step-sig-text">Tanda Tangan Ciptaan</p>
                                </div>
                                <div class="flex items-center gap-3" id="step-wallet-indicator">
                                    <div class="w-6 h-6 rounded-full bg-white border border-slate-200 text-[10px] font-bold text-slate-450 flex items-center justify-center shrink-0" id="step-wallet-num">2</div>
                                    <p class="text-xs font-medium text-slate-400" id="step-wallet-text">Hubungkan Wallet</p>
                                </div>
                                <div class="flex items-center gap-3" id="step-mint-indicator">
                                    <div class="w-6 h-6 rounded-full bg-white border border-slate-200 text-[10px] font-bold text-slate-450 flex items-center justify-center shrink-0" id="step-mint-num">3</div>
                                    <p class="text-xs font-medium text-slate-400" id="step-mint-text">Mint Token HKI</p>
                                </div>
                                <div class="flex items-center gap-3" id="step-complete-indicator">
                                    <div class="w-6 h-6 rounded-full bg-white border border-slate-200 text-[10px] font-bold text-slate-450 flex items-center justify-center shrink-0" id="step-complete-num">4</div>
                                    <p class="text-xs font-medium text-slate-400" id="step-complete-text">Selesai & On-Chain</p>
                                </div>
                            </div>
                        </div>
                    </div>
 
                    <!-- Right column: Interactive Web3 area -->
                    <div class="md:col-span-2 flex flex-col justify-between min-h-[380px] bg-slate-50 rounded-3xl p-5 sm:p-6 border border-slate-200 shadow-inner">
                        
                        <!-- Step 1: Draw Signature Pad -->
                        <div id="panel-signature" class="flex flex-col items-center justify-center py-4 text-center flex-grow">
                            <div class="w-12 h-12 rounded-xl bg-blue-50 border border-blue-100 flex items-center justify-center text-blue-600 mb-3 animate-pulse shadow-sm">
                                🖌️
                            </div>
                            <h3 class="text-base font-extrabold text-slate-800">Tanda Tangan Sertifikat Digital</h3>
                            <p class="text-xs text-slate-500 max-w-sm mt-1 mb-4 leading-relaxed">
                                Silakan gambar tanda tangan Anda di bawah ini menggunakan mouse atau layar sentuh sebagai validasi orisinalitas karya.
                            </p>
                            
                            <div class="w-full max-w-md bg-white border border-slate-300 rounded-2xl p-2 shadow-sm relative">
                                <canvas id="signature-canvas" width="400" height="150" class="w-full bg-white rounded-xl cursor-crosshair touch-none" style="height: 150px;"></canvas>
                                <button type="button" id="btn-clear-sig" class="absolute right-4 bottom-4 text-xs font-semibold text-slate-450 hover:text-slate-700 bg-slate-100 hover:bg-slate-200 px-3 py-1 rounded-lg transition">
                                    Bersihkan
                                </button>
                            </div>

                            <button type="button" id="btn-save-sig" class="mt-4 px-6 py-3 bg-gradient-to-r from-blue-600 to-indigo-600 hover:from-blue-700 hover:to-indigo-700 text-white font-bold text-xs rounded-xl transition duration-300 shadow-md shadow-blue-500/10 hover:shadow-lg hover:shadow-blue-500/20 flex items-center gap-1.5">
                                Simpan & Lanjutkan
                            </button>
                        </div>
                        
                        <!-- Default state: Connect wallet (Hidden initially) -->
                        <div id="panel-connect" class="hidden flex flex-col items-center justify-center py-8 text-center flex-grow">
                            <div class="w-16 h-16 rounded-2xl bg-gradient-to-br from-blue-500/10 to-indigo-500/10 border border-blue-100 flex items-center justify-center text-blue-600 mb-4 animate-bounce shadow-sm">
                                <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z"></path></svg>
                            </div>
                            <h3 class="text-lg font-extrabold text-slate-800">Hubungkan Web3 Wallet</h3>
                            <p class="text-xs text-slate-500 max-w-sm mt-2 mb-6 leading-relaxed">
                                Silakan hubungkan alamat Crypto Wallet (seperti MetaMask) Anda untuk menandatangani kepemilikan token HKI ini.
                            </p>
                            
                            <button type="button" id="btn-connect-wallet" class="px-6 py-3.5 bg-gradient-to-r from-blue-600 to-indigo-600 hover:from-blue-700 hover:to-indigo-700 text-white font-bold text-sm rounded-xl transition duration-300 shadow-md shadow-blue-500/10 hover:shadow-lg hover:shadow-blue-500/20 flex items-center gap-2">
                                <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.828 10.172a4 4 0 00-5.656 0l-4 4a4 4 0 105.656 5.656l1.102-1.101m-.758-4.899a4 4 0 005.656 0l4-4a4 4 0 00-5.656-5.656l-1.1 1.1"></path></svg>
                                Hubungkan Wallet Anda
                            </button>
                        </div>
 
                        <!-- State 2: Connected & Mint Form -->
                        <div id="panel-mint" class="hidden flex flex-col justify-between flex-grow">
                            <div>
                                <div class="p-3 bg-white border border-slate-200 rounded-xl flex items-center justify-between mb-4 shadow-sm">
                                    <div class="flex items-center gap-2">
                                        <span class="w-2 h-2 rounded-full bg-emerald-500 animate-pulse"></span>
                                        <p class="text-xs font-bold text-slate-600">Wallet Terhubung</p>
                                    </div>
                                    <p class="text-xs font-mono text-blue-655 bg-slate-50 px-2 py-1 rounded border border-slate-200 shadow-inner" id="display-wallet">
                                        0x...
                                    </p>
                                </div>
                                <h3 class="text-lg font-extrabold text-slate-800">Siap Melakukan Minting</h3>
                                <p class="text-xs text-slate-500 mt-2 leading-relaxed">
                                    Sistem akan merekam alamat wallet di atas sebagai pemilik sah karya ini. Kita akan mem-pin data karya ke IPFS (InterPlanetary File System) secara desentralisasi, lalu melakukan minting NFT ERC-721 ke blockchain Ethereum.
                                </p>
                            </div>
 
                            <div class="mt-6 flex flex-col items-center gap-4">
                                <button type="button" id="btn-mint-token" class="w-full py-3.5 bg-gradient-to-r from-blue-600 to-indigo-600 hover:from-blue-700 hover:to-indigo-700 text-white font-extrabold text-sm rounded-xl transition duration-300 shadow-md shadow-blue-500/10 hover:shadow-lg hover:shadow-blue-500/20 flex items-center justify-center gap-2">
                                    🚀 Minting Token HKI Sekarang
                                </button>
                                <button type="button" id="btn-disconnect" class="text-xs text-slate-400 hover:text-slate-655 font-semibold transition">
                                    Putuskan koneksi wallet
                                </button>
                            </div>
                        </div>

                        <!-- State 3: Blockchain Minting Progress (Terminal logs) -->
                        <div id="panel-progress" class="hidden flex-grow flex flex-col">
                            <h3 class="text-xs font-bold text-slate-550 uppercase tracking-wider mb-2.5 flex items-center gap-2">
                                <span class="w-1.5 h-1.5 rounded-full bg-blue-600 animate-ping"></span>
                                Blockchain RPC Terminal
                            </h3>
                            <div class="bg-slate-950 p-4 rounded-2xl border border-slate-900 font-mono text-[11px] text-emerald-400 h-[240px] overflow-y-auto space-y-1.5 shadow-inner" id="terminal-logs" style="scrollbar-width: thin; scrollbar-color: rgba(52, 211, 153, 0.2) rgba(15, 23, 42, 0.5);">
                                <!-- Logs will append dynamically here -->
                            </div>
                        </div>

                        <!-- State 4: Minting Complete Success -->
                        <div id="panel-success" class="hidden flex flex-col items-center justify-center text-center py-6 flex-grow">
                            <div class="w-16 h-16 rounded-full bg-emerald-50 border border-emerald-100 flex items-center justify-center text-emerald-600 mb-4 shadow-sm">
                                <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"></path></svg>
                            </div>
                            <h3 class="text-xl font-extrabold text-emerald-600">Minting Berhasil Selesai!</h3>
                            <p class="text-xs text-slate-500 max-w-sm mt-2 leading-relaxed">
                                Token HKI Anda telah sukses tercatat secara on-chain di Blockchain. Sertifikat digital hak cipta Anda aktif secara permanen.
                            </p>
                            
                            <div class="mt-5 w-full bg-white border border-slate-200 p-4 rounded-2xl space-y-2.5 text-left font-mono text-[10px] shadow-sm">
                                <div class="flex flex-col sm:flex-row sm:justify-between gap-1">
                                    <span class="text-slate-400 font-bold">IPFS CID:</span>
                                    <span class="text-blue-600 break-all" id="success-ipfs">Qm...</span>
                                </div>
                                <div class="flex flex-col sm:flex-row sm:justify-between gap-1 border-t border-slate-100 pt-2">
                                    <span class="text-slate-400 font-bold">Transaction Hash:</span>
                                    <span class="text-purple-600 break-all" id="success-tx">0x...</span>
                                </div>
                            </div>

                            <a href="{{ route('dashboard') }}" class="mt-6 inline-flex justify-center w-full sm:w-auto px-6 py-3 bg-gradient-to-r from-blue-600 to-indigo-600 hover:from-blue-700 hover:to-indigo-700 text-white font-bold text-xs rounded-xl shadow-md shadow-blue-500/10 hover:shadow-lg hover:shadow-blue-500/20 transition duration-200">
                                Kembali ke Dashboard
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Web3 client-side simulation logic -->
    <script>
        let walletAddress = '';
        let signatureData = '';
        const karyaId = @json($karya->id);

        const btnConnectWallet = document.getElementById('btn-connect-wallet');
        const btnDisconnect = document.getElementById('btn-disconnect');
        const btnMintToken = document.getElementById('btn-mint-token');
        const btnSaveSig = document.getElementById('btn-save-sig');
        const btnClearSig = document.getElementById('btn-clear-sig');
        
        const panelSignature = document.getElementById('panel-signature');
        const panelConnect = document.getElementById('panel-connect');
        const panelMint = document.getElementById('panel-mint');
        const panelProgress = document.getElementById('panel-progress');
        const panelSuccess = document.getElementById('panel-success');
        
        const displayWallet = document.getElementById('display-wallet');
        const terminalLogs = document.getElementById('terminal-logs');

        // Step tracker nodes
        const step1Num = document.getElementById('step-sig-num');
        const step1Text = document.getElementById('step-sig-text');

        const step2Num = document.getElementById('step-wallet-num');
        const step2Text = document.getElementById('step-wallet-text');

        const step3Num = document.getElementById('step-mint-num');
        const step3Text = document.getElementById('step-mint-text');

        const step4Num = document.getElementById('step-complete-num');
        const step4Text = document.getElementById('step-complete-text');
        
        // Set initial step 1 active style
        step1Num.className = "w-6 h-6 rounded-full bg-gradient-to-tr from-blue-600 to-indigo-600 text-white font-bold text-xs flex items-center justify-center shrink-0 shadow-md shadow-blue-500/15";
        step1Text.className = "text-xs font-bold text-blue-600";

        // Canvas Setup
        const canvas = document.getElementById('signature-canvas');
        const ctx = canvas.getContext('2d');
        let isDrawing = false;
        let hasDrawn = false;
        let lastX = 0;
        let lastY = 0;

        ctx.strokeStyle = '#1e3a8a';
        ctx.lineWidth = 3;
        ctx.lineCap = 'round';
        ctx.lineJoin = 'round';

        function getCoordinates(e) {
            const rect = canvas.getBoundingClientRect();
            const scaleX = canvas.width / rect.width;
            const scaleY = canvas.height / rect.height;
            if (e.touches && e.touches.length > 0) {
                return {
                    x: (e.touches[0].clientX - rect.left) * scaleX,
                    y: (e.touches[0].clientY - rect.top) * scaleY
                };
            }
            return {
                x: (e.clientX - rect.left) * scaleX,
                y: (e.clientY - rect.top) * scaleY
            };
        }

        function startDrawing(e) {
            isDrawing = true;
            const coords = getCoordinates(e);
            lastX = coords.x;
            lastY = coords.y;
        }

        function draw(e) {
            if (!isDrawing) return;
            e.preventDefault();
            const coords = getCoordinates(e);
            
            ctx.beginPath();
            ctx.moveTo(lastX, lastY);
            ctx.lineTo(coords.x, coords.y);
            ctx.stroke();

            lastX = coords.x;
            lastY = coords.y;
            hasDrawn = true;
        }

        function stopDrawing() {
            isDrawing = false;
        }

        canvas.addEventListener('mousedown', startDrawing);
        canvas.addEventListener('mousemove', draw);
        canvas.addEventListener('mouseup', stopDrawing);
        canvas.addEventListener('mouseleave', stopDrawing);

        canvas.addEventListener('touchstart', startDrawing);
        canvas.addEventListener('touchmove', draw);
        canvas.addEventListener('touchend', stopDrawing);

        btnClearSig.addEventListener('click', () => {
            ctx.clearRect(0, 0, canvas.width, canvas.height);
            hasDrawn = false;
        });

        btnSaveSig.addEventListener('click', () => {
            if (!hasDrawn) {
                alert('Silakan gambarkan tanda tangan Anda terlebih dahulu pada area canvas.');
                return;
            }
            signatureData = canvas.toDataURL('image/png');
            
            // Move to next step (Connect wallet)
            panelSignature.classList.add('hidden');
            panelConnect.classList.remove('hidden');

            // Mark step 1 complete
            step1Num.innerHTML = '✓';
            step1Num.className = "w-6 h-6 rounded-full bg-gradient-to-tr from-blue-600 to-indigo-600 text-white font-bold text-xs flex items-center justify-center shrink-0 shadow-md shadow-blue-500/15";
            step1Text.className = "text-xs font-bold text-blue-600";

            // Mark step 2 active
            step2Num.className = "w-6 h-6 rounded-full bg-gradient-to-tr from-blue-600 to-indigo-600 text-white font-bold text-xs flex items-center justify-center shrink-0 shadow-md shadow-blue-500/15";
            step2Text.className = "text-xs font-bold text-blue-600";
        });

        // 1. Simulate Wallet Connection
        btnConnectWallet.addEventListener('click', () => {
            btnConnectWallet.disabled = true;
            btnConnectWallet.innerHTML = `<svg class="animate-spin -ml-1 mr-3 h-4 w-4 text-white" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path></svg> Menghubungkan...`;
            
            setTimeout(() => {
                const randomHex = Array.from({length: 40}, () => Math.floor(Math.random()*16).toString(16)).join('');
                walletAddress = '0x' + randomHex;
                
                displayWallet.textContent = walletAddress.substring(0, 8) + '...' + walletAddress.substring(34);
                displayWallet.title = walletAddress;

                panelConnect.classList.add('hidden');
                panelMint.classList.remove('hidden');

                // Mark step 2 complete
                step2Num.innerHTML = '✓';
                step2Num.className = "w-6 h-6 rounded-full bg-gradient-to-tr from-blue-600 to-indigo-600 text-white font-bold text-xs flex items-center justify-center shrink-0 shadow-md shadow-blue-500/15";
                step2Text.className = "text-xs font-bold text-blue-600";
                
                // Mark step 3 active
                step3Num.className = "w-6 h-6 rounded-full bg-gradient-to-tr from-blue-600 to-indigo-600 text-white font-bold text-xs flex items-center justify-center shrink-0 shadow-md shadow-blue-500/15";
                step3Text.className = "text-xs font-bold text-blue-600";
            }, 1000);
        });

        // 2. Disconnect Wallet
        btnDisconnect.addEventListener('click', () => {
            walletAddress = '';
            panelMint.classList.add('hidden');
            panelConnect.classList.remove('hidden');

            btnConnectWallet.disabled = false;
            btnConnectWallet.innerHTML = `<svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.828 10.172a4 4 0 00-5.656 0l-4 4a4 4 0 105.656 5.656l1.102-1.101m-.758-4.899a4 4 0 005.656 0l4-4a4 4 0 00-5.656-5.656l-1.1 1.1"></path></svg> Hubungkan Wallet Anda`;

            step2Num.innerHTML = '2';
            step2Num.className = "w-6 h-6 rounded-full bg-white border border-slate-200 text-[10px] font-bold text-slate-455 flex items-center justify-center shrink-0";
            step2Text.className = "text-xs font-medium text-slate-400";
            
            step3Num.className = "w-6 h-6 rounded-full bg-white border border-slate-200 text-[10px] font-bold text-slate-455 flex items-center justify-center shrink-0";
            step3Text.className = "text-xs font-medium text-slate-400";
        });

        // 3. Initiate Blockchain Minting Sequence
        btnMintToken.addEventListener('click', async () => {
            panelMint.classList.add('hidden');
            panelProgress.classList.remove('hidden');

            const logs = [
                { text: `[SYSTEM] Menginisiasi proses blockchain untuk Karya ID: ${karyaId}...`, delay: 200 },
                { text: `[SYS-RPC] Menghubungkan ke Node Ethereum RPC Mainnet (Geth v1.13.5)...`, delay: 800 },
                { text: `[SYS-RPC] Berhasil terhubung. Blok saat ini: #19824391. Latency: 24ms.`, delay: 1300 },
                { text: `[IPFS-CLIENT] Menyiapkan payload metadata HKI (JSON format)...`, delay: 1800 },
                { text: `[IPFS-CLIENT] Mengunggah data & sertifikat digital bukti SHA-256 ke cluster IPFS...`, delay: 2450 },
                { text: `[IPFS-CLIENT] Pinned Berhasil! IPFS CID diperoleh dari daemon.`, delay: 3500, updateIpfs: true },
                { text: `[WEB3-CONTRACT] Menyiapkan parameter ERC-721 Smart Contract:`, delay: 3900 },
                { text: `[WEB3-CONTRACT]   -> TokenURI: ipfs://[CID]`, delay: 4100 },
                { text: `[WEB3-CONTRACT]   -> Owner: ${walletAddress}`, delay: 4300 },
                { text: `[WEB3-CONTRACT] Mengirimkan transaksi mint() ke smart contract HKI (0xc648...9d24)...`, delay: 4800 },
                { text: `[METAMASK] Meminta tanda tangan transaksi dari user...`, delay: 5200 },
                { text: `[METAMASK] User menyetujui transaksi! Membayar biaya gas (0.00382 ETH)...`, delay: 6500 },
                { text: `[SYS-MINT] Transaksi dikirimkan ke mempool. Menunggu penambang memvalidasi blok...`, delay: 7200 },
                { text: `[SYS-MINT] Menambang transaksi... (1/12 Block Confirmations)`, delay: 8500 },
                { text: `[SYS-MINT] Sukses! Transaksi dimasukkan ke Blok #19824392.`, delay: 9200, submitDb: true }
            ];

            let ipfsCidMock = '';

            for (const log of logs) {
                await new Promise(resolve => setTimeout(resolve, log.delay - (logs[logs.indexOf(log) - 1]?.delay || 0)));
                
                let textToPrint = log.text;
                
                if (log.updateIpfs) {
                    ipfsCidMock = 'Qm' + Array.from({length: 44}, () => "123456789ABCDEFGHJKLMNPQRSTUVWXYZabcdefghijkmnopqrstuvwxyz"[Math.floor(Math.random()*58)]).join('');
                    textToPrint = `[IPFS-CLIENT] Pinned Berhasil! IPFS CID: ipfs://${ipfsCidMock}`;
                }

                const line = document.createElement('div');
                line.className = 'py-0.5 leading-relaxed';
                if (textToPrint.includes('[SYSTEM]') || textToPrint.includes('[SYS-MINT]')) {
                    line.className += ' text-blue-400';
                } else if (textToPrint.includes('[IPFS-CLIENT]')) {
                    line.className += ' text-cyan-400';
                } else if (textToPrint.includes('[METAMASK]')) {
                    line.className += ' text-yellow-400 font-bold';
                }
                line.textContent = textToPrint;
                terminalLogs.appendChild(line);
                terminalLogs.scrollTop = terminalLogs.scrollHeight;

                if (log.submitDb) {
                    try {
                        const response = await fetch(`/karya/${karyaId}/mint`, {
                            method: 'POST',
                            headers: {
                                'Content-Type': 'application/json',
                                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                            },
                            body: JSON.stringify({
                                wallet_address: walletAddress,
                                signature_image: signatureData
                            })
                        });

                        const data = await response.json();
                        
                        if (data.success) {
                            document.getElementById('success-ipfs').textContent = data.ipfs_hash;
                            document.getElementById('success-tx').textContent = data.tx_hash;

                            // Mark step 3 complete
                            step3Num.innerHTML = '✓';
                            step3Num.className = "w-6 h-6 rounded-full bg-gradient-to-tr from-blue-600 to-indigo-600 text-white font-bold text-xs flex items-center justify-center shrink-0 shadow-md shadow-blue-500/15";
                            step3Text.className = "text-xs font-bold text-blue-600";

                            // Mark step 4 complete
                            step4Num.innerHTML = '✓';
                            step4Num.className = "w-6 h-6 rounded-full bg-emerald-600 text-white font-bold text-xs flex items-center justify-center shrink-0 shadow-[0_4px_10px_rgba(16,185,129,0.25)]";
                            step4Text.className = "text-xs font-bold text-emerald-600";

                            setTimeout(() => {
                                panelProgress.classList.add('hidden');
                                panelSuccess.classList.remove('hidden');
                            }, 1200);

                        } else {
                            throw new Error(data.error || 'Terjadi kesalahan sistem.');
                        }
                    } catch (error) {
                        const errorLine = document.createElement('div');
                        errorLine.className = 'text-rose-500 font-bold py-1';
                        errorLine.textContent = `[ERROR-MINT] Gagal menyimpan data ke database: ${error.message}`;
                        terminalLogs.appendChild(errorLine);
                        terminalLogs.scrollTop = terminalLogs.scrollHeight;
                    }
                }
            }
        });
    </script>
</x-app-layout>
