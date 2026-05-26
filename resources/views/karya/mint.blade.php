<x-app-layout>
    <div class="py-12 bg-slate-950 min-h-screen text-slate-100">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <!-- Header section with glowing title -->
            <div class="mb-8 text-center">
                <span class="px-3 py-1 text-xs font-semibold tracking-wider text-indigo-400 uppercase bg-indigo-950/50 border border-indigo-850 rounded-full shadow-[0_0_15px_rgba(99,102,241,0.2)]">
                    Fase 2: Sertifikasi Blockchain
                </span>
                <h2 class="mt-4 text-3xl font-extrabold tracking-tight text-transparent bg-clip-text bg-gradient-to-r from-cyan-400 via-indigo-400 to-purple-500">
                    Minting Token HKI ke Blockchain
                </h2>
                <p class="mt-2 text-sm text-slate-400 max-w-xl mx-auto">
                    Karya Anda telah lolos verifikasi substantif. Sekarang, cetak sertifikat orisinalitas digital Anda secara permanen di blockchain sebagai bukti kepemilikan yang sah.
                </p>
            </div>

            <!-- Main Interactive Card -->
            <div class="bg-slate-900/80 border border-slate-800 rounded-3xl overflow-hidden shadow-2xl backdrop-blur-md p-8">
                <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                    <!-- Left column: Karya details -->
                    <div class="md:col-span-1 space-y-6">
                        <div class="p-4 bg-slate-950/60 rounded-2xl border border-slate-800/80">
                            <h3 class="text-xs font-bold text-slate-500 uppercase tracking-wider mb-3">Informasi Karya</h3>
                            <div class="space-y-4">
                                <div>
                                    <p class="text-[10px] text-slate-500 font-bold uppercase">Judul Karya</p>
                                    <p class="text-sm font-semibold text-slate-200">{{ $karya->judul }}</p>
                                </div>
                                <div>
                                    <p class="text-[10px] text-slate-500 font-bold uppercase">Deskripsi</p>
                                    <p class="text-xs text-slate-400 line-clamp-3">{{ $karya->deskripsi }}</p>
                                </div>
                                <div>
                                    <p class="text-[10px] text-slate-500 font-bold uppercase">Tanda Bukti Digital (SHA-256)</p>
                                    <div class="mt-1 flex items-center gap-1.5 p-2 bg-slate-900 border border-slate-850 rounded-lg text-[10px] font-mono text-cyan-400 select-all overflow-hidden break-all">
                                        {{ $karya->file_hash }}
                                    </div>
                                </div>
                                <div>
                                    <p class="text-[10px] text-slate-500 font-bold uppercase">Status Awal</p>
                                    <span class="inline-block mt-1 px-2.5 py-0.5 rounded-full text-xs font-semibold bg-cyan-950/40 text-cyan-400 border border-cyan-800/30">
                                        {{ $karya->status }}
                                    </span>
                                </div>
                            </div>
                        </div>

                        <!-- Step tracker -->
                        <div class="p-4 bg-slate-950/40 rounded-2xl border border-slate-850">
                            <h3 class="text-xs font-bold text-slate-500 uppercase tracking-wider mb-4">Langkah Sertifikasi</h3>
                            <div class="space-y-4">
                                <div class="flex items-center gap-3" id="step-wallet-indicator">
                                    <div class="w-6 h-6 rounded-full bg-slate-900 border border-slate-800 text-[10px] font-bold text-slate-400 flex items-center justify-center shrink-0" id="step-wallet-num">1</div>
                                    <p class="text-xs text-slate-400" id="step-wallet-text">Hubungkan Wallet</p>
                                </div>
                                <div class="flex items-center gap-3" id="step-mint-indicator">
                                    <div class="w-6 h-6 rounded-full bg-slate-900 border border-slate-800 text-[10px] font-bold text-slate-400 flex items-center justify-center shrink-0" id="step-mint-num">2</div>
                                    <p class="text-xs text-slate-500" id="step-mint-text">Mint Token HKI</p>
                                </div>
                                <div class="flex items-center gap-3" id="step-complete-indicator">
                                    <div class="w-6 h-6 rounded-full bg-slate-900 border border-slate-800 text-[10px] font-bold text-slate-400 flex items-center justify-center shrink-0" id="step-complete-num">3</div>
                                    <p class="text-xs text-slate-500" id="step-complete-text">Selesai & On-Chain</p>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Right column: Interactive Web3 area -->
                    <div class="md:col-span-2 flex flex-col justify-between min-h-[350px] bg-slate-950/40 rounded-3xl p-6 border border-slate-800/80">
                        <!-- Default state: Connect wallet -->
                        <div id="panel-connect" class="flex flex-col items-center justify-center py-8 text-center flex-grow">
                            <div class="w-16 h-16 rounded-2xl bg-indigo-950/40 border border-indigo-850 flex items-center justify-center text-cyan-400 mb-4 animate-bounce">
                                <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z"></path></svg>
                            </div>
                            <h3 class="text-lg font-bold text-slate-100">Hubungkan Web3 Wallet</h3>
                            <p class="text-xs text-slate-400 max-w-sm mt-2 mb-6">
                                Silakan hubungkan alamat Crypto Wallet (seperti MetaMask) Anda untuk menandatangani kepemilikan token HKI ini.
                            </p>
                            
                            <button type="button" id="btn-connect-wallet" class="px-6 py-3 bg-gradient-to-r from-cyan-500 to-indigo-600 hover:from-cyan-400 hover:to-indigo-500 text-slate-950 font-bold text-sm rounded-xl transition duration-300 shadow-[0_0_20px_rgba(6,182,212,0.2)] flex items-center gap-2">
                                <svg class="w-4 h-4 text-slate-950" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.828 10.172a4 4 0 00-5.656 0l-4 4a4 4 0 105.656 5.656l1.102-1.101m-.758-4.899a4 4 0 005.656 0l4-4a4 4 0 00-5.656-5.656l-1.1 1.1"></path></svg>
                                Hubungkan Wallet Anda
                            </button>
                        </div>

                        <!-- State 2: Connected & Mint Form -->
                        <div id="panel-mint" class="hidden flex flex-col justify-between flex-grow">
                            <div>
                                <div class="p-3 bg-slate-900 border border-slate-800 rounded-xl flex items-center justify-between mb-4">
                                    <div class="flex items-center gap-2">
                                        <div class="w-2.5 h-2.5 rounded-full bg-emerald-500 animate-pulse"></div>
                                        <p class="text-xs font-semibold text-slate-300">Wallet Terhubung</p>
                                    </div>
                                    <p class="text-xs font-mono text-cyan-400 bg-slate-950 px-2 py-1 rounded border border-slate-850" id="display-wallet">
                                        0x...
                                    </p>
                                </div>
                                <h3 class="text-lg font-bold text-slate-100">Siap Melakukan Minting</h3>
                                <p class="text-xs text-slate-400 mt-1.5 leading-relaxed">
                                    Sistem akan merekam alamat wallet di atas sebagai pemilik sah karya ini. Kita akan mem-pin data karya ke IPFS (InterPlanetary File System) secara desentralisasi, lalu melakukan minting NFT ERC-721 ke blockchain.
                                </p>
                            </div>

                            <div class="mt-6 flex flex-col items-center gap-4">
                                <button type="button" id="btn-mint-token" class="w-full py-3.5 bg-gradient-to-r from-indigo-500 to-purple-600 hover:from-indigo-400 hover:to-purple-500 text-slate-100 font-bold text-sm rounded-xl transition duration-300 shadow-[0_0_20px_rgba(99,102,241,0.2)] flex items-center justify-center gap-2">
                                    🚀 Minting Token HKI Sekarang
                                </button>
                                <button type="button" id="btn-disconnect" class="text-xs text-slate-500 hover:text-slate-400">
                                    Putuskan koneksi wallet
                                </button>
                            </div>
                        </div>

                        <!-- State 3: Blockchain Minting Progress (Terminal logs) -->
                        <div id="panel-progress" class="hidden flex-grow flex flex-col">
                            <h3 class="text-xs font-bold text-slate-500 uppercase tracking-wider mb-2 flex items-center gap-2">
                                <span class="w-1.5 h-1.5 rounded-full bg-indigo-500 animate-ping"></span>
                                Blockchain RPC Terminal
                            </h3>
                            <div class="bg-slate-950 p-4 rounded-2xl border border-slate-800/80 font-mono text-xs text-emerald-400/90 h-[220px] overflow-y-auto space-y-1.5 scrollbar-thin scrollbar-thumb-slate-800" id="terminal-logs">
                                <!-- Logs will append dynamically here -->
                            </div>
                        </div>

                        <!-- State 4: Minting Complete Success -->
                        <div id="panel-success" class="hidden flex flex-col items-center justify-center text-center py-6 flex-grow">
                            <div class="w-16 h-16 rounded-full bg-emerald-950/40 border border-emerald-850 flex items-center justify-center text-emerald-400 mb-4 shadow-[0_0_25px_rgba(16,185,129,0.3)]">
                                <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"></path></svg>
                            </div>
                            <h3 class="text-lg font-bold text-emerald-400">Minting Berhasil Selesai!</h3>
                            <p class="text-xs text-slate-400 max-w-sm mt-2">
                                Token HKI Anda telah sukses tercatat secara on-chain di Blockchain. Sertifikat digital hak cipta Anda aktif secara permanen.
                            </p>
                            
                            <div class="mt-5 w-full bg-slate-950 border border-slate-850 p-3 rounded-xl space-y-2 text-left font-mono text-[10px]">
                                <div class="flex justify-between">
                                    <span class="text-slate-500">IPFS CID:</span>
                                    <span class="text-cyan-400" id="success-ipfs">Qm...</span>
                                </div>
                                <div class="flex justify-between">
                                    <span class="text-slate-500">Transaction Hash:</span>
                                    <span class="text-purple-400 truncate w-40 text-right" id="success-tx">0x...</span>
                                </div>
                            </div>

                            <a href="{{ route('dashboard') }}" class="mt-6 px-6 py-2.5 bg-slate-100 hover:bg-white text-slate-950 font-bold text-xs rounded-xl transition duration-200">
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
        const karyaId = @json($karya->id);

        const btnConnectWallet = document.getElementById('btn-connect-wallet');
        const btnDisconnect = document.getElementById('btn-disconnect');
        const btnMintToken = document.getElementById('btn-mint-token');
        
        const panelConnect = document.getElementById('panel-connect');
        const panelMint = document.getElementById('panel-mint');
        const panelProgress = document.getElementById('panel-progress');
        const panelSuccess = document.getElementById('panel-success');
        
        const displayWallet = document.getElementById('display-wallet');
        const terminalLogs = document.getElementById('terminal-logs');

        // Step tracker nodes
        const step1Indicator = document.getElementById('step-wallet-indicator');
        const step1Num = document.getElementById('step-wallet-num');
        const step1Text = document.getElementById('step-wallet-text');

        const step2Indicator = document.getElementById('step-mint-indicator');
        const step2Num = document.getElementById('step-mint-num');
        const step2Text = document.getElementById('step-mint-text');

        const step3Indicator = document.getElementById('step-complete-indicator');
        const step3Num = document.getElementById('step-complete-num');
        const step3Text = document.getElementById('step-complete-text');

        // 1. Simulate Wallet Connection
        btnConnectWallet.addEventListener('click', () => {
            btnConnectWallet.disabled = true;
            btnConnectWallet.innerHTML = `<svg class="animate-spin -ml-1 mr-3 h-4 w-4 text-slate-950" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path></svg> Menghubungkan...`;
            
            // Artificial delay to make it feel real
            setTimeout(() => {
                // Generate a mockup Ethereum wallet address
                const randomHex = Array.from({length: 40}, () => Math.floor(Math.random()*16).toString(16)).join('');
                walletAddress = '0x' + randomHex;
                
                displayWallet.textContent = walletAddress.substring(0, 8) + '...' + walletAddress.substring(34);
                displayWallet.title = walletAddress;

                // Move layout panels
                panelConnect.classList.add('hidden');
                panelMint.classList.remove('hidden');

                // Adjust step 1 tracking to complete
                step1Num.innerHTML = '✓';
                step1Num.className = "w-6 h-6 rounded-full bg-cyan-500 text-slate-950 font-bold text-xs flex items-center justify-center shrink-0 shadow-[0_0_10px_rgba(6,182,212,0.4)]";
                step1Text.className = "text-xs font-semibold text-cyan-300";
                
                // Set step 2 tracking to active
                step2Num.className = "w-6 h-6 rounded-full bg-indigo-500 text-slate-950 font-bold text-xs flex items-center justify-center shrink-0 shadow-[0_0_10px_rgba(99,102,241,0.4)]";
                step2Text.className = "text-xs font-semibold text-indigo-300";
            }, 1000);
        });

        // 2. Disconnect Wallet
        btnDisconnect.addEventListener('click', () => {
            walletAddress = '';
            panelMint.classList.add('hidden');
            panelConnect.classList.remove('hidden');

            // Reset buttons & steps
            btnConnectWallet.disabled = false;
            btnConnectWallet.innerHTML = `<svg class="w-4 h-4 text-slate-950" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.828 10.172a4 4 0 00-5.656 0l-4 4a4 4 0 105.656 5.656l1.102-1.101m-.758-4.899a4 4 0 005.656 0l4-4a4 4 0 00-5.656-5.656l-1.1 1.1"></path></svg> Hubungkan Wallet Anda`;

            step1Num.innerHTML = '1';
            step1Num.className = "w-6 h-6 rounded-full bg-slate-900 border border-slate-800 text-[10px] font-bold text-slate-400 flex items-center justify-center shrink-0";
            step1Text.className = "text-xs text-slate-400";
            
            step2Num.className = "w-6 h-6 rounded-full bg-slate-900 border border-slate-800 text-[10px] font-bold text-slate-400 flex items-center justify-center shrink-0";
            step2Text.className = "text-xs text-slate-500";
        });

        // 3. Initiate Blockchain Minting Sequence
        btnMintToken.addEventListener('click', async () => {
            panelMint.classList.add('hidden');
            panelProgress.classList.remove('hidden');

            // Terminal print simulation
            const logs = [
                { text: `[SYSTEM] Menginisiasi proses blockchain untuk Karya ID: ${karyaId}...`, delay: 200 },
                { text: `[SYS-RPC] Menghubungkan ke Node Ethereum RPC Mainnet (Geth v1.13.5)...`, delay: 800 },
                { text: `[SYS-RPC] Berhasil terhubung. Blok saat ini: #19824391. Latency: 24ms.`, delay: 1300 },
                { text: `[IPFS-CLIENT] Menyiapkan payload metadata HKI (JSON format)...`, delay: 1800 },
                { text: `[IPFS-CLIENT] Mengunggah data & sertifikat digital bukti SHA-256 ke cluster IPFS...`, delay: 2400 },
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
                    // Generate a fake CID to show
                    ipfsCidMock = 'Qm' + Array.from({length: 44}, () => "123456789ABCDEFGHJKLMNPQRSTUVWXYZabcdefghijkmnopqrstuvwxyz"[Math.floor(Math.random()*58)]).join('');
                    textToPrint = `[IPFS-CLIENT] Pinned Berhasil! IPFS CID: ipfs://${ipfsCidMock}`;
                }

                const line = document.createElement('div');
                line.className = 'py-0.5 leading-relaxed';
                if (textToPrint.includes('[SYSTEM]') || textToPrint.includes('[SYS-MINT]')) {
                    line.className += ' text-indigo-400';
                } else if (textToPrint.includes('[IPFS-CLIENT]')) {
                    line.className += ' text-cyan-400';
                } else if (textToPrint.includes('[METAMASK]')) {
                    line.className += ' text-yellow-400 font-bold';
                }
                line.textContent = textToPrint;
                terminalLogs.appendChild(line);
                terminalLogs.scrollTop = terminalLogs.scrollHeight;

                if (log.submitDb) {
                    // Submit to database via AJAX
                    try {
                        const response = await fetch(`/karya/${karyaId}/mint`, {
                            method: 'POST',
                            headers: {
                                'Content-Type': 'application/json',
                                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                            },
                            body: JSON.stringify({
                                wallet_address: walletAddress
                            })
                        });

                        const data = await response.json();
                        
                        if (data.success) {
                            // Update UI success state
                            document.getElementById('success-ipfs').textContent = data.ipfs_hash;
                            document.getElementById('success-tx').textContent = data.tx_hash;

                            // Adjust step 2 to complete
                            step2Num.innerHTML = '✓';
                            step2Num.className = "w-6 h-6 rounded-full bg-cyan-500 text-slate-950 font-bold text-xs flex items-center justify-center shrink-0 shadow-[0_0_10px_rgba(6,182,212,0.4)]";
                            step2Text.className = "text-xs font-semibold text-cyan-300";

                            // Adjust step 3 to complete
                            step3Num.innerHTML = '✓';
                            step3Num.className = "w-6 h-6 rounded-full bg-emerald-500 text-slate-950 font-bold text-xs flex items-center justify-center shrink-0 shadow-[0_0_10px_rgba(16,185,129,0.4)]";
                            step3Text.className = "text-xs font-semibold text-emerald-400";

                            // Delay slightly before showing success panel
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
