

<?php $__env->startSection('title', 'Kelola Chapter - ' . $buku->judul); ?>

<?php $__env->startSection('content'); ?>
<div class="page-wrapper">
    <div class="page-header">
        <h1 class="page-title">
            <i class="fa-solid fa-book-open"></i> 
            Kelola Chapter Buku: <?php echo e($buku->judul); ?>

        </h1>
        <a href="<?php echo e(route('admin.buku')); ?>" class="btn-secondary">
            <i class="fa-solid fa-arrow-left"></i> Kembali
        </a>
    </div>

    <?php if($errors->any()): ?>
        <div class="alert alert-danger">
            <ul>
                <?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <li><?php echo e($error); ?></li>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </ul>
        </div>
    <?php endif; ?>

    <?php if(session('success')): ?>
        <div class="alert alert-success"><?php echo e(session('success')); ?></div>
    <?php endif; ?>

    <div class="content-section">
        <!-- Book Info -->
        <div class="book-info-card">
            <img src="<?php echo e($buku->cover ? asset('storage/buku/' . $buku->cover) : asset('images/default-book.jpg')); ?>" alt="<?php echo e($buku->judul); ?>" class="book-cover">
            <div class="book-details">
                <h2><?php echo e($buku->judul); ?></h2>
                <p class="author">Oleh: <?php echo e($buku->pengarang); ?></p>
                <p class="category">Kategori: <?php echo e($buku->kategori?->nama ?? 'Uncategorized'); ?></p>
                <p class="total-chapters">Total Halaman: <?php echo e($buku->chapters->count()); ?></p>
                <?php if($buku->chapters->count() > 0): ?>
                    <p class="total-chapters" style="color: #d4af37; font-weight: 600;">Halaman yang ada: <span style="color: #1a3a3a;"><?php echo e($buku->chapters->sortBy('page_number')->pluck('page_number')->implode(', ')); ?></span></p>
                <?php endif; ?>
            </div>
        </div>

        <!-- Quick Add Next Page Button -->
        <?php if($nextPageNumber <= 10): ?>
            <div style="margin-bottom: 20px;">
                <button class="btn-add-chapter" onclick="prepareNextPage(<?php echo e($nextPageNumber); ?>)">
                    <i class="fa-solid fa-arrow-right"></i> Tambah Halaman <?php echo e($nextPageNumber); ?>

                </button>
            </div>
        <?php endif; ?>

        <!-- Add New Chapter Button -->
        <div class="admin-actions">
            <button class="btn-add-chapter" onclick="toggleAddForm()">
                <i class="fa-solid fa-plus"></i> Tambah Chapter Manual
            </button>
            <button class="btn-upload-file" onclick="toggleUploadForm()">
                <i class="fa-solid fa-file-upload"></i> Upload File Cerita
            </button>
        </div>

        <!-- Upload Story File Form (Hidden by default) -->
        <div id="uploadStoryForm" class="chapter-form" style="display: none;">
            <h3>Upload File Cerita</h3>
            <form action="<?php echo e(route('admin.chapter.upload', $buku->id)); ?>" method="POST" enctype="multipart/form-data">
                <?php echo csrf_field(); ?>
                <div class="form-group">
                    <label for="story_file">Pilih File Cerita (TXT, DOCX, atau PDF):</label>
                    <input type="file" id="story_file" name="story_file" accept=".txt,.docx,.pdf" required class="form-control">
                    <small style="color: #666; margin-top: 5px; display: block;">
                        Format yang didukung: TXT, DOCX, PDF (Max 5MB)<br>
                        Format TXT: Gunakan separator "---" atau "====" untuk memisahkan setiap chapter
                    </small>
                </div>
                <div class="form-actions">
                    <button type="submit" class="btn-save"><i class="fa-solid fa-upload"></i> Upload</button>
                    <button type="button" class="btn-cancel" onclick="toggleUploadForm()"><i class="fa-solid fa-times"></i> Batal</button>
                </div>
            </form>
        </div>

        <!-- Add Chapter Form (Hidden by default) -->
        <div id="addChapterForm" class="chapter-form" style="display: none;">
            <h3>Tambah Halaman Baru</h3>
            <form action="<?php echo e(route('admin.chapter.store', $buku->id)); ?>" method="POST">
                <?php echo csrf_field(); ?>
                <div class="form-group">
                    <label for="page_number">Nomor Halaman:</label>
                    <input type="number" id="page_number" name="page_number" required min="1" max="50" class="form-control" placeholder="Nomor halaman (misalnya: <?php echo e($nextPageNumber); ?>)">
                    <small style="color: #666; margin-top: 5px; display: block;">
                        <?php if($maxPageNumber > 0): ?>
                            Halaman berikutnya yang disarankan: <strong><?php echo e($nextPageNumber); ?></strong>
                        <?php else: ?>
                            Mulai dari halaman 1
                        <?php endif; ?>
                    </small>
                </div>
                <div class="form-group">
                    <label for="content">Konten Halaman:</label>
                    <textarea id="content" name="content" required rows="10" class="form-control" placeholder="Tulis konten halaman di sini..."></textarea>
                </div>
                <div class="form-actions">
                    <button type="submit" class="btn-save"><i class="fa-solid fa-check"></i> Simpan</button>
                    <button type="button" class="btn-cancel" onclick="toggleAddForm()"><i class="fa-solid fa-times"></i> Batal</button>
                </div>
            </form>
        </div>

        <!-- Chapters List -->
        <div class="chapters-list">
            <h3>Daftar Halaman</h3>
            <?php if($buku->chapters->count() > 0): ?>
                <?php $__currentLoopData = $buku->chapters->sortBy('page_number'); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $chapter): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <div class="chapter-item">
                        <div class="chapter-header">
                            <h4><i class="fa-solid fa-file-text"></i> Halaman <?php echo e($chapter->page_number); ?></h4>
                            <div class="chapter-actions">
                                <button class="btn-edit" onclick="toggleEditForm(<?php echo e($chapter->id); ?>)">
                                    <i class="fa-solid fa-edit"></i> Edit
                                </button>
                                <form action="<?php echo e(route('admin.chapter.delete', $chapter->id)); ?>" method="POST" style="display: inline; margin: 0;">
                                    <?php echo csrf_field(); ?>
                                    <?php echo method_field('DELETE'); ?>
                                    <button type="submit" class="btn-delete" onclick="return confirm('Hapus halaman ini?')">
                                        <i class="fa-solid fa-trash"></i> Hapus
                                    </button>
                                </form>
                            </div>
                        </div>
                        
                        <!-- Chapter Preview -->
                        <div class="chapter-preview">
                            <p><?php echo e(Str::limit($chapter->content, 200)); ?></p>
                        </div>

                        <!-- Edit Form (Hidden by default) -->
                        <div id="editForm<?php echo e($chapter->id); ?>" class="edit-form" style="display: none;">
                            <form action="<?php echo e(route('admin.chapter.update', $chapter->id)); ?>" method="POST">
                                <?php echo csrf_field(); ?>
                                <?php echo method_field('PUT'); ?>
                                <div class="form-group">
                                    <label for="content_<?php echo e($chapter->id); ?>">Konten Halaman <?php echo e($chapter->page_number); ?>:</label>
                                    <textarea id="content_<?php echo e($chapter->id); ?>" name="content" required rows="10" class="form-control"><?php echo e($chapter->content); ?></textarea>
                                </div>
                                <div class="form-actions">
                                    <button type="submit" class="btn-save"><i class="fa-solid fa-check"></i> Update</button>
                                    <button type="button" class="btn-cancel" onclick="toggleEditForm(<?php echo e($chapter->id); ?>)"><i class="fa-solid fa-times"></i> Batal</button>
                                </div>
                            </form>
                        </div>
                    </div>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            <?php else: ?>
                <p class="no-chapters">Belum ada halaman untuk buku ini. Gunakan tombol "Tambah Halaman 1" untuk memulai.</p>
            <?php endif; ?>
        </div>
    </div>
