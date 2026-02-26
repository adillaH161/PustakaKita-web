

<?php $__env->startSection('title', 'Kelola Buku'); ?>

<?php $__env->startSection('content'); ?>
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
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 30px;
        padding-bottom: 20px;
        border-bottom: 2px solid #d4af37;
    }

    .page-title {
        font-size: 28px;
        font-weight: 700;
        color: #1a3a3a;
        display: flex;
        align-items: center;
        gap: 12px;
    }

    .page-title i {
        color: #d4af37;
        font-size: 32px;
    }

    .btn-primary {
        background: linear-gradient(135deg, #d4af37 0%, #e8c547 100%);
        color: #1a3a3a;
        padding: 12px 24px;
        border: none;
        border-radius: 8px;
        font-weight: 600;
        cursor: pointer;
        transition: all 0.3s ease;
        display: flex;
        align-items: center;
        gap: 8px;
    }

    .btn-primary:hover {
        transform: translateY(-2px);
        box-shadow: 0 6px 20px rgba(212, 175, 55, 0.3);
    }

    .search-box {
        margin-bottom: 25px;
    }

    .search-input {
        width: 100%;
        max-width: 400px;
        padding: 12px 16px;
        border: 2px solid #e0e0e0;
        border-radius: 8px;
        font-size: 14px;
        transition: all 0.3s ease;
    }

    .search-input:focus {
        outline: none;
        border-color: #d4af37;
        box-shadow: 0 0 10px rgba(212, 175, 55, 0.1);
    }

    .table-wrapper {
        overflow-x: auto;
        border-radius: 8px;
        box-shadow: 0 2px 8px rgba(0, 0, 0, 0.05);
    }

    table {
        width: 100%;
        border-collapse: collapse;
        font-size: 14px;
    }

    thead {
        background: linear-gradient(135deg, #1a3a3a 0%, #2a5a5a 100%);
        color: white;
    }

    th {
        padding: 16px;
        text-align: left;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }

    td {
        padding: 16px;
        border-bottom: 1px solid #f0f0f0;
        color: #333;
    }

    tbody tr:hover {
        background-color: #f8f9fa;
    }

    .badge {
        display: inline-block;
        padding: 8px 12px;
        border-radius: 6px;
        font-weight: 600;
        font-size: 12px;
        display: flex;
        align-items: center;
        gap: 6px;
        width: fit-content;
    }

    .badge-stok-good {
        background-color: #d4edda;
        color: #155724;
    }

    .badge-stok-low {
        background-color: #fff3cd;
        color: #856404;
    }

    .badge-stok-out {
        background-color: #f8d7da;
        color: #721c24;
    }

    .action-buttons {
        display: flex;
        gap: 8px;
        flex-wrap: wrap;
    }

    .btn-edit, .btn-delete, .btn-chapters {
        padding: 8px 12px;
        border: none;
        border-radius: 6px;
        font-size: 12px;
        font-weight: 600;
        cursor: pointer;
        transition: all 0.3s ease;
        display: flex;
        align-items: center;
        gap: 5px;
    }

    .btn-edit {
        background-color: #4caf50;
        color: white;
    }

    .btn-edit:hover {
        background-color: #45a049;
        transform: translateY(-2px);
    }

    .btn-chapters {
        background-color: #2196F3;
        color: white;
        text-decoration: none;
    }

    .btn-chapters:hover {
        background-color: #0b7dda;
        transform: translateY(-2px);
    }

    .btn-delete {
        background-color: #f44336;
        color: white;
    }

    .btn-delete:hover {
        background-color: #da190b;
        transform: translateY(-2px);
    }

    .empty-state {
        text-align: center;
        padding: 60px 20px;
        color: #999;
    }

    .empty-state i {
        font-size: 64px;
        color: #ddd;
        margin-bottom: 20px;
    }

    @media (max-width: 768px) {
        .page-header {
            flex-direction: column;
            gap: 15px;
        }

        table {
            font-size: 12px;
        }

        th, td {
            padding: 12px;
        }

        .action-buttons {
            flex-direction: column;
        }
    }
</style>

<div class="page-wrapper">
    <?php if(session('success')): ?>
        <div style="background-color: #d4edda; color: #155724; padding: 16px; border-radius: 8px; margin-bottom: 20px; display: flex; align-items: center; gap: 12px;">
            <i class="fas fa-check-circle"></i> <?php echo e(session('success')); ?>

        </div>
    <?php endif; ?>

    <div class="page-header">
        <h1 class="page-title">
            <i class="fas fa-book-open"></i>
            Kelola Buku
        </h1>
        <button class="btn-primary" onclick="openAddBukuModal()">
            <i class="fas fa-plus"></i>
            Tambah Buku
        </button>
    </div>

    <div class="search-box">
        <input type="text" class="search-input" placeholder="Cari buku berdasarkan judul atau pengarang...">
    </div>

    <div class="table-wrapper">
        <table>
            <thead>
                <tr>
                    <th>No</th>
                    <th>Judul</th>
                    <th>Pengarang</th>
                    <th>Penerbit</th>
                    <th>Stok</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php $__empty_1 = true; $__currentLoopData = $books ?? []; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $book): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <tr>
                        <td><?php echo e($loop->iteration); ?></td>
                        <td><?php echo e($book->judul ?? '-'); ?></td>
                        <td><?php echo e($book->pengarang ?? '-'); ?></td>
                        <td><?php echo e($book->penerbit ?? '-'); ?></td>
                        <td>
                            <?php if(($book->stok ?? 0) > 5): ?>
                                <span class="badge badge-stok-good"><i class="fas fa-check-circle"></i> <?php echo e($book->stok); ?> Pcs</span>
                            <?php elseif(($book->stok ?? 0) > 0): ?>
                                <span class="badge badge-stok-low"><i class="fas fa-exclamation-circle"></i> <?php echo e($book->stok); ?> Pcs</span>
                            <?php else: ?>
                                <span class="badge badge-stok-out"><i class="fas fa-times-circle"></i> Habis</span>
                            <?php endif; ?>
                        </td>
                        <td>
                            <div class="action-buttons">
                                <button class="btn-edit" 
                                    data-buku-id="<?php echo e($book->id); ?>"
                                    data-buku-judul="<?php echo e(htmlspecialchars($book->judul, ENT_QUOTES, 'UTF-8')); ?>"
                                    data-buku-pengarang="<?php echo e(htmlspecialchars($book->pengarang, ENT_QUOTES, 'UTF-8')); ?>"
                                    data-buku-penerbit="<?php echo e(htmlspecialchars($book->penerbit, ENT_QUOTES, 'UTF-8')); ?>"
                                    data-buku-stok="<?php echo e($book->stok); ?>"
                                    data-buku-kategori="<?php echo e($book->kategori_id); ?>"
                                    data-buku-cover="<?php echo e($book->cover); ?>"
                                    data-buku-deskripsi="<?php echo e(htmlspecialchars($book->deskripsi ?? '', ENT_QUOTES, 'UTF-8')); ?>">
                                    <i class="fas fa-edit"></i> Edit
                                </button>
                                <a href="<?php echo e(route('admin.chapter.edit', $book->id)); ?>" class="btn-chapters"><i class="fas fa-book-open"></i> Chapters</a>
                                <form action="<?php echo e(route('admin.deleteBuku', $book->id)); ?>" method="POST" style="display: inline;" onsubmit="showConfirmModal('Yakin ingin menghapus buku ini?', this); return false;">
                                    <?php echo csrf_field(); ?>
                                    <?php echo method_field('DELETE'); ?>
                                    <button type="submit" class="btn-delete"><i class="fas fa-trash"></i> Hapus</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <tr>
                        <td colspan="6">
                            <div class="empty-state">
                                <i class="fas fa-book"></i>
                                <p>Belum ada buku</p>
                            </div>
                        </td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>

    <!-- PAGINATION -->
    <?php if($books->hasPages()): ?>
        <div style="margin-top: 30px; display: flex; justify-content: center; gap: 8px; flex-wrap: wrap;">
            <?php echo e($books->links('pagination::bootstrap-4')); ?>

        </div>
    <?php endif; ?>
</div>

<style>
    .modal {
        display: none;
        position: fixed;
        z-index: 1000;
        left: 0;
        top: 0;
        width: 100%;
        height: 100%;
        background-color: rgba(0, 0, 0, 0.5);
        animation: fadeIn 0.3s ease;
        overflow-y: auto;
        padding: 20px;
    }

    @keyframes fadeIn {
        from { opacity: 0; }
        to { opacity: 1; }
    }

    .modal-content {
        background-color: white;
        margin: 2% auto;
        padding: 30px;
        border-radius: 12px;
        width: 90%;
        max-width: 500px;
        max-height: 85vh;
        overflow-y: auto;
        box-shadow: 0 10px 40px rgba(0, 0, 0, 0.2);
        animation: slideDown 0.3s ease;
    }

    @keyframes slideDown {
        from { transform: translateY(-50px); opacity: 0; }
        to { transform: translateY(0); opacity: 1; }
    }

    .close-modal {
        color: #aaa;
        float: right;
        font-size: 28px;
        font-weight: bold;
        cursor: pointer;
        transition: color 0.3s ease;
    }

    .close-modal:hover {
        color: #d4af37;
    }

    .modal h2 {
        color: #1a3a3a;
        margin-bottom: 20px;
        display: flex;
        align-items: center;
        gap: 10px;
        font-size: 24px;
    }

    .form-group {
        margin-bottom: 20px;
    }

    .form-group label {
        display: block;
        color: #1a3a3a;
        font-weight: 600;
        margin-bottom: 8px;
        font-size: 14px;
    }

    .form-group input,
    .form-group select,
    .form-group textarea {
        width: 100%;
        padding: 12px;
        border: 2px solid #e0e0e0;
        border-radius: 6px;
        font-size: 14px;
        transition: all 0.3s ease;
        font-family: inherit;
    }

    .form-group input:focus,
    .form-group select:focus,
    .form-group textarea:focus {
        outline: none;
        border-color: #d4af37;
        box-shadow: 0 0 10px rgba(212, 175, 55, 0.2);
    }

    .form-group textarea {
        resize: vertical;
        min-height: 80px;
    }

    .modal-footer {
        display: flex;
        justify-content: flex-end;
        gap: 12px;
        margin-top: 25px;
        padding-top: 20px;
        border-top: 1px solid #f0f0f0;
    }

    .btn-cancel {
        background-color: #f0f0f0;
        color: #333;
        padding: 12px 24px;
        border: none;
        border-radius: 6px;
        cursor: pointer;
        font-weight: 600;
        transition: all 0.3s ease;
    }

    .btn-cancel:hover {
        background-color: #e0e0e0;
    }

    .btn-submit {
        background: linear-gradient(135deg, #d4af37 0%, #e8c547 100%);
        color: #1a3a3a;
        padding: 12px 24px;
        border: none;
        border-radius: 6px;
        cursor: pointer;
        font-weight: 600;
        transition: all 0.3s ease;
    }

    .btn-submit:hover {
        transform: translateY(-2px);
        box-shadow: 0 6px 20px rgba(212, 175, 55, 0.3);
    }
</style>

<!-- Add Buku Modal -->
<div id="addBukuModal" class="modal">
    <div class="modal-content">
        <span class="close-modal" onclick="closeAddBukuModal()">&times;</span>
        <h2>
            <i class="fas fa-plus-circle" style="color: #d4af37;"></i>
            Tambah Buku Baru
        </h2>
        <form id="addBukuForm" action="<?php echo e(route('admin.addBuku')); ?>" method="POST" enctype="multipart/form-data" onsubmit="submitAddBukuForm(event)">
            <?php echo csrf_field(); ?>
            <div class="form-group">
                <label for="judul">Judul Buku</label>
                <input type="text" id="judul" name="judul" required placeholder="Masukkan judul buku">
            </div>
            <div class="form-group">
                <label for="pengarang">Pengarang</label>
                <input type="text" id="pengarang" name="pengarang" required placeholder="Masukkan nama pengarang">
            </div>
            <div class="form-group">
                <label for="penerbit">Penerbit</label>
                <input type="text" id="penerbit" name="penerbit" required placeholder="Masukkan nama penerbit">
            </div>
            <div class="form-group">
                <label for="kategori_id">Kategori</label>
                <select id="kategori_id" name="kategori_id" required>
                    <option value="">-- Pilih Kategori --</option>
                    <?php
                        $kategoris = \App\Models\Kategori::all();
                    ?>
                    <?php $__currentLoopData = $kategoris; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $kategori): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <option value="<?php echo e($kategori->id); ?>"><?php echo e($kategori->nama); ?></option>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </select>
            </div>
            <div class="form-group">
                <label for="stok">Stok</label>
                <input type="number" id="stok" name="stok" required min="0" placeholder="Masukkan jumlah stok">
            </div>
            <div class="form-group">
                <label for="cover">Cover Buku</label>
                <div id="dropZone" style="border: 2px dashed #d4af37; border-radius: 8px; padding: 30px; text-align: center; cursor: pointer; background: #f9f9f9; transition: all 0.3s;" 
                     onmouseover="this.style.background='#fffef5'" onmouseout="this.style.background='#f9f9f9'">
                    <i class="fas fa-cloud-upload-alt" style="font-size: 40px; color: #d4af37; margin-bottom: 10px;"></i>
                    <p style="margin: 10px 0; font-weight: 600; color: #333;">Drag & Drop File Di Sini</p>
                    <p style="margin: 5px 0; color: #999; font-size: 14px;">atau klik untuk memilih</p>
                    <small style="color: #999; display: block; margin-top: 10px;">Format: JPG, PNG, GIF (Maksimal 2MB)</small>
                </div>
                <input type="file" id="cover" name="cover" accept="image/*" style="display: none;">
                <div id="coverPreview" style="margin-top: 15px;"></div>
            </div>
            <div class="form-group">
                <label for="deskripsi">Sinopsis</label>
                <textarea id="deskripsi" name="deskripsi" placeholder="Masukkan sinopsis atau deskripsi singkat buku"></textarea>
            </div>
            <div class="form-group">
                <label for="story_file">File Cerita (Optional)</label>
                <div id="storyDropZone" style="border: 2px dashed #d4af37; border-radius: 8px; padding: 30px; text-align: center; cursor: pointer; background: #f9f9f9; transition: all 0.3s;" 
                     onmouseover="this.style.background='#fffef5'" onmouseout="this.style.style.background='#f9f9f9'">
                    <i class="fas fa-file-upload" style="font-size: 40px; color: #d4af37; margin-bottom: 10px;"></i>
                    <p style="margin: 10px 0; font-weight: 600; color: #333;">Drag & Drop File Cerita Di Sini</p>
                    <p style="margin: 5px 0; color: #999; font-size: 14px;">atau klik untuk memilih</p>
                    <small style="color: #999; display: block; margin-top: 10px;">Format: TXT, DOCX (Maksimal 10MB)</small>
                    <small style="color: #d4af37; display: block; margin-top: 5px; font-style: italic;">💡 PDF support akan segera ditambahkan</small>
                </div>
                <input type="file" id="story_file" name="story_file" accept=".txt,.docx,.pdf" style="display: none;">
                <div id="storyFileInfo" style="margin-top: 15px; padding: 12px; background: #f0f0f0; border-radius: 6px; display: none;">
                    <p style="margin: 0; font-size: 14px; color: #333;"><strong>File terpilih:</strong> <span id="storyFileName"></span></p>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn-cancel" onclick="closeAddBukuModal()">Batal</button>
                <button type="submit" class="btn-submit">Tambah Buku</button>
            </div>
        </form>
    </div>
</div>

<!-- Edit Buku Modal -->
<div id="editBukuModal" class="modal">
    <div class="modal-content">
        <span class="close-modal" onclick="closeEditBukuModal()">&times;</span>
        <h2>
            <i class="fas fa-edit" style="color: #d4af37;"></i>
            Edit Buku
        </h2>
        <form id="editBukuForm" method="POST" enctype="multipart/form-data" onsubmit="submitEditBukuForm(event)">
            <?php echo csrf_field(); ?>
            <?php echo method_field('PUT'); ?>
            <div class="form-group">
                <label for="editJudul">Judul Buku</label>
                <input type="text" id="editJudul" name="judul" required>
            </div>
            <div class="form-group">
                <label for="editPengarang">Pengarang</label>
                <input type="text" id="editPengarang" name="pengarang" required>
            </div>
            <div class="form-group">
                <label for="editPenerbit">Penerbit</label>
                <input type="text" id="editPenerbit" name="penerbit" required>
            </div>
            <div class="form-group">
                <label for="editKategori">Kategori</label>
                <select id="editKategori" name="kategori_id" required>
                    <?php
                        $kategoris = \App\Models\Kategori::all();
                    ?>
                    <?php $__currentLoopData = $kategoris; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $kategori): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <option value="<?php echo e($kategori->id); ?>"><?php echo e($kategori->nama); ?></option>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </select>
            </div>
            <div class="form-group">
                <label for="editStok">Stok</label>
                <input type="number" id="editStok" name="stok" required min="0">
            </div>
            <div class="form-group">
                <label for="editCover">Cover Buku</label>
                <div id="editDropZone" style="border: 2px dashed #d4af37; border-radius: 8px; padding: 20px; text-align: center; cursor: pointer; background: #f9f9f9; transition: all 0.3s;" 
                     onmouseover="this.style.background='#fffef5'" onmouseout="this.style.background='#f9f9f9'">
                    <i class="fas fa-cloud-upload-alt" style="font-size: 30px; color: #d4af37; margin-bottom: 8px;"></i>
                    <p style="margin: 8px 0; font-weight: 600; color: #333;">Drag file di sini atau klik</p>
                    <small style="color: #999;">Format: JPG, PNG, GIF (Maksimal 2MB)</small>
                </div>
                <input type="file" id="editCover" name="cover" accept="image/*" style="display: none;">
                <div id="editCoverPreview" style="margin-top: 10px;"></div>
            </div>
            <div class="form-group">
                <label for="editDeskripsi">Sinopsis</label>
                <textarea id="editDeskripsi" name="deskripsi" placeholder="Masukkan sinopsis atau deskripsi singkat buku"></textarea>
            </div>
            <div class="form-group">
                <label for="editStoryFile">File Cerita (Optional)</label>
                <p style="font-size: 13px; color: #666; margin: 8px 0;">Upload file cerita baru untuk mengganti cerita lama</p>
                <div id="editStoryDropZone" style="border: 2px dashed #d4af37; border-radius: 8px; padding: 20px; text-align: center; cursor: pointer; background: #f9f9f9; transition: all 0.3s;" 
                     onmouseover="this.style.background='#fffef5'" onmouseout="this.style.background='#f9f9f9'">
                    <i class="fas fa-file-upload" style="font-size: 30px; color: #d4af37; margin-bottom: 8px;"></i>
                    <p style="margin: 8px 0; font-weight: 600; color: #333;">Drag file di sini atau klik</p>
                    <small style="color: #999;">Format: TXT, DOCX, PDF (Maksimal 10MB)</small>
                </div>
                <input type="file" id="editStoryFile" name="story_file" accept=".txt,.docx,.pdf" style="display: none;">
                <div id="editStoryFileInfo" style="margin-top: 15px; padding: 12px; background: #f0f0f0; border-radius: 6px; display: none;">
                    <p style="margin: 0; font-size: 14px; color: #333;"><strong>File terpilih:</strong> <span id="editStoryFileName"></span></p>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn-cancel" onclick="closeEditBukuModal()">Batal</button>
                <button type="submit" class="btn-submit">Simpan Perubahan</button>
            </div>
        </form>
    </div>
