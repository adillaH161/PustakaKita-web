@extends('layouts.petugas')

@section('title', 'Upload Buku')

@section('content')
<style>
    .page-wrapper {
        background: white;
        border-radius: 12px;
        box-shadow: 0 2px 12px rgba(0, 0, 0, 0.08);
        padding: 30px;
        animation: fadeIn 0.4s ease-in-out;
    }

    @keyframes fadeIn {
        from { opacity: 0; transform: translateY(10px); }
        to { opacity: 1; transform: translateY(0); }
    }

    .page-header {
        margin-bottom: 30px;
        padding-bottom: 20px;
        border-bottom: 2px solid #f0f0f0;
    }

    .page-header h1 {
        font-size: 28px;
        font-weight: 700;
        color: #1a3a3a;
        display: flex;
        align-items: center;
        gap: 15px;
    }

    .page-header h1 i {
        color: #2e8b57;
        font-size: 32px;
    }

    .upload-form {
        max-width: 800px;
    }

    .form-group {
        margin-bottom: 25px;
    }

    .form-group label {
        display: block;
        margin-bottom: 10px;
        font-weight: 700;
        color: #1a3a3a;
        font-size: 14px;
    }

    .form-group input,
    .form-group textarea,
    .form-group select {
        width: 100%;
        padding: 12px 15px;
        border: 2px solid #e0e0e0;
        border-radius: 8px;
        font-size: 14px;
        font-family: inherit;
        transition: all 0.3s ease;
    }

    .form-group input:focus,
    .form-group textarea:focus,
    .form-group select:focus {
        outline: none;
        border-color: #2e8b57;
        box-shadow: 0 0 0 3px rgba(46, 139, 87, 0.1);
    }

    .form-group textarea {
        min-height: 120px;
        resize: vertical;
    }

    .file-upload {
        border: 2px dashed #2e8b57;
        border-radius: 8px;
        padding: 30px;
        text-align: center;
        cursor: pointer;
        transition: all 0.3s ease;
        background: rgba(46, 139, 87, 0.05);
    }

    .file-upload:hover {
        background: rgba(46, 139, 87, 0.1);
        border-color: #1a5a3f;
    }

    .file-upload i {
        font-size: 48px;
        color: #2e8b57;
        margin-bottom: 15px;
        display: block;
    }

    .file-upload p {
        color: #666;
        margin: 0;
    }

    .submit-btn {
        background: linear-gradient(135deg, #2e8b57 0%, #1a5a3f 100%);
        color: white;
        padding: 14px 40px;
        border: none;
        border-radius: 8px;
        font-size: 14px;
        font-weight: 700;
        cursor: pointer;
        transition: all 0.3s ease;
    }

    .submit-btn:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 20px rgba(46, 139, 87, 0.3);
    }

    .success-message {
        background: #d4edda;
        color: #155724;
        padding: 15px 20px;
        border-radius: 8px;
        margin-bottom: 20px;
        border-left: 4px solid #28a745;
    }

    .error-message {
        background: #f8d7da;
        color: #721c24;
        padding: 15px 20px;
        border-radius: 8px;
        margin-bottom: 20px;
        border-left: 4px solid #f5c6cb;
    }

    .tabs {
        display: flex;
        gap: 10px;
        margin-bottom: 30px;
        border-bottom: 2px solid #f0f0f0;
    }

    .tab-btn {
        padding: 12px 24px;
        background: transparent;
        border: none;
        border-bottom: 3px solid transparent;
        font-weight: 600;
        cursor: pointer;
        color: #999;
        transition: all 0.3s ease;
    }

    .tab-btn.active {
        color: #2e8b57;
        border-bottom-color: #2e8b57;
    }

    .tab-content {
        display: none;
    }

    .tab-content.active {
        display: block;
    }

    .cover-upload {
        border: 2px dashed #2e8b57;
        border-radius: 8px;
        padding: 20px;
        text-align: center;
        cursor: pointer;
        background: rgba(46, 139, 87, 0.05);
        transition: all 0.3s ease;
    }

    .cover-upload:hover {
        background: rgba(46, 139, 87, 0.1);
    }

    .cover-preview {
        width: 150px;
        height: 200px;
        object-fit: cover;
        border-radius: 8px;
        margin: 10px 0;
    }

    .buku-list {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(180px, 1fr));
        gap: 20px;
        margin-top: 20px;
    }

    .buku-card {
        background: white;
        border: 1px solid #e0e0e0;
        border-radius: 8px;
        overflow: hidden;
        transition: all 0.3s ease;
    }

    .buku-card:hover {
        box-shadow: 0 4px 16px rgba(0, 0, 0, 0.1);
        transform: translateY(-4px);
    }

    .buku-card-cover {
        width: 100%;
        height: 200px;
        background: #f0f0f0;
        display: flex;
        align-items: center;
        justify-content: center;
        overflow: hidden;
    }

    .buku-card-cover img {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }

    .buku-card-info {
        padding: 15px;
    }

    .buku-card-title {
        font-weight: 700;
        color: #1a3a3a;
        font-size: 13px;
        margin-bottom: 5px;
        line-height: 1.3;
    }

    .buku-card-author {
        font-size: 12px;
        color: #999;
        margin-bottom: 10px;
    }

    .buku-card-actions {
        display: flex;
        gap: 8px;
    }

    .btn-small {
        flex: 1;
        padding: 6px 10px;
        border: none;
        border-radius: 6px;
        font-size: 11px;
        font-weight: 600;
        cursor: pointer;
        transition: all 0.3s ease;
    }

    .btn-cover {
        background: #e3f2fd;
        color: #1976d2;
    }

    .btn-cover:hover {
        background: #1976d2;
        color: white;
    }

    .btn-delete {
        background: #ffebee;
        color: #c62828;
    }

    .btn-delete:hover {
        background: #c62828;
        color: white;
    }

    .empty-books {
        text-align: center;
        padding: 40px 20px;
        color: #999;
    }

    .empty-books i {
        font-size: 48px;
        color: #ddd;
        margin-bottom: 15px;
    }