</div>

<style>
    .page-wrapper {
        background: white;
        border-radius: 12px;
        padding: 30px;
        box-shadow: 0 2px 12px rgba(0, 0, 0, 0.08);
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
        font-size: 24px;
        font-weight: 700;
        color: #1a3a3a;
        display: flex;
        align-items: center;
        gap: 12px;
        margin: 0;
    }

    .page-title i {
        color: #d4af37;
        font-size: 28px;
    }

    .btn-secondary {
        background: #666;
        color: white;
        padding: 12px 20px;
        border-radius: 8px;
        text-decoration: none;
        display: flex;
        align-items: center;
        gap: 8px;
        transition: all 0.3s ease;
        font-weight: 600;
    }

    .btn-secondary:hover {
        background: #555;
        transform: translateY(-2px);
    }

    .content-section {
        margin-top: 20px;
    }

    .alert {
        padding: 15px;
        border-radius: 5px;
        margin-bottom: 20px;
    }

    .alert-danger {
        background: #fee;
        color: #c33;
        border-left: 4px solid #c33;
    }

    .alert-success {
        background: #efe;
        color: #3c3;
        border-left: 4px solid #3c3;
    }

    .alert ul {
        margin: 0;
        padding-left: 20px;
    }

    .book-info-card {
        display: flex;
        gap: 20px;
        background: #f9f9f9;
        padding: 25px;
        border-radius: 8px;
        margin-bottom: 30px;
        border: 1px solid #ddd;
    }

    .book-cover {
        width: 120px;
        height: 160px;
        object-fit: cover;
        border-radius: 6px;
        box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
        flex-shrink: 0;
    }

    .book-details {
        flex: 1;
    }

    .book-details h2 {
        margin: 0 0 15px 0;
        color: #1a3a3a;
        font-size: 22px;
    }

    .book-details p {
        margin: 8px 0;
        color: #666;
        font-size: 14px;
    }

    .total-chapters {
        font-weight: 600;
        color: #1a3a3a;
        margin-top: 10px;
    }

    .admin-actions {
        display: flex;
        gap: 12px;
        margin-bottom: 30px;
        flex-wrap: wrap;
    }

    .btn-add-chapter {
        background: linear-gradient(135deg, #1a3a3a 0%, #2a5a5a 100%);
        color: white;
        border: none;
        padding: 12px 24px;
        border-radius: 6px;
        cursor: pointer;
        font-size: 14px;
        font-weight: 600;
        transition: all 0.3s ease;
        display: flex;
        align-items: center;
        gap: 8px;
    }

    .btn-add-chapter:hover {
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(26, 58, 58, 0.3);
    }

    .btn-upload-file {
        background: linear-gradient(135deg, #d4af37 0%, #e8c547 100%);
        color: #1a3a3a;
        border: none;
        padding: 12px 24px;
        border-radius: 6px;
        cursor: pointer;
        font-size: 14px;
        font-weight: 600;
        transition: all 0.3s ease;
        display: flex;
        align-items: center;
        gap: 8px;
    }

    .btn-upload-file:hover {
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(212, 175, 55, 0.3);
    }

    .chapter-form, .edit-form {
        background: #f5f5f5;
        padding: 20px;
        border-radius: 8px;
        border: 1px solid #ddd;
        margin-bottom: 20px;
        width: 100%;
        box-sizing: border-box;
    }

    .chapter-form h3, .edit-form h3 {
        margin-top: 0;
        color: #1a3a3a;
        margin-bottom: 15px;
    }

    .form-group {
        margin-bottom: 15px;
        width: 100%;
    }

    .form-group label {
        display: block;
        margin-bottom: 8px;
        color: #333;
        font-weight: 600;
        font-size: 14px;
    }

    .form-control {
        width: 100%;
        padding: 12px;
        border: 1px solid #ddd;
        border-radius: 6px;
        font-size: 14px;
        font-family: Arial, sans-serif;
        box-sizing: border-box;
        transition: border-color 0.2s ease;
    }

    .form-control:focus {
        outline: none;
        border-color: #1a3a3a;
        box-shadow: 0 0 0 3px rgba(26, 58, 58, 0.1);
    }

    textarea.form-control {
        resize: vertical;
        font-family: 'Courier New', monospace;
    }

    .form-actions {
        display: flex;
        gap: 10px;
        margin-top: 15px;
    }

    .btn-save {
        background: #1a3a3a;
        color: white;
        padding: 12px 20px;
        border: none;
        border-radius: 6px;
        cursor: pointer;
        font-weight: 600;
        transition: all 0.3s ease;
        display: flex;
        align-items: center;
        gap: 8px;
    }

    .btn-save:hover {
        background: #0d2020;
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(26, 58, 58, 0.3);
    }

    .btn-cancel {
        background: #999;
        color: white;
        padding: 12px 20px;
        border: none;
        border-radius: 6px;
        cursor: pointer;
        font-weight: 600;
        transition: all 0.3s ease;
        display: flex;
        align-items: center;
        gap: 8px;
    }

    .btn-cancel:hover {
        background: #777;
        transform: translateY(-2px);
    }

    .chapters-list {
        margin-top: 30px;
    }

    .chapters-list h3 {
        color: #1a3a3a;
        margin-top: 0;
        margin-bottom: 20px;
        font-size: 20px;
    }

    .chapter-item {
        background: white;
        border: 1px solid #ddd;
        border-radius: 8px;
        padding: 20px;
        margin-bottom: 15px;
        transition: box-shadow 0.2s ease;
    }

    .chapter-item:hover {
        box-shadow: 0 2px 8px rgba(0, 0, 0, 0.08);
    }

    .chapter-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 15px;
        padding-bottom: 15px;
        border-bottom: 1px solid #eee;
    }

    .chapter-header h4 {
        margin: 0;
        color: #1a3a3a;
        font-size: 16px;
    }

    .chapter-actions {
        display: flex;
        gap: 10px;
    }

    .btn-edit, .btn-delete {
        padding: 10px 15px;
        border: none;
        border-radius: 6px;
        cursor: pointer;
        font-size: 13px;
        font-weight: 600;
        transition: all 0.2s ease;
        display: flex;
        align-items: center;
        gap: 6px;
    }

    .btn-edit {
        background: #d4af37;
        color: #1a3a3a;
    }

    .btn-edit:hover {
        background: #e8c547;
        transform: translateY(-2px);
    }

    .btn-delete {
        background: #dc3545;
        color: white;
    }

    .btn-delete:hover {
        background: #c82333;
        transform: translateY(-2px);
    }

    .chapter-preview {
        color: #666;
        font-size: 14px;
        line-height: 1.6;
        margin: 10px 0;
        padding: 10px;
        background: white;
        border-left: 3px solid #d4af37;
        border-radius: 3px;
    }

    .no-chapters {
        text-align: center;
        color: #999;
        padding: 40px 20px;
        font-style: italic;
    }
</style>

<script>
    function toggleAddForm() {
        const form = document.getElementById('addChapterForm');
        form.style.display = form.style.display === 'none' ? 'block' : 'none';
        if (form.style.display === 'block') {
            document.getElementById('page_number').focus();
        }
    }

    function toggleUploadForm() {
        const form = document.getElementById('uploadStoryForm');
        form.style.display = form.style.display === 'none' ? 'block' : 'none';
        if (form.style.display === 'block') {
            document.getElementById('story_file').focus();
        }
    }

    function toggleEditForm(chapterId) {
        const form = document.getElementById('editForm' + chapterId);
        form.style.display = form.style.display === 'none' ? 'block' : 'none';
    }

    function prepareNextPage(pageNumber) {
        // Scroll to form
        const addForm = document.getElementById('addChapterForm');
        addForm.style.display = 'block';
        
        // Auto-fill page number
        document.getElementById('page_number').value = pageNumber;
        
        // Clear content
        document.getElementById('content').value = '';
        
        // Focus on content area
        document.getElementById('content').focus();
        
        // Scroll to form
        addForm.scrollIntoView({ behavior: 'smooth', block: 'start' });
    }
</script>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.admin', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\aplikasi-digital\resources\views/admin/buku/edit_chapters.blade.php ENDPATH**/ ?>