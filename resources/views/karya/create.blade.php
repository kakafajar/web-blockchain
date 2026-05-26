<x-app-layout>
    <div class="py-12 bg-slate-950 min-h-screen text-slate-100">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <!-- Header section with glowing title -->
            <div class="mb-8 text-center">
                <span class="px-3 py-1 text-xs font-semibold tracking-wider text-cyan-400 uppercase bg-cyan-950/50 border border-cyan-800 rounded-full shadow-[0_0_15px_rgba(34,211,238,0.2)]">
                    Fase 1: Registrasi & Verifikasi
                </span>
                <h2 class="mt-4 text-3xl font-extrabold tracking-tight text-transparent bg-clip-text bg-gradient-to-r from-cyan-400 via-indigo-400 to-purple-500">
                    Pendaftaran Hak Kekayaan Intelektual (HKI)
                </h2>
                <p class="mt-2 text-sm text-slate-400 max-w-xl mx-auto">
                    Daftarkan karya digital Anda ke sistem pelindungan preventif berbasis Blockchain. Sistem akan menghitung tanda bukti hash dan menyaring plagiarisme secara substantif.
                </p>
            </div>

            <!-- Flowchart visualizer widget -->
            <div class="mb-8 p-5 bg-slate-900/60 border border-slate-800 rounded-2xl backdrop-blur-xl shadow-xl">
                <h3 class="text-xs font-bold uppercase tracking-wider text-slate-500 mb-4 flex items-center gap-2">
                    <svg class="w-4 h-4 text-cyan-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"></path></svg>
                    Alur Sistem Verifikasi HKI
                </h3>
                <div class="grid grid-cols-1 md:grid-cols-4 gap-4 text-center">
                    <div class="p-3 rounded-xl bg-cyan-950/20 border border-cyan-800/40 relative">
                        <div class="w-6 h-6 rounded-full bg-cyan-500 text-slate-950 font-bold text-xs flex items-center justify-center mx-auto mb-2 shadow-[0_0_10px_rgba(6,182,212,0.5)]">1</div>
                        <p class="text-xs font-semibold text-cyan-300">Form Input</p>
                        <p class="text-[10px] text-slate-500 mt-1">Data & File Karya</p>
                        <div class="hidden md:block absolute top-1/2 -right-2 transform -translate-y-1/2 text-slate-700 z-10 font-bold">&rarr;</div>
                    </div>
                    <div class="p-3 rounded-xl bg-indigo-950/20 border border-indigo-900/30 relative">
                        <div class="w-6 h-6 rounded-full bg-indigo-500 text-slate-950 font-bold text-xs flex items-center justify-center mx-auto mb-2">2</div>
                        <p class="text-xs font-semibold text-indigo-300">Digital Hashing</p>
                        <p class="text-[10px] text-slate-500 mt-1">SHA-256 (UU ITE)</p>
                        <div class="hidden md:block absolute top-1/2 -right-2 transform -translate-y-1/2 text-slate-700 z-10 font-bold">&rarr;</div>
                    </div>
                    <div class="p-3 rounded-xl bg-purple-950/20 border border-purple-900/30 relative">
                        <div class="w-6 h-6 rounded-full bg-purple-500 text-slate-950 font-bold text-xs flex items-center justify-center mx-auto mb-2">3</div>
                        <p class="text-xs font-semibold text-purple-300">Orisinalitas</p>
                        <p class="text-[10px] text-slate-500 mt-1">Filter Plagiarisme</p>
                        <div class="hidden md:block absolute top-1/2 -right-2 transform -translate-y-1/2 text-slate-700 z-10 font-bold">&rarr;</div>
                    </div>
                    <div class="p-3 rounded-xl bg-emerald-950/10 border border-emerald-900/20">
                        <div class="w-6 h-6 rounded-full bg-emerald-700 text-slate-100 font-bold text-xs flex items-center justify-center mx-auto mb-2">4</div>
                        <p class="text-xs font-semibold text-emerald-400">Minting NFT</p>
                        <p class="text-[10px] text-slate-600 mt-1">Sertifikasi On-Chain</p>
                    </div>
                </div>
            </div>

            <!-- Form Card -->
            <div class="bg-slate-900/80 border border-slate-800 rounded-3xl overflow-hidden shadow-2xl backdrop-blur-md">
                
                <!-- Display General Errors if any -->
                @if ($errors->any())
                    <div class="p-4 bg-red-950/40 border-b border-red-900/50 text-red-200 text-sm flex gap-3 items-start">
                        <svg class="w-5 h-5 text-red-400 shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path></svg>
                        <div>
                            <span class="font-bold">Gagal Mendaftarkan Karya:</span> Silakan perbaiki kesalahan input di bawah sesuai aturan sistem.
                        </div>
                    </div>
                @endif

                <form action="{{ route('karya.store') }}" method="POST" enctype="multipart/form-data" class="p-8 space-y-6">
                    @csrf

                    <!-- Judul Karya -->
                    <div>
                        <label for="judul" class="block text-sm font-medium text-slate-300">
                            Judul Karya <span class="text-rose-500">*</span>
                        </label>
                        <input type="text" name="judul" id="judul" value="{{ old('judul') }}" required
                            class="mt-1 block w-full rounded-xl bg-slate-950 border border-slate-800 text-slate-100 placeholder-slate-600 focus:border-cyan-500 focus:ring focus:ring-cyan-950/50 transition duration-200 py-3 px-4 @error('judul') border-red-500 focus:border-red-500 focus:ring-red-950/40 @enderror"
                            placeholder="Contoh: Lukisan Digital 'Astral Nebula v2'">
                        @error('judul')
                            <p class="mt-2 text-xs text-red-400 font-semibold flex items-center gap-1">
                                <svg class="w-3.5 h-3.5 text-red-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                                {{ $message }}
                            </p>
                        @enderror
                        <p class="mt-1.5 text-xs text-slate-500">Pemberitahuan Orisinalitas: Hindari penggunaan judul yang identik/sangat mirip dengan karya yang sudah terdaftar demi menghindari penolakan otomatis.</p>
                    </div>

                    <!-- Deskripsi Karya -->
                    <div>
                        <label for="deskripsi" class="block text-sm font-medium text-slate-300">
                            Deskripsi Karya <span class="text-rose-500">*</span>
                        </label>
                        <textarea name="deskripsi" id="deskripsi" rows="4" required
                            class="mt-1 block w-full rounded-xl bg-slate-950 border border-slate-800 text-slate-100 placeholder-slate-600 focus:border-cyan-500 focus:ring focus:ring-cyan-950/50 transition duration-200 py-3 px-4 @error('deskripsi') border-red-500 focus:border-red-500 @enderror"
                            placeholder="Jelaskan secara mendalam tentang karya ini, metode pembuatan, nilai artistik, dan detail penting lainnya..."></textarea>
                        @error('deskripsi')
                            <p class="mt-2 text-xs text-red-400 font-semibold flex items-center gap-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- File Karya (File Upload) -->
                    <div>
                        <label class="block text-sm font-medium text-slate-300 mb-2">
                            File Karya Digital <span class="text-rose-500">*</span>
                        </label>
                        
                        <div id="drop-zone" class="border-2 border-dashed border-slate-800 hover:border-cyan-500/80 rounded-2xl p-8 text-center bg-slate-950/40 hover:bg-slate-950/80 transition duration-300 cursor-pointer relative group">
                            <input type="file" name="file_karya" id="file_karya" class="hidden" required>
                            
                            <!-- Icon upload with glow -->
                            <div class="w-12 h-12 rounded-full bg-slate-900 border border-slate-800 text-cyan-400 flex items-center justify-center mx-auto mb-4 group-hover:scale-110 group-hover:text-cyan-300 transition duration-300 shadow-[0_0_10px_rgba(6,182,212,0.1)] group-hover:shadow-[0_0_20px_rgba(6,182,212,0.3)]">
                                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12"></path>
                                </svg>
                            </div>

                            <p class="text-sm text-slate-300 font-semibold" id="upload-prompt">
                                Tarik & letakkan file Anda di sini, atau <span class="text-cyan-400 hover:underline">pilih file</span>
                            </p>
                            <p class="text-xs text-slate-500 mt-1" id="file-size-info">
                                Semua tipe file didukung (Gambar, PDF, Audio, Video, ZIP) maksimal 20MB.
                            </p>

                            <!-- Selected File Preview Container -->
                            <div id="file-preview" class="hidden mt-2 p-3 bg-slate-900/80 border border-slate-800 rounded-xl max-w-md mx-auto flex items-center gap-3">
                                <div class="w-10 h-10 rounded-lg bg-cyan-950/40 border border-cyan-800/40 text-cyan-400 flex items-center justify-center text-xl shrink-0" id="file-icon">
                                    📄
                                </div>
                                <div class="text-left overflow-hidden">
                                    <p class="text-xs font-bold text-slate-200 truncate" id="preview-filename">filename.png</p>
                                    <p class="text-[10px] text-slate-400" id="preview-filesize">0 KB</p>
                                </div>
                            </div>
                        </div>

                        @error('file_karya')
                            <p class="mt-2 text-xs text-red-400 font-semibold flex items-center gap-1">
                                <svg class="w-3.5 h-3.5 text-red-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                                {{ $message }}
                            </p>
                        @enderror
                    </div>

                    <!-- Klausul Lisensi -->
                    <div>
                        <label for="klausul_lisensi" class="block text-sm font-medium text-slate-300">
                            Klausul Lisensi HKI <span class="text-rose-500">*</span>
                        </label>
                        
                        <!-- Quick licensing selector widgets -->
                        <div class="grid grid-cols-1 md:grid-cols-3 gap-3 mt-1.5 mb-3">
                            <button type="button" onclick="setLicenseTemplate('all_rights')" class="license-btn p-3 text-left rounded-xl bg-slate-950/40 border border-slate-800 hover:border-cyan-500/50 hover:bg-slate-950 text-xs transition duration-200 focus:outline-none">
                                <p class="font-bold text-slate-200">Hak Cipta Dilindungi</p>
                                <p class="text-[10px] text-slate-500 mt-1">All Rights Reserved. Kepemilikan penuh, lisensi komersial ketat.</p>
                            </button>
                            <button type="button" onclick="setLicenseTemplate('cc_by_sa')" class="license-btn p-3 text-left rounded-xl bg-slate-950/40 border border-slate-800 hover:border-cyan-500/50 hover:bg-slate-950 text-xs transition duration-200 focus:outline-none">
                                <p class="font-bold text-slate-200">Creative Commons (CC BY-SA)</p>
                                <p class="text-[10px] text-slate-500 mt-1">Boleh dibagikan & diadaptasi dengan mencantumkan kredit.</p>
                            </button>
                            <button type="button" onclick="setLicenseTemplate('custom')" class="license-btn p-3 text-left rounded-xl bg-slate-950/40 border border-slate-800 hover:border-cyan-500/50 hover:bg-slate-950 text-xs transition duration-200 focus:outline-none">
                                <p class="font-bold text-slate-200">Lisensi Khusus / Kustom</p>
                                <p class="text-[10px] text-slate-500 mt-1">Tulis klausul lisensi kustom Anda sendiri di kolom teks.</p>
                            </button>
                        </div>

                        <textarea name="klausul_lisensi" id="klausul_lisensi" rows="4" required
                            class="mt-1 block w-full rounded-xl bg-slate-950 border border-slate-800 text-slate-100 placeholder-slate-600 focus:border-cyan-500 focus:ring focus:ring-cyan-950/50 transition duration-200 py-3 px-4 @error('klausul_lisensi') border-red-500 @enderror"
                            placeholder="Silakan pilih templat di atas atau ketik klausul lisensi Anda secara detail..."></textarea>
                        @error('klausul_lisensi')
                            <p class="mt-2 text-xs text-red-400 font-semibold flex items-center gap-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Submit & Action buttons -->
                    <div class="flex items-center justify-end gap-4 pt-4 border-t border-slate-800">
                        <a href="{{ route('dashboard') }}" class="px-5 py-2.5 rounded-xl border border-slate-800 hover:bg-slate-900 text-sm font-medium text-slate-400 hover:text-slate-200 transition duration-200">
                            Batal
                        </a>
                        <button type="submit" class="relative group overflow-hidden px-6 py-2.5 rounded-xl bg-gradient-to-r from-cyan-500 to-indigo-600 text-slate-950 font-bold text-sm shadow-[0_0_20px_rgba(6,182,212,0.3)] hover:shadow-[0_0_30px_rgba(6,182,212,0.5)] transition duration-300">
                            <span class="relative z-10 flex items-center gap-2">
                                Verifikasi & Lanjutkan
                                <svg class="w-4 h-4 text-slate-950 group-hover:translate-x-0.5 transition duration-200" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"></path></svg>
                            </span>
                            <span class="absolute inset-0 bg-gradient-to-r from-indigo-500 to-purple-600 opacity-0 group-hover:opacity-100 transition duration-300"></span>
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Interactive JS to enhance UI -->
    <script>
        // Set templates for licenses
        function setLicenseTemplate(type) {
            const textarea = document.getElementById('klausul_lisensi');
            
            // Remove active style from all license buttons
            document.querySelectorAll('.license-btn').forEach(btn => {
                btn.classList.remove('border-cyan-500', 'bg-slate-900');
            });
            
            // Find click target event mapping
            const activeBtn = event.currentTarget;
            activeBtn.classList.add('border-cyan-500', 'bg-slate-900');

            if (type === 'all_rights') {
                textarea.value = "Dengan ini pencipta menyatakan bahwa seluruh Hak Cipta dilindungi sepenuhnya (All Rights Reserved). Penggunaan, reproduksi, penggandaan, distribusi, dan adaptasi tanpa izin tertulis dari pemilik hak cipta dilarang keras secara hukum berdasarkan Undang-Undang Republik Indonesia Nomor 28 Tahun 2014 Tentang Hak Cipta.";
            } else if (type === 'cc_by_sa') {
                textarea.value = "Karya ini dilisensikan di bawah Creative Commons Atribusi-BerbagiSerupa 4.0 Internasional (CC BY-SA 4.0). Anda diizinkan untuk membagikan dan mengadaptasi materi ini dengan kewajiban memberikan atribusi yang sesuai dan melisensikan karya turunan Anda di bawah ketentuan lisensi yang sama.";
            } else if (type === 'custom') {
                textarea.value = "";
                textarea.focus();
            }
        }

        // Drag and drop file upload interactive mechanics
        const dropZone = document.getElementById('drop-zone');
        const fileInput = document.getElementById('file_karya');
        const uploadPrompt = document.getElementById('upload-prompt');
        const fileSizeInfo = document.getElementById('file-size-info');
        const filePreview = document.getElementById('file-preview');
        const previewFilename = document.getElementById('preview-filename');
        const previewFilesize = document.getElementById('preview-filesize');
        const fileIcon = document.getElementById('file-icon');

        dropZone.addEventListener('click', () => fileInput.click());

        dropZone.addEventListener('dragover', (e) => {
            e.preventDefault();
            dropZone.classList.add('border-cyan-400', 'bg-slate-950/80');
        });

        ['dragleave', 'drop'].forEach(eventName => {
            dropZone.addEventListener(eventName, (e) => {
                e.preventDefault();
                dropZone.classList.remove('border-cyan-400', 'bg-slate-950/80');
            });
        });

        dropZone.addEventListener('drop', (e) => {
            if (e.dataTransfer.files.length) {
                fileInput.files = e.dataTransfer.files;
                handleFileSelect(e.dataTransfer.files[0]);
            }
        });

        fileInput.addEventListener('change', (e) => {
            if (e.target.files.length) {
                handleFileSelect(e.target.files[0]);
            }
        });

        function handleFileSelect(file) {
            // Display preview UI
            uploadPrompt.classList.add('hidden');
            fileSizeInfo.classList.add('hidden');
            filePreview.classList.remove('hidden');
            
            previewFilename.textContent = file.name;
            
            // Format size
            const sizeInMB = file.size / (1024 * 1024);
            if (sizeInMB > 1) {
                previewFilesize.textContent = sizeInMB.toFixed(2) + ' MB';
            } else {
                previewFilesize.textContent = (file.size / 1024).toFixed(2) + ' KB';
            }

            // Pick icon based on extension
            const ext = file.name.split('.').pop().toLowerCase();
            const imageExts = ['jpg', 'jpeg', 'png', 'gif', 'svg', 'webp'];
            const pdfExts = ['pdf'];
            const zipExts = ['zip', 'rar', 'tar', 'gz', '7z'];
            const codeExts = ['js', 'php', 'html', 'css', 'py', 'go', 'rs', 'json'];

            if (imageExts.includes(ext)) {
                fileIcon.textContent = '🖼️';
            } else if (pdfExts.includes(ext)) {
                fileIcon.textContent = '📕';
            } else if (zipExts.includes(ext)) {
                fileIcon.textContent = '📦';
            } else if (codeExts.includes(ext)) {
                fileIcon.textContent = '💻';
            } else {
                fileIcon.textContent = '📄';
            }
        }
    </script>
</x-app-layout>