</style>

<div class="page-wrapper">
    <div class="page-header">
        <h1>
            <i class="fas fa-cloud-upload-alt"></i>
            Kelola Buku
        </h1>
    </div>

    @if(session('success'))
    <div class="success-message">
        <i class="fas fa-check-circle"></i> {{ session('success') }}
    </div>
    @endif

    @if($errors->any())
    <div class="error-message">
        <i class="fas fa-exclamation-circle"></i>
        @foreach($errors->all() as $error)
            <div>{{ $error }}</div>
        @endforeach
    </div>
    @endif

    <!-- Tabs -->
    <div class="tabs">
        <button class="tab-btn active" onclick="switchTab(event, 'tab-upload')">
            <i class="fas fa-plus"></i> Tambah Buku
        </button>
        <button class="tab-btn" onclick="switchTab(event, 'tab-cover')">
            <i class="fas fa-image"></i> Ganti Cover
        </button>
    </div>

    <!-- TAB 1: Upload Buku -->
    <div id="tab-upload" class="tab-content active">
        <form class="upload-form" action="{{ route('petugas.store-buku') }}" method="POST" enctype="multipart/form-data">
            @csrf

            <div class="form-group">
                <label for="judul">Judul Buku <span style="color: red;">*</span></label>
                <input type="text" id="judul" name="judul" required placeholder="Masukkan judul buku">
            </div>

            <div class="form-group">
                <label for="penulis">Penulis <span style="color: red;">*</span></label>
                <input type="text" id="penulis" name="pengarang" required placeholder="Masukkan nama penulis">
            </div>

            <div class="form-group">
                <label for="penerbit">Penerbit <span style="color: red;">*</span></label>
                <input type="text" id="penerbit" name="penerbit" required placeholder="Masukkan nama penerbit">
            </div>

            <div class="form-group">
                <label for="stok">Stok <span style="color: red;">*</span></label>
                <input type="number" id="stok" name="stok" required min="0" placeholder="Masukkan jumlah stok">
            </div>

            <div class="form-group">
                <label for="kategori">Kategori <span style="color: red;">*</span></label>
                <select id="kategori" name="kategori_id" required>
                    <option value="">-- Pilih Kategori --</option>
                    @foreach($kategoris as $kategori)
                        <option value="{{ $kategori->id }}">{{ $kategori->nama }}</option>
                    @endforeach
                </select>
            </div>

            <div class="form-group">
                <label for="deskripsi">Deskripsi</label>
                <textarea id="deskripsi" name="deskripsi" placeholder="Masukkan deskripsi buku..."></textarea>
            </div>

            <div class="form-group">
                <label for="file">File Buku (PDF) <span style="color: red;">*</span></label>
                <div class="file-upload" onclick="document.getElementById('file').click()">
                    <i class="fas fa-book"></i>
                    <p>Klik untuk memilih file atau drag & drop file PDF di sini</p>
                    <input type="file" id="file" name="file" accept=".pdf" style="display: none;" required>
                </div>
            </div>

            <button type="submit" class="submit-btn">
                <i class="fas fa-upload"></i> Tambah Buku
            </button>
        </form>
    </div>

    <!-- TAB 2: Ganti Cover Buku -->
    <div id="tab-cover" class="tab-content">
        <h3 style="margin-bottom: 20px; color: #1a3a3a; font-size: 16px;">
            <i class="fas fa-image"></i> Ganti Cover Buku
        </h3>

        <div class="buku-list" id="buku-list">
            @forelse($bukus ?? [] as $buku)
                <div class="buku-card">
                    <div class="buku-card-cover">
                        @if($buku->cover)
                            <img src="{{ asset('storage/buku/' . $buku->cover) }}" alt="{{ $buku->judul }}">
                        @else
                            <div style="width: 100%; height: 100%; background: linear-gradient(135deg, #2e8b57 0%, #1a5a3f 100%); display: flex; align-items: center; justify-content: center; color: white; font-size: 32px;">
                                <i class="fas fa-book"></i>
                            </div>
                        @endif
                    </div>
                    <div class="buku-card-info">
                        <div class="buku-card-title">{{ $buku->judul }}</div>
                        <div class="buku-card-author">{{ $buku->pengarang ?? '-' }}</div>
                        <div class="buku-card-actions">
                            <button class="btn-small btn-cover" onclick="openCoverModal({{ $buku->id }}, '{{ $buku->judul }}')">
                                <i class="fas fa-upload"></i> Ganti Cover
                            </button>
                        </div>
                    </div>
                </div>
            @empty
                <div class="empty-books" style="grid-column: 1/-1;">
                    <i class="fas fa-book"></i>
                    <p>Belum ada buku. Silakan tambahkan buku terlebih dahulu.</p>
                </div>
            @endforelse
        </div>
    </div>
