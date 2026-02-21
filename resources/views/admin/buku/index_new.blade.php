<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Buku - Admin Dashboard</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, 'Helvetica Neue', Arial, sans-serif;
            background-color: #f5f7fa;
            color: #333;
        }

        .container {
            max-width: 1400px;
            margin: 0 auto;
            padding: 20px;
        }

        .page-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 30px;
            animation: slideDown 0.3s ease-out;
        }

        .page-title {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .page-title h1 {
            font-size: 28px;
            color: #1a3a3a;
            font-weight: 600;
        }

        .page-title i {
            font-size: 32px;
            color: #d4af37;
        }

        .btn {
            padding: 10px 20px;
            border: none;
            border-radius: 6px;
            cursor: pointer;
            font-size: 14px;
            font-weight: 500;
            transition: all 0.3s ease;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            text-decoration: none;
        }

        .btn-primary {
            background-color: #1a3a3a;
            color: white;
        }

        .btn-primary:hover {
            background-color: #0f1f1f;
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(26, 58, 58, 0.3);
        }

        .btn-secondary {
            background-color: #d4af37;
            color: #1a3a3a;
        }

        .btn-secondary:hover {
            background-color: #c99a2e;
            transform: translateY(-2px);
        }

        .btn-danger {
            background-color: #dc3545;
            color: white;
            padding: 6px 12px;
            font-size: 12px;
        }

        .btn-danger:hover {
            background-color: #c82333;
        }

        .btn-info {
            background-color: #a8d5ba;
            color: #1a3a3a;
            padding: 6px 12px;
            font-size: 12px;
        }

        .btn-info:hover {
            background-color: #8fc8a8;
        }

        .search-filter {
            display: flex;
            gap: 15px;
            margin-bottom: 20px;
            flex-wrap: wrap;
            animation: fadeIn 0.4s ease-out;
        }

        .search-box {
            flex: 1;
            min-width: 250px;
            position: relative;
        }

        .search-box input {
            width: 100%;
            padding: 10px 15px 10px 40px;
            border: 2px solid #e0e0e0;
            border-radius: 6px;
            font-size: 14px;
            transition: border-color 0.3s;
        }

        .search-box input:focus {
            outline: none;
            border-color: #1a3a3a;
            box-shadow: 0 0 0 3px rgba(26, 58, 58, 0.1);
        }

        .search-box i {
            position: absolute;
            left: 12px;
            top: 50%;
            transform: translateY(-50%);
            color: #999;
        }

        .filter-box {
            flex: 0 0 200px;
            position: relative;
        }

        .filter-box select {
            width: 100%;
            padding: 10px 12px;
            border: 2px solid #e0e0e0;
            border-radius: 6px;
            font-size: 14px;
        }

        .filter-box select:focus {
            outline: none;
            border-color: #1a3a3a;
            box-shadow: 0 0 0 3px rgba(26, 58, 58, 0.1);
        }

        .table-container {
            background: white;
            border-radius: 8px;
            overflow: hidden;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.08);
            animation: fadeIn 0.5s ease-out;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        thead {
            background-color: #1a3a3a;
            color: white;
        }

        thead th {
            padding: 15px;
            text-align: left;
            font-weight: 600;
            font-size: 14px;
        }

        tbody td {
            padding: 15px;
            border-bottom: 1px solid #f0f0f0;
            font-size: 14px;
        }

        tbody tr {
            transition: background-color 0.2s ease;
        }

        tbody tr:hover {
            background-color: #f9f9f9;
        }

        .badge {
            display: inline-block;
            padding: 6px 12px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 600;
            text-align: center;
        }

        .badge-tersedia {
            background-color: #a8d5ba;
            color: #1a3a3a;
        }

        .badge-habis {
            background-color: #dc3545;
            color: white;
        }

        .action-buttons {
            display: flex;
            gap: 8px;
        }

        .empty-state {
            text-align: center;
            padding: 60px 20px;
            color: #999;
        }

        .empty-state i {
            font-size: 64px;
            margin-bottom: 20px;
            opacity: 0.5;
        }

        .empty-state p {
            font-size: 16px;
            margin-bottom: 20px;
        }

        /* Modal Styles */
        .modal {
            display: none;
            position: fixed;
            z-index: 1000;
            left: 0;
            top: 0;
            width: 100%;
            height: 100%;
            background-color: rgba(0, 0, 0, 0.5);
            animation: fadeIn 0.3s ease-out;
        }

        .modal.active {
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .modal-content {
            background-color: white;
            padding: 30px;
            border-radius: 8px;
            width: 90%;
            max-width: 550px;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.2);
            animation: slideUp 0.3s ease-out;
            max-height: 90vh;
            overflow-y: auto;
        }

        .modal-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
            border-bottom: 2px solid #f0f0f0;
            padding-bottom: 15px;
        }

        .modal-header h2 {
            font-size: 20px;
            color: #1a3a3a;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .modal-header i {
            color: #d4af37;
            font-size: 24px;
        }

        .close-btn {
            background: none;
            border: none;
            font-size: 24px;
            cursor: pointer;
            color: #999;
            transition: color 0.2s;
        }

        .close-btn:hover {
            color: #1a3a3a;
        }

        .form-group {
            margin-bottom: 18px;
        }

        .form-group label {
            display: block;
            margin-bottom: 6px;
            font-weight: 500;
            color: #1a3a3a;
            font-size: 14px;
        }

        .form-group input,
        .form-group select,
        .form-group textarea {
            width: 100%;
            padding: 10px 12px;
            border: 2px solid #e0e0e0;
            border-radius: 6px;
            font-size: 14px;
            transition: border-color 0.3s;
            font-family: inherit;
        }

        .form-group input:focus,
        .form-group select:focus,
        .form-group textarea:focus {
            outline: none;
            border-color: #1a3a3a;
            box-shadow: 0 0 0 3px rgba(26, 58, 58, 0.1);
        }

        .form-group textarea {
            resize: vertical;
            min-height: 80px;
        }

        .form-row {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 15px;
        }

        .modal-footer {
            display: flex;
            gap: 10px;
            justify-content: flex-end;
            margin-top: 25px;
            padding-top: 15px;
            border-top: 2px solid #f0f0f0;
        }

        .btn-modal-cancel {
            background-color: #e0e0e0;
            color: #333;
            padding: 10px 20px;
        }

        .btn-modal-cancel:hover {
            background-color: #d0d0d0;
        }

        .btn-modal-submit {
            background-color: #d4af37;
            color: #1a3a3a;
            padding: 10px 20px;
        }

        .btn-modal-submit:hover {
            background-color: #c99a2e;
        }

        .message {
            padding: 15px 20px;
            border-radius: 6px;
            margin-bottom: 20px;
            display: none;
            animation: slideDown 0.3s ease-out;
        }

        .message.show {
            display: block;
        }

        .message.success {
            background-color: #d4edda;
            color: #155724;
            border: 1px solid #c3e6cb;
        }

        .message.error {
            background-color: #f8d7da;
            color: #721c24;
            border: 1px solid #f5c6cb;
        }

        @keyframes fadeIn {
            from {
                opacity: 0;
            }
            to {
                opacity: 1;
            }
        }

        @keyframes slideDown {
            from {
                opacity: 0;
                transform: translateY(-20px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        @keyframes slideUp {
            from {
                opacity: 0;
                transform: translateY(20px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        @media (max-width: 768px) {
            .container {
                padding: 15px;
            }

            .page-header {
                flex-direction: column;
                align-items: flex-start;
                gap: 15px;
            }

            .page-title h1 {
                font-size: 24px;
            }

            .search-filter {
                flex-direction: column;
            }

            .search-box,
            .filter-box {
                min-width: 100%;
            }

            table {
                font-size: 12px;
            }

            thead th,
            tbody td {
                padding: 10px;
            }

            .action-buttons {
                flex-direction: column;
            }

            .modal-content {
                width: 95%;
            }

            .form-row {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <!-- Success/Error Message -->
        <div id="messageBox" class="message"></div>

        <!-- Page Header -->
        <div class="page-header">
            <div class="page-title">
                <i class="fas fa-book"></i>
                <h1>Kelola Buku</h1>
            </div>
            <button class="btn btn-primary" onclick="openAddModal()">
                <i class="fas fa-plus"></i> Tambah Buku
            </button>
        </div>

        <!-- Search & Filter -->
        <div class="search-filter">
            <div class="search-box">
                <i class="fas fa-search"></i>
                <input type="text" id="searchInput" placeholder="Cari buku berdasarkan judul atau pengarang...">
            </div>
            <div class="filter-box">
                <select id="categoryFilter">
                    <option value="">-- Semua Kategori --</option>
                    @if($categories)
                        @foreach($categories as $category)
                            <option value="{{ strtolower($category->nama) }}">{{ $category->nama }}</option>
                        @endforeach
                    @endif
                </select>
            </div>
        </div>

        <!-- Table -->
        <div class="table-container">
            @if($books && count($books) > 0)
                <table id="booksTable">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Judul</th>
                            <th>Pengarang</th>
                            <th>Kategori</th>
                            <th>Stok</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($books as $index => $book)
                            <tr class="book-row" data-title="{{ strtolower($book->judul) }}" data-author="{{ strtolower($book->pengarang) }}" data-category="{{ strtolower($book->kategori->nama ?? '') }}">
                                <td>{{ $index + 1 }}</td>
                                <td>{{ $book->judul }}</td>
                                <td>{{ $book->pengarang }}</td>
                                <td>{{ $book->kategori->nama ?? '-' }}</td>
                                <td><strong>{{ $book->stok }}</strong></td>
                                <td>
                                    <span class="badge {{ $book->stok > 0 ? 'badge-tersedia' : 'badge-habis' }}">
                                        {{ $book->stok > 0 ? 'Tersedia' : 'Habis' }}
                                    </span>
                                </td>
                                <td>
                                    <div class="action-buttons">
                                        <button class="btn btn-info" onclick="openEditModal({{ $book->id }}, '{{ addslashes($book->judul) }}', '{{ addslashes($book->pengarang) }}', '{{ $book->kategori->nama ?? '' }}', {{ $book->stok }})">
                                            <i class="fas fa-edit"></i> Edit
                                        </button>
                                        <button class="btn btn-danger" onclick="confirmDelete({{ $book->id }})">
                                            <i class="fas fa-trash"></i> Hapus
                                        </button>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            @else
                <div class="empty-state">
                    <i class="fas fa-inbox"></i>
                    <p>Belum ada data buku</p>
                    <button class="btn btn-primary" onclick="openAddModal()">
                        <i class="fas fa-plus"></i> Tambah Buku Pertama
                    </button>
                </div>
            @endif
        </div>
    </div>

    <!-- Add/Edit Book Modal -->
    <div id="bookModal" class="modal">
        <div class="modal-content">
            <div class="modal-header">
                <h2>
                    <i class="fas fa-book"></i>
                    <span id="modalTitle">Tambah Buku</span>
                </h2>
                <button class="close-btn" onclick="closeModal()">&times;</button>
            </div>

            <form id="bookForm" method="POST">
                @csrf
                <input type="hidden" id="bookId" name="book_id">
                <input type="hidden" id="formAction" name="action" value="add">

                <div class="form-group">
                    <label for="judul">Judul Buku</label>
                    <input type="text" id="judul" name="judul" required>
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label for="pengarang">Pengarang</label>
                        <input type="text" id="pengarang" name="pengarang" required>
                    </div>
                    <div class="form-group">
                        <label for="isbn">ISBN</label>
                        <input type="text" id="isbn" name="isbn">
                    </div>
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label for="kategori">Kategori/Genre</label>
                        <select id="kategori" name="kategori" required>
                            <option value="">-- Pilih Kategori --</option>
                            <option value="Romance">Romance</option>
                            <option value="Horror">Horror</option>
                            <option value="Education">Education</option>
                            <option value="Mystery">Mystery</option>
                            <option value="Science Fiction">Science Fiction</option>
                            <option value="Adventure">Adventure</option>
                            <option value="Fantasy">Fantasy</option>
                            <option value="Thriller">Thriller</option>
                            <option value="Drama">Drama</option>
                            <option value="Comedy">Comedy</option>
                            <option value="History">History</option>
                            <option value="Biography">Biography</option>
                            <option value="Self-Help">Self-Help</option>
                            <option value="Business">Business</option>
                            <option value="Children">Children</option>
                            @if($categories)
                                @foreach($categories as $category)
                                    <option value="{{ $category->nama }}">{{ $category->nama }}</option>
                                @endforeach
                            @endif
                        </select>
                    </div>
                    <div class="form-group">
                        <label for="stok">Stok</label>
                        <input type="number" id="stok" name="stok" required min="0">
                    </div>
                </div>

                <div class="form-group">
                    <label for="deskripsi">Deskripsi</label>
                    <textarea id="deskripsi" name="deskripsi"></textarea>
                </div>

                <div class="modal-footer">
                    <button type="button" class="btn btn-modal-cancel" onclick="closeModal()">Batal</button>
                    <button type="submit" class="btn btn-modal-submit">Simpan</button>
                </div>
            </form>
        </div>
    </div>

    <script>
        // Search and filter functionality
        document.getElementById('searchInput').addEventListener('keyup', filterTable);
        document.getElementById('categoryFilter').addEventListener('change', filterTable);

        function filterTable() {
            const searchTerm = document.getElementById('searchInput').value.toLowerCase();
            const categoryTerm = document.getElementById('categoryFilter').value.toLowerCase();
            const rows = document.querySelectorAll('.book-row');

            rows.forEach(row => {
                const title = row.dataset.title;
                const author = row.dataset.author;
                const category = row.dataset.category;

                const matchSearch = title.includes(searchTerm) || author.includes(searchTerm);
                const matchCategory = !categoryTerm || category.includes(categoryTerm);

                row.style.display = matchSearch && matchCategory ? '' : 'none';
            });
        }

        // Modal functions
        function openAddModal() {
            document.getElementById('modalTitle').textContent = 'Tambah Buku';
            document.getElementById('bookForm').reset();
            document.getElementById('bookId').value = '';
            document.getElementById('formAction').value = 'add';
            document.getElementById('bookModal').classList.add('active');
        }

        function openEditModal(id, judul, pengarang, kategori, stok) {
            document.getElementById('modalTitle').textContent = 'Edit Buku';
            document.getElementById('bookId').value = id;
            document.getElementById('judul').value = judul;
            document.getElementById('pengarang').value = pengarang;
            document.getElementById('kategori').value = kategori;
            document.getElementById('stok').value = stok;
            document.getElementById('formAction').value = 'edit';
            document.getElementById('bookModal').classList.add('active');
        }

        function closeModal() {
            document.getElementById('bookModal').classList.remove('active');
            document.getElementById('bookForm').reset();
        }

        // Form submission
        document.getElementById('bookForm').addEventListener('submit', function(e) {
            e.preventDefault();
            showMessage('Buku berhasil disimpan!', 'success');
            closeModal();
            setTimeout(() => {
                location.reload();
            }, 1000);
        });

        // Delete confirmation
        function confirmDelete(id) {
            if (confirm('Apakah Anda yakin ingin menghapus buku ini?')) {
                deleteBook(id);
            }
        }

        function deleteBook(id) {
            showMessage('Buku berhasil dihapus!', 'success');
            setTimeout(() => {
                location.reload();
            }, 1000);
        }

        // Message display
        function showMessage(message, type) {
            const messageBox = document.getElementById('messageBox');
            messageBox.textContent = message;
            messageBox.className = 'message show ' + type;

            setTimeout(() => {
                messageBox.classList.remove('show');
            }, 4000);
        }

        // Close modal when clicking outside
        window.addEventListener('click', function(event) {
            const modal = document.getElementById('bookModal');
            if (event.target === modal) {
                closeModal();
            }
        });
    </script>
</body>
</html>

