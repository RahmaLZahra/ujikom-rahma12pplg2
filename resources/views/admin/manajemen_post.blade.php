@php use Illuminate\Support\Str; @endphp
@extends('admin.layouts.app')

@section('title', 'Manajemen Berita')

@section('content')
    <style>
        .page-header-custom {
            background: linear-gradient(135deg, #a51c30, #8b1628);
            color: #fff;
            border-radius: 16px;
            padding: 2rem;
            box-shadow: 0 15px 30px rgba(0, 0, 0, 0.15);
            margin-bottom: 2rem;
        }

        .page-header-custom .page-title {
            font-family: 'Playfair Display', serif;
            font-size: 2.4rem;
            font-weight: 700;
            margin-bottom: 0.5rem;
        }

        .page-header-custom .page-subtitle {
            opacity: 0.85;
            font-size: 0.95rem;
        }

        .card-shadow {
            background: #fff;
            border-radius: 20px;
            box-shadow: 0 15px 30px rgba(0, 0, 0, 0.08);
        }

        .status-badge {
            border-radius: 999px;
            padding: 0.25rem 0.85rem;
            font-size: 0.75rem;
            text-transform: uppercase;
            font-weight: 600;
        }

        .status-published {
            background: rgba(40, 167, 69, 0.12);
            color: #28a745;
            border: 1px solid rgba(40, 167, 69, 0.3);
        }

        .status-draft {
            background: rgba(108, 117, 125, 0.12);
            color: #6c757d;
            border: 1px solid rgba(108, 117, 125, 0.3);
        }

        .table-fixed {
            min-height: 400px;
        }

        .form-section-title {
            font-size: 0.95rem;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 1px;
            color: #6c757d;
            margin-bottom: 0.75rem;
        }

        .image-preview {
            width: 100%;
            height: 140px;
            border-radius: 12px;
            border: 1px dashed rgba(0, 0, 0, 0.15);
            display: flex;
            align-items: center;
            justify-content: center;
            background: #f8f9fa;
            margin-top: 0.5rem;
            overflow: hidden;
        }

        .image-preview img {
            width: auto;
            height: 100%;
            object-fit: cover;
            display: block;
        }

        .image-upload-info {
            font-size: 0.8rem;
            color: #6c757d;
            margin-top: 0.25rem;
        }

        .image-thumbnail {
            width: 60px;
            height: 60px;
            border-radius: 12px;
            object-fit: cover;
            border: 1px solid rgba(0, 0, 0, 0.1);
        }
    </style>

    <div class="page-header-custom">
        <div class="d-flex flex-column flex-md-row align-items-start align-items-md-center justify-content-between gap-3">
            <div>
                <h1 class="page-title">Manajemen Berita &amp; Pengumuman</h1>
                <p class="page-subtitle mb-0">Kelola berita yang tampil di halaman utama galeri.</p>
            </div>
            <div>
                <button class="btn btn-light btn-lg shadow-sm" data-bs-toggle="modal" data-bs-target="#modalTambahPost">
                    <i class="fas fa-plus-circle me-2"></i>Tambah Berita
                </button>
            </div>
        </div>
    </div>

    <div class="card-shadow p-4 mb-4">
        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif
        @if(session('error'))
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                {{ session('error') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        <div class="table-responsive table-fixed">
            <table class="table align-middle">
                <thead class="table-light">
                    <tr>
                        <th>#</th>
                        <th>Foto</th>
                        <th>Judul</th>
                        <th>Kategori</th>
                        <th>Status</th>
                        <th>Penulis</th>
                        <th>Dibuat</th>
                        <th class="text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($posts as $post)
                        <tr>
                            <td>{{ $loop->iteration + ($posts->currentPage() - 1) * $posts->perPage() }}</td>
                            <td class="align-middle text-center">
                                @if($post->gambar)
                                    <img src="{{ asset('storage/'.$post->gambar) }}" alt="Thumbnail" class="image-thumbnail">
                                @else
                                    <span class="text-muted small">Tanpa foto</span>
                                @endif
                            </td>
                            <td>
                                <strong>{{ $post->judul }}</strong>
                                <p class="text-muted mb-0" style="font-size: .85rem;">
                                    {{ Str::limit($post->isi, 100) }}
                                </p>
                            </td>
                            <td>{{ optional($post->kategori)->judul ?? 'Tanpa Kategori' }}</td>
                            <td>
                                <span class="status-badge {{ $post->status === App\Models\Post::STATUS_PUBLISHED ? 'status-published' : 'status-draft' }}">
                                    {{ ucfirst($post->status) ?? 'Draft' }}
                                </span>
                            </td>
                            <td>{{ optional($post->petugas)->username ?? optional($post->petugas)->email ?? 'Admin' }}</td>
                            <td>{{ optional($post->created_at)->format('d M Y') ?? '-' }}</td>
                            <td class="text-center">
                                <div class="btn-group" role="group">
                                    <button class="btn btn-sm btn-outline-primary" data-bs-toggle="modal" data-bs-target="#modalEditPost"
                                            data-id="{{ $post->id }}"
                                            data-judul="{{ $post->judul }}"
                                            data-kategori="{{ $post->kategori_id }}"
                                            data-status="{{ $post->status }}"
                                            data-isi="{{ e($post->isi) }}"
                                            data-gambar="{{ $post->gambar ? asset('storage/'.$post->gambar) : '' }}">
                                        <i class="fas fa-edit"></i>
                                    </button>
                                    <button class="btn btn-sm btn-outline-danger" type="button" onclick="deletePost({{ $post->id }})">
                                        <i class="fas fa-trash-alt"></i>
                                    </button>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center py-4 text-muted">
                                Belum ada berita. Tambahkan berita pertama Anda.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="d-flex justify-content-end mt-3">
            {{ $posts->links('pagination::bootstrap-5') }}
        </div>
    </div>

    {{-- Modal Tambah --}}
    <div class="modal fade" id="modalTambahPost" tabindex="-1" aria-labelledby="modalTambahPostLabel" aria-hidden="true">
        <div class="modal-dialog modal-xl modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header bg-dark text-white">
                    <h5 class="modal-title" id="modalTambahPostLabel">Tambah Berita Baru</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form action="{{ route('admin.post.store') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    <div class="modal-body bg-light px-4 py-3 rounded-3">
                        <p class="form-section-title mb-0">Detail Berita</p>
                        <div class="row g-3 mb-3">
                            <div class="col-md-6">
                                <label class="form-label">Judul</label>
                                <input type="text" name="judul" class="form-control" value="{{ old('judul') }}" required>
                            </div>
                            <div class="col-md-3">
                                <label class="form-label">Kategori</label>
                                <select name="kategori_id" class="form-select" required>
                                    <option value="" disabled selected>Pilih kategori</option>
                                    @foreach($kategori as $item)
                                        <option value="{{ $item->id }}" {{ old('kategori_id') == $item->id ? 'selected' : '' }}>
                                            {{ $item->judul }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-3">
                                <label class="form-label">Status</label>
                                <select name="status" class="form-select" required>
                                    @foreach($statusOptions as $key => $label)
                                        <option value="{{ $key }}" {{ old('status') == $key ? 'selected' : '' }}>{{ $label }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-12">
                                <label class="form-label">Isi Berita</label>
                                <textarea name="isi" rows="6" class="form-control" required>{{ old('isi') }}</textarea>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-success">Simpan Berita</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    {{-- Modal Edit --}}
    <div class="modal fade" id="modalEditPost" tabindex="-1" aria-labelledby="modalEditPostLabel" aria-hidden="true">
        <div class="modal-dialog modal-xl modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header bg-dark text-white">
                    <h5 class="modal-title" id="modalEditPostLabel">Edit Berita</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form id="formEditPost" method="POST" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')
                    <div class="modal-body bg-light px-4 py-3 rounded-3">
                        <p class="form-section-title mb-0">Detail Berita</p>
                        <div class="row g-3 mb-3">
                            <div class="col-md-6">
                                <label class="form-label">Judul</label>
                                <input type="text" name="judul" class="form-control" required>
                            </div>
                            <div class="col-md-3">
                                <label class="form-label">Kategori</label>
                                <select name="kategori_id" class="form-select" required>
                                    <option value="" disabled>Pilih kategori</option>
                                    @foreach($kategori as $item)
                                        <option value="{{ $item->id }}">{{ $item->judul }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-3">
                                <label class="form-label">Status</label>
                                <select name="status" class="form-select" required>
                                    @foreach($statusOptions as $key => $label)
                                        <option value="{{ $key }}">{{ $label }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-12">
                                <label class="form-label">Isi Berita</label>
                                <textarea name="isi" rows="6" class="form-control" required></textarea>
                            </div>
                        </div>
                        <p class="form-section-title mb-0">Foto Berita</p>
                        <div class="row g-3">
                            <div class="col-12">
                                <div class="image-preview" id="editImagePreview">
                                    <span class="text-muted small">Pratinjau foto akan muncul di sini.</span>
                                </div>
                                <input type="file" name="gambar" id="gambarEdit" class="form-control mt-2" accept=".jpg,.jpeg,.png,.webp">
                                <p class="image-upload-info">Ganti foto untuk memperbarui tampilan berita.</p>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-primary">Perbarui Berita</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <form id="formHapusPost" method="POST" style="display: none;">
        @csrf
        @method('DELETE')
    </form>
@endsection

@push('scripts')
    <script>
        const editModal = document.getElementById('modalEditPost');
        const editForm = document.getElementById('formEditPost');
        const editModalInstance = editModal ? new bootstrap.Modal(editModal) : null;

        const editPreview = document.getElementById('editImagePreview');
        const editInput = document.getElementById('gambarEdit');

        const defaultEditText = 'Pratinjau foto akan muncul di sini.';

        function renderImagePreview(container, src, fallbackText) {
            if (!container) return;
            container.innerHTML = '';
            if (src) {
                const preview = document.createElement('img');
                preview.src = src;
                preview.alt = 'Preview gambar';
                container.appendChild(preview);
                return;
            }
            const placeholder = document.createElement('span');
            placeholder.className = 'text-muted small';
            placeholder.textContent = fallbackText;
            container.appendChild(placeholder);
        }

        function handleFileInputChange(input, container, fallbackText) {
            if (!input) return;
            const file = input.files[0];
            if (file) {
                const reader = new FileReader();
                reader.onload = function (event) {
                    renderImagePreview(container, event.target?.result, fallbackText);
                };
                reader.readAsDataURL(file);
                return;
            }
            renderImagePreview(container, '', fallbackText);
        }

        renderImagePreview(editPreview, '', defaultEditText);

        if (editInput) {
            editInput.addEventListener('change', function () {
                handleFileInputChange(editInput, editPreview, defaultEditText);
            });
        }

        if (editModal) {
            editModal.addEventListener('show.bs.modal', function (event) {
                const button = event.relatedTarget;
                if (!button) return;

                const id = button.getAttribute('data-id');
                const judul = button.getAttribute('data-judul');
                const kategoriId = button.getAttribute('data-kategori');
                const status = button.getAttribute('data-status');
                const isi = button.getAttribute('data-isi');
                const gambarUrl = button.getAttribute('data-gambar');

                editForm.action = '{{ route('admin.post.update', ['post' => 'post-placeholder']) }}'.replace('post-placeholder', id);
                editForm.querySelector('input[name="judul"]').value = judul;
                editForm.querySelector('select[name="kategori_id"]').value = kategoriId;
                editForm.querySelector('select[name="status"]').value = status;
                editForm.querySelector('textarea[name="isi"]').value = isi;
                renderImagePreview(editPreview, gambarUrl, defaultEditText);
            });

            editModal.addEventListener('hidden.bs.modal', function () {
                if (editInput) {
                    editInput.value = '';
                }
                renderImagePreview(editPreview, '', defaultEditText);
            });
        }

        function deletePost(id) {
            if (!confirm('Hapus berita ini? Tindakan ini tidak bisa dibatalkan.')) {
                return;
            }
            const form = document.getElementById('formHapusPost');
            form.action = '{{ route('admin.post.destroy', ['post' => 'post-placeholder']) }}'.replace('post-placeholder', id);
            form.submit();
        }
    </script>
@endpush