</div>

<!-- Modal Ganti Cover -->
<div id="coverModal" class="cover-modal" style="display: none; position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0, 0, 0, 0.5); z-index: 1000; justify-content: center; align-items: center; overflow-y: auto;">
    <div style="background: white; border-radius: 12px; padding: 30px; max-width: 500px; width: 90%; box-shadow: 0 8px 32px rgba(0, 0, 0, 0.15); margin: 20px 0;">
        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">
            <h2 style="margin: 0; font-size: 18px; color: #1a3a3a;">Ganti Cover Buku</h2>
            <button onclick="closeCoverModal()" style="background: none; border: none; font-size: 24px; cursor: pointer; color: #999;">&times;</button>
        </div>

        <!-- Tab untuk pilih metode -->
        <div style="display: flex; gap: 10px; margin-bottom: 20px; border-bottom: 2px solid #f0f0f0; padding-bottom: 10px;">
            <button type="button" class="tab-btn active" onclick="switchCoverTab(event, 'file')" style="padding: 8px 16px; background: transparent; border: none; border-bottom: 3px solid #2e8b57; cursor: pointer; font-weight: 600; color: #2e8b57; transition: all 0.3s;">
                <i class="fas fa-file-image"></i> Dari File
            </button>
            <button type="button" class="tab-btn" onclick="switchCoverTab(event, 'camera')" style="padding: 8px 16px; background: transparent; border: none; border-bottom: 3px solid transparent; cursor: pointer; font-weight: 600; color: #999; transition: all 0.3s;">
                <i class="fas fa-camera"></i> Dari Kamera
            </button>
        </div>

        <!-- TAB 1: Upload dari File -->
        <div id="fileUploadTab" style="display: block;">
            <form id="coverForm" enctype="multipart/form-data">
                @csrf
                <input type="hidden" id="bukuId" name="buku_id">

                <div style="margin-bottom: 20px;">
                    <div class="cover-upload" onclick="document.getElementById('coverInput').click()" style="border: 2px dashed #2e8b57; border-radius: 8px; padding: 30px; text-align: center; background: rgba(46, 139, 87, 0.05); cursor: pointer; transition: all 0.3s;">
                        <i class="fas fa-image" style="font-size: 32px; color: #2e8b57; margin-bottom: 10px; display: block;"></i>
                        <p style="color: #666; margin: 0; font-size: 14px;">Klik untuk memilih gambar atau drag & drop</p>
                        <p style="color: #999; margin: 5px 0 0 0; font-size: 12px;">Upload otomatis akan dimulai</p>
                        <input type="file" id="coverInput" name="cover" accept="image/*" style="display: none;">
                    </div>
                </div>

                <div style="display: flex; gap: 10px;">
                    <button type="button" onclick="closeCoverModal()" style="flex: 1; padding: 12px; border: 2px solid #ddd; border-radius: 8px; background: white; color: #333; font-weight: 600; cursor: pointer; transition: all 0.3s;">
                        Batal
                    </button>
                </div>
            </form>
        </div>

        <!-- TAB 2: Capture dari Kamera -->
        <div id="cameraTab" style="display: none;">
            <div style="margin-bottom: 20px;">
                <!-- Video Container -->
                <div id="cameraVideoContainer" style="display: none;">
                    <video id="cameraVideo" style="width: 100%; border-radius: 8px; background: #000; margin-bottom: 15px; display: block; max-height: 400px;"></video>
                    <div style="display: flex; gap: 10px; margin-bottom: 15px;">
                        <button type="button" id="captureBtn" onclick="capturePhoto()" style="flex: 1; padding: 12px; background: #2e8b57; color: white; border: none; border-radius: 8px; font-weight: 600; cursor: pointer;">
                            <i class="fas fa-camera"></i> Ambil Foto
                        </button>
                        <button type="button" onclick="stopCamera()" style="flex: 1; padding: 12px; background: #999; color: white; border: none; border-radius: 8px; font-weight: 600; cursor: pointer;">
                            Tutup Kamera
                        </button>
                    </div>
                </div>

                <canvas id="captureCanvas" style="display: none;"></canvas>

                <!-- Preview Container -->
                <div id="capturePreviewContainer" style="display: none; margin-bottom: 15px;">
                    <img id="capturePreview" style="width: 100%; border-radius: 8px; margin-bottom: 10px;" class="cover-preview">
                    <p style="color: #666; font-size: 14px; margin: 0 0 10px 0; text-align: center;">Tekan tombol di bawah untuk upload</p>
                    <div style="display: flex; gap: 10px;">
                        <button type="button" onclick="retakePhoto()" style="flex: 1; padding: 10px; border: 2px solid #ddd; border-radius: 8px; background: white; color: #333; font-weight: 600; cursor: pointer;">
                            <i class="fas fa-redo"></i> Ambil Ulang
                        </button>
                        <button type="button" onclick="usePhoto()" style="flex: 1; padding: 10px; border: none; border-radius: 8px; background: #2e8b57; color: white; font-weight: 600; cursor: pointer;">
                            <i class="fas fa-upload"></i> Upload Foto
                        </button>
                    </div>
                </div>

                <!-- Start Camera Button -->
                <button type="button" id="startCameraBtn" onclick="startCamera()" style="width: 100%; padding: 12px; background: #2e8b57; color: white; border: none; border-radius: 8px; font-weight: 600; cursor: pointer; display: flex; align-items: center; justify-content: center; gap: 8px;">
                    <i class="fas fa-camera"></i> Buka Kamera
                </button>
            </div>

            <div style="display: flex; gap: 10px;">
                <button type="button" onclick="closeCoverModal()" style="flex: 1; padding: 12px; border: 2px solid #ddd; border-radius: 8px; background: white; color: #333; font-weight: 600; cursor: pointer;">
                    Batal
                </button>
            </div>
        </div>
    </div>
