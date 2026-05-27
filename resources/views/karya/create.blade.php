<x-app-layout>
    <div class="py-12 bg-gradient-to-br from-slate-50 via-blue-50/20 to-indigo-50/30 min-h-screen text-slate-800 relative overflow-hidden">
        <!-- Soft background blur auras -->
        <div class="absolute -top-40 -left-40 w-96 h-96 bg-blue-500/5 rounded-full blur-[100px] pointer-events-none"></div>
        <div class="absolute -bottom-40 -right-40 w-96 h-96 bg-indigo-500/5 rounded-full blur-[100px] pointer-events-none"></div>
        
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
            
            <!-- Header section -->
            <div class="mb-8 text-center">
                <h2 class="text-3xl font-black tracking-tight text-slate-900">
                    Daftarkan <span class="bg-clip-text text-transparent bg-gradient-to-r from-blue-600 to-indigo-600">Karya Baru</span>
                </h2>
                <p class="mt-2 text-sm text-slate-500 max-w-xl mx-auto font-medium">
                    Lindungi karya digitalmu dengan teknologi blockchain. Daftarkan sekarang untuk mendapatkan sertifikat orisinalitas digital.
                </p>
            </div>

            <!-- Flowchart visualizer / Step Wizard -->
            <div class="mb-8 p-4 sm:p-6 bg-white/90 border border-slate-200/80 rounded-3xl shadow-sm backdrop-blur-sm">
                <div class="relative flex items-center justify-between w-full max-w-lg mx-auto">
                    <!-- Progress Line Background -->
                    <div class="absolute left-0 top-1/2 transform -translate-y-1/2 w-full h-1 bg-slate-100 z-0"></div>
                    <!-- Active Progress Line -->
                    <div class="absolute left-0 top-1/2 transform -translate-y-1/2 w-1/2 h-1 bg-gradient-to-r from-blue-600 to-indigo-600 z-0"></div>

                    <!-- Step 1: Upload -->
                    <div class="relative z-10 flex flex-col items-center">
                        <div class="w-8 h-8 rounded-full bg-gradient-to-tr from-blue-600 to-indigo-600 text-white font-bold text-xs flex items-center justify-center shadow-lg shadow-blue-500/20">
                            1
                        </div>
                        <span class="text-[10px] sm:text-xs font-bold text-blue-600 mt-2">Upload</span>
                    </div>

                    <!-- Step 2: Informasi -->
                    <div class="relative z-10 flex flex-col items-center">
                        <div class="w-8 h-8 rounded-full bg-gradient-to-tr from-blue-600 to-indigo-600 text-white font-bold text-xs flex items-center justify-center shadow-lg shadow-blue-500/20">
                            2
                        </div>
                        <span class="text-[10px] sm:text-xs font-bold text-blue-600 mt-2">Informasi</span>
                    </div>

                    <!-- Step 3: Konfirmasi -->
                    <div class="relative z-10 flex flex-col items-center">
                        <div class="w-8 h-8 rounded-full bg-slate-100 text-slate-400 font-bold text-xs flex items-center justify-center border border-slate-200">
                            3
                        </div>
                        <span class="text-[10px] sm:text-xs font-semibold text-slate-400 mt-2">Konfirmasi</span>
                    </div>
                </div>
            </div>

            <!-- Form Card -->
            <div class="bg-white border border-slate-200/80 rounded-3xl overflow-hidden shadow-md">
                
                <!-- Display General Errors if any -->
                @if ($errors->any())
                    <div class="p-4 bg-rose-50 border-b border-rose-100 text-rose-800 text-sm flex gap-3 items-start">
                        <svg class="w-5 h-5 text-rose-500 shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path></svg>
                        <div>
                            <span class="font-bold">Gagal Mendaftarkan Karya:</span> Silakan perbaiki kesalahan input di bawah sesuai aturan sistem.
                        </div>
                    </div>
                @endif

                <form action="{{ route('karya.store') }}" method="POST" enctype="multipart/form-data" class="p-5 sm:p-8 space-y-6">
                    @csrf

                    <!-- File Karya (File Upload) -->
                    <div>
                        <label class="block text-sm font-semibold text-slate-700 mb-2">
                            Upload Karya Digital Anda <span class="text-rose-500">*</span>
                        </label>
                        
                        <div id="drop-zone" class="border-2 border-dashed border-slate-200 hover:border-blue-500/80 rounded-2xl p-5 sm:p-8 text-center bg-slate-50 hover:bg-slate-100/50 transition duration-300 cursor-pointer relative group">
                            <input type="file" name="file_karya" id="file_karya" class="hidden" required>
                            
                            <!-- Icon upload -->
                            <div class="w-14 h-14 rounded-full bg-blue-50 border border-blue-100 text-blue-600 flex items-center justify-center mx-auto mb-4 group-hover:scale-110 transition duration-300 shadow-[0_4px_12px_rgba(37,99,235,0.08)]">
                                <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12"></path>
                                </svg>
                            </div>

                            <p class="text-sm text-slate-800 font-bold" id="upload-prompt">
                                Upload Karya Digital Anda
                            </p>
                            <p class="text-xs text-slate-400 mt-1" id="file-size-info">
                                Seret & lepas file di sini atau <span class="text-blue-600 hover:underline">klik untuk memilih file</span>
                            </p>
                            <p class="text-[10px] text-slate-450 mt-1">
                                Maks. 100MB (jpg, png, mp3, mp4, pdf)
                            </p>

                            <!-- Selected File Preview Container -->
                            <div id="file-preview" class="hidden mt-3 p-3 bg-white border border-slate-200 rounded-xl max-w-md mx-auto flex items-center gap-3 shadow-sm">
                                <div class="w-10 h-10 rounded-lg bg-blue-50 border border-blue-100 text-blue-600 flex items-center justify-center text-xl shrink-0" id="file-icon">
                                    📄
                                </div>
                                <div class="text-left overflow-hidden">
                                    <p class="text-xs font-bold text-slate-700 truncate" id="preview-filename">filename.png</p>
                                    <p class="text-[10px] text-slate-450" id="preview-filesize">0 KB</p>
                                </div>
                            </div>
                        </div>

                        @error('file_karya')
                            <p class="mt-2 text-xs text-red-500 font-semibold flex items-center gap-1">
                                <svg class="w-3.5 h-3.5 text-red-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                                {{ $message }}
                            </p>
                        @enderror
                    </div>

                    <!-- Jenis Karya -->
                    <div>
                        <x-input-label for="jenis_karya" value="Jenis Karya" />
                        <select name="jenis_karya" id="jenis_karya" required 
                            class="mt-1 block w-full border-slate-200/80 bg-slate-50 text-slate-800 focus:border-blue-500 focus:ring focus:ring-blue-100/80 rounded-xl shadow-sm py-2.5 px-3.5 transition duration-150 @error('jenis_karya') border-red-500 @enderror">
                            <option value="" disabled selected>Pilih jenis karya</option>
                            <option value="Gambar" {{ old('jenis_karya') == 'Gambar' ? 'selected' : '' }}>Gambar / Ilustrasi</option>
                            <option value="Musik" {{ old('jenis_karya') == 'Musik' ? 'selected' : '' }}>Musik / Audio</option>
                            <option value="Tulisan" {{ old('jenis_karya') == 'Tulisan' ? 'selected' : '' }}>Tulisan / Artikel</option>
                            <option value="Video" {{ old('jenis_karya') == 'Video' ? 'selected' : '' }}>Video / Animasi</option>
                            <option value="Lainnya" {{ old('jenis_karya') == 'Lainnya' ? 'selected' : '' }}>Lainnya</option>
                        </select>
                        @error('jenis_karya')
                            <p class="mt-2 text-xs text-red-500 font-semibold flex items-center gap-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Judul Karya -->
                    <div>
                        <x-input-label for="judul" value="Judul Karya" />
                        <x-text-input id="judul" name="judul" class="block mt-1 w-full" type="text" :value="old('judul')" required placeholder="Masukkan judul karya" />
                        @error('judul')
                            <p class="mt-2 text-xs text-red-500 font-semibold flex items-center gap-1">
                                <svg class="w-3.5 h-3.5 text-red-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                                {{ $message }}
                            </p>
                        @enderror
                        <p class="mt-1.5 text-[11px] text-slate-400">Hindari judul yang sangat mirip dengan karya lain agar terhindar dari pemblokiran plagiarisme.</p>
                    </div>

                    <!-- Deskripsi Karya -->
                    <div>
                        <x-input-label for="deskripsi" value="Deskripsi Karya" />
                        <textarea name="deskripsi" id="deskripsi" rows="4" required
                            class="mt-1 block w-full rounded-xl bg-slate-50 border border-slate-200/80 text-slate-800 placeholder-slate-400 focus:border-blue-500 focus:ring focus:ring-blue-100/80 transition duration-150 py-2.5 px-3.5 @error('deskripsi') border-red-500 focus:border-red-500 @enderror"
                            placeholder="Jelaskan secara mendalam tentang karya ini..."></textarea>
                        @error('deskripsi')
                            <p class="mt-2 text-xs text-red-500 font-semibold flex items-center gap-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Klausul Lisensi -->
                    <div>
                        <x-input-label for="klausul_lisensi" value="Klausul Lisensi HKI" />
                        
                        <!-- Quick licensing selector widgets -->
                        <div class="grid grid-cols-1 md:grid-cols-3 gap-3 mt-1.5 mb-3">
                            <button type="button" onclick="setLicenseTemplate('all_rights')" class="license-btn p-3 text-left rounded-xl bg-slate-50 border border-slate-200 hover:border-blue-500/50 hover:bg-slate-100 text-xs transition duration-200 focus:outline-none">
                                <p class="font-bold text-slate-700">Hak Cipta Dilindungi</p>
                                <p class="text-[10px] text-slate-450 mt-1">All Rights Reserved. Kepemilikan penuh, lisensi komersial ketat.</p>
                            </button>
                            <button type="button" onclick="setLicenseTemplate('cc_by_sa')" class="license-btn p-3 text-left rounded-xl bg-slate-50 border border-slate-200 hover:border-blue-500/50 hover:bg-slate-100 text-xs transition duration-200 focus:outline-none">
                                <p class="font-bold text-slate-700">Creative Commons (CC BY-SA)</p>
                                <p class="text-[10px] text-slate-450 mt-1">Boleh dibagikan & diadaptasi dengan mencantumkan kredit.</p>
                            </button>
                            <button type="button" onclick="setLicenseTemplate('custom')" class="license-btn p-3 text-left rounded-xl bg-slate-50 border border-slate-200 hover:border-blue-500/50 hover:bg-slate-100 text-xs transition duration-200 focus:outline-none">
                                <p class="font-bold text-slate-700">Lisensi Khusus / Kustom</p>
                                <p class="text-[10px] text-slate-450 mt-1">Tulis klausul lisensi kustom Anda sendiri di kolom teks.</p>
                            </button>
                        </div>

                        <textarea name="klausul_lisensi" id="klausul_lisensi" rows="4" required
                            class="mt-1 block w-full rounded-xl bg-slate-50 border border-slate-200/80 text-slate-800 placeholder-slate-400 focus:border-blue-500 focus:ring focus:ring-blue-100/80 transition duration-150 py-2.5 px-3.5 @error('klausul_lisensi') border-red-500 @enderror"
                            placeholder="Silakan pilih templat di atas atau ketik klausul lisensi Anda secara detail..."></textarea>
                        @error('klausul_lisensi')
                            <p class="mt-2 text-xs text-red-500 font-semibold flex items-center gap-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Submit & Action buttons -->
                    <div class="flex flex-col-reverse sm:flex-row items-center justify-end gap-3 pt-4 border-t border-slate-100">
                        <a href="{{ route('dashboard') }}" class="w-full sm:w-auto text-center px-5 py-2.5 rounded-xl border border-slate-200 hover:bg-slate-50 text-sm font-medium text-slate-500 hover:text-slate-700 transition duration-200">
                            Batal
                        </a>
                        <button type="submit" class="w-full sm:w-auto justify-center px-6 py-2.5 rounded-xl bg-gradient-to-r from-blue-600 to-indigo-600 hover:from-blue-700 hover:to-indigo-700 text-white font-bold text-sm shadow-md shadow-blue-500/10 hover:shadow-lg hover:shadow-blue-500/20 transition duration-300 flex items-center gap-2">
                            Lanjut
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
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
                btn.classList.remove('border-blue-500', 'bg-blue-50/50', 'bg-gradient-to-br', 'from-blue-50/50', 'to-indigo-50/50', 'shadow-sm', 'text-blue-900');
            });
            
            // Find click target event mapping
            const activeBtn = event.currentTarget;
            activeBtn.classList.add('border-blue-500', 'bg-gradient-to-br', 'from-blue-50/50', 'to-indigo-50/50', 'shadow-sm', 'text-blue-900');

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
            dropZone.classList.add('border-blue-500', 'bg-blue-50/30');
        });

        ['dragleave', 'drop'].forEach(eventName => {
            dropZone.addEventListener(eventName, (e) => {
                e.preventDefault();
                dropZone.classList.remove('border-blue-500', 'bg-blue-50/30');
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