</div>

<script>
    function openAddBukuModal() {
        document.getElementById('addBukuModal').style.display = 'block';
    }

    function closeAddBukuModal() {
        document.getElementById('addBukuModal').style.display = 'none';
    }

    function submitAddBukuForm(event) {
        event.preventDefault();
        
        const form = document.getElementById('addBukuForm');
        
        // Validate form fields before submission
        const requiredFields = ['judul', 'pengarang', 'penerbit', 'kategori_id', 'stok'];
        let allFieldsValid = true;
        
        for (let field of requiredFields) {
            const element = document.getElementById(field);
            const value = element ? element.value : '';
            console.log(`Field ${field}: "${value}" (valid: ${!!value})`);
            if (!value) {
                console.warn(`❌ Field ${field} is empty!`);
                allFieldsValid = false;
            }
        }
        
        if (!allFieldsValid) {
            alert('❌ Mohon isi semua field yang wajib diisi:\n- Judul\n- Pengarang\n- Penerbit\n- Kategori\n- Stok');
            return;
        }
        
        const formData = new FormData(form);
        const token = document.querySelector('input[name="_token"]').value;

        // Disable submit button
        const submitBtn = form.querySelector('button[type="submit"]');
        submitBtn.disabled = true;
        submitBtn.textContent = 'Loading...';

        // Log FormData contents for debugging
        console.log('📤 FormData being sent:');
        let dataCount = 0;
        for (let [key, value] of formData.entries()) {
            if (value instanceof File) {
                console.log(`  ${key}: File(${value.name}, ${value.size} bytes)`);
            } else {
                console.log(`  ${key}: ${value}`);
            }
            dataCount++;
        }
        console.log(`Total entries: ${dataCount}`);
        
        if (dataCount === 0) {
            console.error('❌ FormData is EMPTY!');
            alert('❌ Error: FormData kosong!\nMohon isi field yang diperlukan dan coba lagi.');
            submitBtn.disabled = false;
            submitBtn.textContent = 'Tambah Buku';
            return;
        }

        console.log(`📨 Sending POST to: ${form.action}`);
        console.log('Headers:', { 'X-CSRF-TOKEN': 'present', 'Accept': 'application/json' });

        fetch(form.action, {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': token,
                'Accept': 'application/json'
                // NOTE: Do NOT set Content-Type header - let browser set it for FormData
            },
            body: formData
        })
        .then(response => {
            console.log(`📥 Response status: ${response.status}`);
            
            if (response.status === 419) {
                alert('⚠️ Session Expired! Silakan refresh halaman dan coba lagi.');
                location.reload();
                throw new Error('419 - Page Expired');
            }
            return response.json().then(data => {
                console.log('Response data:', data);
                return { status: response.status, data };
            });
        })
        .then(result => {
            const { status, data } = result;
            
            if (status === 201 || status === 200) {
                // Success
                alert('✅ ' + data.message);
                closeAddBukuModal();
                form.reset();
                setTimeout(() => location.reload(), 500);
            } else if (status === 422) {
                // Validation error
                let errorMsg = 'Validasi gagal:\n\n';
                if (data.errors) {
                    for (let field in data.errors) {
                        errorMsg += `${field}: ${data.errors[field].join(', ')}\n`;
                    }
                }
                console.error('Validation errors:', data.errors);
                alert(errorMsg);
                submitBtn.disabled = false;
                submitBtn.textContent = 'Tambah Buku';
            } else {
                throw new Error(data.message || 'Terjadi kesalahan saat menambah buku');
            }
        })
        .catch(error => {
            console.error('❌ Error:', error);
            if (error.message !== '419 - Page Expired') {
                alert('❌ Error: ' + error.message);
            }
            submitBtn.disabled = false;
            submitBtn.textContent = 'Tambah Buku';
        });
    }

    function openEditBukuModal(bukuId, judul, pengarang, penerbit, stok, kategoriId, cover, deskripsi) {
        // Set form values
        document.getElementById('editJudul').value = judul || '';
        document.getElementById('editPengarang').value = pengarang || '';
        document.getElementById('editPenerbit').value = penerbit || '';
        document.getElementById('editStok').value = stok || '';
        document.getElementById('editKategori').value = kategoriId || '';
        document.getElementById('editDeskripsi').value = deskripsi || '';
        document.getElementById('editBukuForm').action = `/admin/buku/${bukuId}`;
        
        // Handle cover preview
        const coverPreview = document.getElementById('editCoverPreview');
        if (cover && coverPreview) {
            const coverUrl = `/storage/buku/${cover}`;
            coverPreview.innerHTML = `<img src="${coverUrl}" style="max-width: 100px; max-height: 150px; border-radius: 4px; margin-top: 10px;">`;
        } else if (coverPreview) {
            coverPreview.innerHTML = '';
        }
        
        // Reset file inputs
        const coverInput = document.getElementById('editCover');
        if (coverInput) coverInput.value = '';
        
        const storyFileInput = document.getElementById('editStoryFile');
        if (storyFileInput) storyFileInput.value = '';
        
        const storyFileInfo = document.getElementById('editStoryFileInfo');
        if (storyFileInfo) storyFileInfo.style.display = 'none';
        
        // Show modal
        document.getElementById('editBukuModal').style.display = 'block';
    }

    function closeEditBukuModal() {
        document.getElementById('editBukuModal').style.display = 'none';
    }

    function submitEditBukuForm(event) {
        event.preventDefault();
        
        const form = document.getElementById('editBukuForm');
        
        // Validate form fields before submission
        const requiredFields = ['editJudul', 'editPengarang', 'editPenerbit', 'editKategori', 'editStok'];
        let allFieldsValid = true;
        
        for (let fieldId of requiredFields) {
            const element = document.getElementById(fieldId);
            const value = element ? element.value : '';
            console.log(`Field ${fieldId}: "${value}" (valid: ${!!value})`);
            if (!value) {
                console.warn(`❌ Field ${fieldId} is empty!`);
                allFieldsValid = false;
            }
        }
        
        if (!allFieldsValid) {
            alert('❌ Mohon isi semua field yang wajib diisi:\n- Judul\n- Pengarang\n- Penerbit\n- Kategori\n- Stok');
            return;
        }
        
        const formData = new FormData(form);
        const token = document.querySelector('input[name="_token"]').value;

        // Disable submit button
        const submitBtn = form.querySelector('button[type="submit"]');
        submitBtn.disabled = true;
        submitBtn.textContent = 'Loading...';

        // Log FormData contents for debugging
        console.log('📤 FormData being sent:');
        let dataCount = 0;
        for (let [key, value] of formData.entries()) {
            if (value instanceof File) {
                console.log(`  ${key}: File(${value.name}, ${value.size} bytes)`);
            } else {
                console.log(`  ${key}: ${value}`);
            }
            dataCount++;
        }
        console.log(`Total entries: ${dataCount}`);

        console.log(`📨 Sending PUT to: ${form.action}`);
        console.log('Headers:', { 'X-CSRF-TOKEN': 'present', 'Accept': 'application/json' });

        fetch(form.action, {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': token,
                'Accept': 'application/json'
                // NOTE: Do NOT set Content-Type header - let browser set it for FormData
            },
            body: formData
        })
        .then(response => {
            console.log(`📥 Response status: ${response.status}`);
            
            if (response.status === 419) {
                alert('⚠️ Session Expired! Silakan refresh halaman dan coba lagi.');
                location.reload();
                throw new Error('419 - Page Expired');
            }
            return response.json().then(data => {
                console.log('Response data:', data);
                return { status: response.status, data };
            });
        })
        .then(result => {
            const { status, data } = result;
            
            if (status === 200 || status === 201 || data.success) {
                // Success
                alert('✅ ' + data.message);
                closeEditBukuModal();
                form.reset();
                setTimeout(() => location.reload(), 500);
            } else if (status === 422) {
                // Validation error
                let errorMsg = 'Validasi gagal:\n\n';
                if (data.errors) {
                    for (let field in data.errors) {
                        errorMsg += `${field}: ${data.errors[field].join(', ')}\n`;
                    }
                }
                console.error('Validation errors:', data.errors);
                alert(errorMsg);
                submitBtn.disabled = false;
                submitBtn.textContent = 'Simpan Perubahan';
            } else {
                throw new Error(data.message || 'Terjadi kesalahan saat menyimpan buku');
            }
        })
        .catch(error => {
            console.error('❌ Error:', error);
            if (error.message !== '419 - Page Expired') {
                alert('❌ Error: ' + error.message);
            }
            submitBtn.disabled = false;
            submitBtn.textContent = 'Simpan Perubahan';
        });
    }

    window.onclick = function(event) {
        const addBukuModal = document.getElementById('addBukuModal');
        const editBukuModal = document.getElementById('editBukuModal');
        
        if (event.target === addBukuModal) {
            addBukuModal.style.display = 'none';
        }
        if (event.target === editBukuModal) {
            editBukuModal.style.display = 'none';
        }
    }

    document.querySelectorAll('.btn-edit').forEach(button => {
        button.addEventListener('click', function(e) {
            e.preventDefault();
            const bukuId = this.dataset.bukuId;
            const judul = this.dataset.bukuJudul;
            const pengarang = this.dataset.bukuPengarang;
            const penerbit = this.dataset.bukuPenerbit;
            const stok = this.dataset.bukuStok;
            const kategoriId = this.dataset.bukuKategori;
            const cover = this.dataset.bukuCover;
            const deskripsi = this.dataset.bukuDeskripsi;
            
            openEditBukuModal(bukuId, judul, pengarang, penerbit, stok, kategoriId, cover, deskripsi);
        });
    });

    document.querySelector('.search-input').addEventListener('keyup', function() {
        const searchTerm = this.value.toLowerCase();
        const table = document.querySelector('table tbody');
        const rows = table.getElementsByTagName('tr');

        for (let row of rows) {
            const cells = row.getElementsByTagName('td');
            let found = false;

            for (let cell of cells) {
                if (cell.textContent.toLowerCase().includes(searchTerm)) {
                    found = true;
                    break;
                }
            }

            row.style.display = found ? '' : 'none';
        }
    });

    // Preview image when file is selected in edit modal
    document.getElementById('editCover').addEventListener('change', function(e) {
        const file = e.target.files[0];
        const preview = document.getElementById('editCoverPreview');
        
        if (file) {
            const reader = new FileReader();
            reader.onload = function(event) {
                preview.innerHTML = `<img src="${event.target.result}" style="max-width: 100px; max-height: 150px; border-radius: 4px;">`;
            };
            reader.readAsDataURL(file);
        }
    });

    // ==========================================
    // DRAG & DROP FOR ADD BUKU MODAL
    // ==========================================
    const dropZone = document.getElementById('dropZone');
    const coverInput = document.getElementById('cover');
    const coverPreview = document.getElementById('coverPreview');

    // Click to open file picker
    dropZone.addEventListener('click', () => coverInput.click());

    // Drag over
    dropZone.addEventListener('dragover', (e) => {
        e.preventDefault();
        dropZone.style.borderColor = '#e8c547';
        dropZone.style.background = '#fffef5';
    });

    dropZone.addEventListener('dragleave', () => {
        dropZone.style.borderColor = '#d4af37';
        dropZone.style.background = '#f9f9f9';
    });

    // Drop
    dropZone.addEventListener('drop', (e) => {
        e.preventDefault();
        dropZone.style.borderColor = '#d4af37';
        dropZone.style.background = '#f9f9f9';
        
        const files = e.dataTransfer.files;
        if (files.length > 0) {
            coverInput.files = files;
            showCoverPreview(files[0], coverPreview);
        }
    });

    // Handle file selection
    coverInput.addEventListener('change', (e) => {
        if (e.target.files.length > 0) {
            showCoverPreview(e.target.files[0], coverPreview);
        }
    });

    // ==========================================
    // DRAG & DROP FOR EDIT BUKU MODAL
    // ==========================================
    const editDropZone = document.getElementById('editDropZone');
    const editCoverInput = document.getElementById('editCover');
    const editCoverPreview = document.getElementById('editCoverPreview');

    // Click to open file picker
    editDropZone.addEventListener('click', () => editCoverInput.click());

    // Drag over
    editDropZone.addEventListener('dragover', (e) => {
        e.preventDefault();
        editDropZone.style.borderColor = '#e8c547';
        editDropZone.style.background = '#fffef5';
    });

    editDropZone.addEventListener('dragleave', () => {
        editDropZone.style.borderColor = '#d4af37';
        editDropZone.style.background = '#f9f9f9';
    });

    // Drop
    editDropZone.addEventListener('drop', (e) => {
        e.preventDefault();
        editDropZone.style.borderColor = '#d4af37';
        editDropZone.style.background = '#f9f9f9';
        
        const files = e.dataTransfer.files;
        if (files.length > 0) {
            editCoverInput.files = files;
            showCoverPreview(files[0], editCoverPreview);
        }
    });

    // Handle file selection
    editCoverInput.addEventListener('change', (e) => {
        if (e.target.files.length > 0) {
            showCoverPreview(e.target.files[0], editCoverPreview);
        }
    });

    // ==========================================
    // PREVIEW HELPER FUNCTION
    // ==========================================
    function showCoverPreview(file, previewElement) {
        if (!file.type.startsWith('image/')) {
            alert('❌ File harus berupa gambar (JPG, PNG, GIF)');
            return;
        }

        if (file.size > 2 * 1024 * 1024) {
            alert('❌ Ukuran file maksimal 2MB');
            return;
        }

        const reader = new FileReader();
        reader.onload = function(event) {
            previewElement.innerHTML = `
                <div style="padding: 15px; background: #f0f0f0; border-radius: 8px; text-align: center;">
                    <img src="${event.target.result}" style="max-width: 150px; max-height: 200px; border-radius: 4px; box-shadow: 0 2px 8px rgba(0,0,0,0.1);">
                    <p style="margin-top: 10px; font-size: 13px; color: #666;">
                        <strong>${file.name}</strong> (${(file.size / 1024).toFixed(2)} KB)
                    </p>
                </div>
            `;
        };
        reader.readAsDataURL(file);
    }

    // ==========================================
    // DRAG & DROP FOR STORY FILE (ADD MODAL)
    // ==========================================
    const storyDropZone = document.getElementById('storyDropZone');
    const storyFileInput = document.getElementById('story_file');
    const storyFileInfo = document.getElementById('storyFileInfo');
    const storyFileName = document.getElementById('storyFileName');

    // Click to open file picker
    storyDropZone.addEventListener('click', () => storyFileInput.click());

    // Drag over
    storyDropZone.addEventListener('dragover', (e) => {
        e.preventDefault();
        storyDropZone.style.borderColor = '#e8c547';
        storyDropZone.style.background = '#fffef5';
    });

    storyDropZone.addEventListener('dragleave', () => {
        storyDropZone.style.borderColor = '#d4af37';
        storyDropZone.style.background = '#f9f9f9';
    });

    // Drop
    storyDropZone.addEventListener('drop', (e) => {
        e.preventDefault();
        storyDropZone.style.borderColor = '#d4af37';
        storyDropZone.style.background = '#f9f9f9';
        
        const files = e.dataTransfer.files;
        if (files.length > 0) {
            storyFileInput.files = files;
            showStoryFileInfo(files[0], storyFileInfo, storyFileName);
        }
    });

    // Handle file selection
    storyFileInput.addEventListener('change', (e) => {
        if (e.target.files.length > 0) {
            showStoryFileInfo(e.target.files[0], storyFileInfo, storyFileName);
        }
    });

    // ==========================================
    // DRAG & DROP FOR STORY FILE (EDIT MODAL)
    // ==========================================
    const editStoryDropZone = document.getElementById('editStoryDropZone');
    const editStoryFileInput = document.getElementById('editStoryFile');
    const editStoryFileInfo = document.getElementById('editStoryFileInfo');
    const editStoryFileName = document.getElementById('editStoryFileName');

    // Click to open file picker
    editStoryDropZone.addEventListener('click', () => editStoryFileInput.click());

    // Drag over
    editStoryDropZone.addEventListener('dragover', (e) => {
        e.preventDefault();
        editStoryDropZone.style.borderColor = '#e8c547';
        editStoryDropZone.style.background = '#fffef5';
    });

    editStoryDropZone.addEventListener('dragleave', () => {
        editStoryDropZone.style.borderColor = '#d4af37';
        editStoryDropZone.style.background = '#f9f9f9';
    });

    // Drop
    editStoryDropZone.addEventListener('drop', (e) => {
        e.preventDefault();
        editStoryDropZone.style.borderColor = '#d4af37';
        editStoryDropZone.style.background = '#f9f9f9';
        
        const files = e.dataTransfer.files;
        if (files.length > 0) {
            editStoryFileInput.files = files;
            showStoryFileInfo(files[0], editStoryFileInfo, editStoryFileName);
        }
    });

    // Handle file selection
    editStoryFileInput.addEventListener('change', (e) => {
        if (e.target.files.length > 0) {
            showStoryFileInfo(e.target.files[0], editStoryFileInfo, editStoryFileName);
        }
    });

    function showStoryFileInfo(file, infoElement, fileNameElement) {
        const allowedExtensions = ['txt', 'docx', 'pdf'];
        const fileExtension = file.name.split('.').pop().toLowerCase();
        
        if (!allowedExtensions.includes(fileExtension)) {
            alert('❌ File harus berupa TXT, DOCX, atau PDF');
            file.value = '';
            return;
        }

        if (file.size > 10 * 1024 * 1024) {
            alert('❌ Ukuran file maksimal 10MB');
            file.value = '';
            return;
        }

        fileNameElement.textContent = file.name + ' (' + (file.size / 1024 / 1024).toFixed(2) + ' MB)';
        infoElement.style.display = 'block';
    }
</script>
<?php $__env->stopSection(); ?>


<?php echo $__env->make('layouts.admin', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\aplikasi-digital\resources\views/admin/buku/index.blade.php ENDPATH**/ ?>