</div>
            </div>
        </div>

        <button type="submit" class="submit-btn">
            <i class="fas fa-upload"></i> Upload Buku
        </button>
    </form>
</div>


<script>
    // Tab switching
    function switchTab(event, tabName) {
        event.preventDefault();
        
        // Hide all tabs
        document.querySelectorAll('.tab-content').forEach(tab => {
            tab.classList.remove('active');
        });
        
        // Remove active from all buttons
        document.querySelectorAll('.tab-btn').forEach(btn => {
            btn.classList.remove('active');
        });
        
        // Show selected tab
        document.getElementById(tabName).classList.add('active');
        event.target.closest('.tab-btn').classList.add('active');
    }

    // File upload drag & drop
    const fileUpload = document.querySelector('.file-upload');
    const fileInput = document.getElementById('file');

    if (fileUpload && fileInput) {
        fileUpload.addEventListener('dragover', (e) => {
            e.preventDefault();
            fileUpload.style.background = 'rgba(46, 139, 87, 0.15)';
        });

        fileUpload.addEventListener('dragleave', () => {
            fileUpload.style.background = 'rgba(46, 139, 87, 0.05)';
        });

        fileUpload.addEventListener('drop', (e) => {
            e.preventDefault();
            if (e.dataTransfer.files.length > 0) {
                fileInput.files = e.dataTransfer.files;
            }
            fileUpload.style.background = 'rgba(46, 139, 87, 0.05)';
        });
    }

    // Cover upload modal
    function openCoverModal(bukuId, bukuTitle) {
        document.getElementById('bukuId').value = bukuId;
        document.getElementById('coverModal').style.display = 'flex';
    }

    function closeCoverModal() {
        document.getElementById('coverModal').style.display = 'none';
        document.getElementById('coverForm').reset();
        document.getElementById('coverPreview').style.display = 'none';
    }

    // Auto-upload cover image on file select
    document.getElementById('coverInput')?.addEventListener('change', function(e) {
        const file = e.target.files[0];
        if (file) {
            uploadCoverFile(file);
        }
    });

    // Upload cover file directly
    function uploadCoverFile(file) {
        const bukuId = document.getElementById('bukuId').value;
        const formData = new FormData();
        formData.append('cover', file);
        
        fetch(`{{ url('/petugas/buku') }}/${bukuId}/upload-cover`, {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.content || '{{ csrf_token() }}'
            },
            body: formData
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                alert('Cover buku berhasil diperbarui!');
                closeCoverModal();
                location.reload();
            } else {
                alert(data.message || 'Gagal mengupload cover');
            }
        })
        .catch(error => {
            console.error('Error:', error);
            alert('Terjadi kesalahan');
        });
    }

    // Submit cover form (fallback if form submitted)
    document.getElementById('coverForm')?.addEventListener('submit', function(e) {
        e.preventDefault();
    });

    // Close modal on outside click
    document.getElementById('coverModal')?.addEventListener('click', function(e) {
        if (e.target === this) {
            closeCoverModal();
        }
    });

    // Camera variables
    let mediaStream = null;
    let capturedBlob = null;

    // Start camera
    async function startCamera() {
        try {
            const cameraVideoContainer = document.getElementById('cameraVideoContainer');
            const video = document.getElementById('cameraVideo');
            const startBtn = document.getElementById('startCameraBtn');
            
            mediaStream = await navigator.mediaDevices.getUserMedia({
                video: { facingMode: 'environment' }, // Use back camera on mobile
                audio: false
            });
            
            video.srcObject = mediaStream;
            video.play();
            
            // Update UI
            cameraVideoContainer.style.display = 'block';
            startBtn.style.display = 'none';
            
        } catch (error) {
            console.error('Camera error:', error);
            alert('Tidak dapat mengakses kamera. Pastikan Anda telah memberikan izin kamera.');
        }
    }

    // Capture photo from video
    function capturePhoto() {
        try {
            const video = document.getElementById('cameraVideo');
            const canvas = document.getElementById('captureCanvas');
            const ctx = canvas.getContext('2d');
            
            // Set canvas dimensions
            canvas.width = video.videoWidth;
            canvas.height = video.videoHeight;
            
            // Draw video frame to canvas
            ctx.drawImage(video, 0, 0, canvas.width, canvas.height);
            
            // Convert to blob and show preview
            canvas.toBlob(blob => {
                capturedBlob = blob;
                const reader = new FileReader();
                reader.onload = function(e) {
                    const preview = document.getElementById('capturePreview');
                    preview.src = e.target.result;
                    
                    // Show preview, hide video
                    document.getElementById('cameraVideoContainer').style.display = 'none';
                    document.getElementById('capturePreviewContainer').style.display = 'block';
                };
                reader.readAsDataURL(blob);
            }, 'image/jpeg', 0.95);
            
        } catch (error) {
            console.error('Capture error:', error);
            alert('Gagal mengambil foto');
        }
    }

    // Retake photo
    function retakePhoto() {
        capturedBlob = null;
        document.getElementById('cameraVideoContainer').style.display = 'block';
        document.getElementById('capturePreviewContainer').style.display = 'none';
        document.getElementById('cameraVideo').play();
    }

    // Use captured photo - auto submit instead
    function usePhoto() {
        if (!capturedBlob) {
            alert('Tidak ada foto yang ditangkap');
            return;
        }
        
        // Auto-submit without showing submit button
        submitCameraPhoto();
    }

    // Stop camera
    function stopCamera() {
        if (mediaStream) {
            mediaStream.getTracks().forEach(track => track.stop());
            mediaStream = null;
        }
        
        document.getElementById('cameraVideoContainer').style.display = 'none';
        document.getElementById('startCameraBtn').style.display = 'flex';
        document.getElementById('capturePreviewContainer').style.display = 'none';
    }

    // Submit captured photo
    async function submitCameraPhoto() {
        try {
            if (!capturedBlob) {
                alert('Tidak ada foto yang ditangkap');
                return;
            }
            
            const bukuId = document.getElementById('bukuId').value;
            const formData = new FormData();
            formData.append('cover', capturedBlob, `cover_${Date.now()}.jpg`);
            
            const response = await fetch(`{{ url('/petugas/buku') }}/${bukuId}/upload-cover`, {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.content || '{{ csrf_token() }}'
                },
                body: formData
            });
            
            const data = await response.json();
            
            if (data.success) {
                alert('Cover buku berhasil diperbarui!');
                stopCamera();
                closeCoverModal();
                location.reload();
            } else {
                alert(data.message || 'Gagal mengupload cover');
            }
        } catch (error) {
            console.error('Upload error:', error);
            alert('Terjadi kesalahan saat mengupload cover');
        }
    }

    // Tab switching for cover modal
    function switchCoverTab(event, tabName) {
        event.preventDefault();
        
        // Get all tab buttons in cover modal
        const tabButtons = document.querySelectorAll('.cover-modal .tab-btn');
        
        // Remove active class from all buttons
        tabButtons.forEach(btn => {
            btn.style.borderBottom = '3px solid transparent';
            btn.style.color = '#999';
        });
        
        // Add active class to clicked button
        event.target.closest('.tab-btn').style.borderBottom = '3px solid #2e8b57';
        event.target.closest('.tab-btn').style.color = '#2e8b57';
        
        // Hide all tabs
        document.getElementById('fileUploadTab').style.display = 'none';
        document.getElementById('cameraTab').style.display = 'none';
        
        // Show selected tab
        if (tabName === 'file') {
            document.getElementById('fileUploadTab').style.display = 'block';
        } else if (tabName === 'camera') {
            document.getElementById('cameraTab').style.display = 'block';
        }
    }
</script>

@endsection
