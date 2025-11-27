@extends('admin.layouts.app')

@section('title', 'Manajemen Kategori')
@section('content')
    <style>
        :root {
            --harvard-crimson:#A51C30; --harvard-crimson-dark:#8B1628; --harvard-gray:#6c757d; --radius:12px;
        }
        .page-header{background:linear-gradient(135deg,var(--harvard-crimson),var(--harvard-crimson-dark));color:#fff;border-radius:12px;padding:20px 24px;box-shadow:0 8px 20px rgba(0,0,0,.08);margin-bottom:20px}
        .page-header h1{font-weight:700;margin:0;letter-spacing:-.3px}
        .page-sub{opacity:.9;margin:4px 0 0}
        .stats-badge{background:#fff;color:var(--harvard-crimson);border:2px solid rgba(255,255,255,.8);padding:6px 12px;border-radius:999px;font-weight:700;box-shadow:0 2px 8px rgba(0,0,0,.06)}
        .header-actions{display:flex;gap:.75rem;flex-wrap:wrap}
        .btn-crimson{background:#fff;color:var(--harvard-crimson);border:2px solid #fff;border-radius:999px;font-weight:700;padding:.55rem 1rem;box-shadow:0 4px 12px rgba(0,0,0,.08)}
        .btn-crimson:hover{transform:translateY(-1px)}
        .card-shadow{background:#fff;border-radius:12px;box-shadow:0 8px 20px rgba(0,0,0,.06)}
        .table thead th{background:#f8f9fa;border-bottom:1px solid #eef0f2}
        .table tbody tr:hover{background:#fafafa}
        .badge-pill{border-radius:999px;padding:.35rem .6rem;font-weight:700}
        /* Harvard form theme */
        .modal-header{border-bottom:0}
        .modal-title{font-weight:700}
        .form-label{font-weight:600;color:#495057}
        .form-control{border-radius:10px;border:1px solid #e3e6ea}
        .form-control:focus{border-color:var(--harvard-crimson); box-shadow:0 0 0 .2rem rgba(165,28,48,.15)}
        .modal-footer .btn-primary{background:var(--harvard-crimson); border-color:var(--harvard-crimson)}
        .modal-footer .btn-primary:hover{background:var(--harvard-crimson-dark); border-color:var(--harvard-crimson-dark)}
    </style>

    <div class="page-header">
        <div class="d-flex justify-content-between align-items-start align-items-md-center flex-column flex-md-row gap-2">
            <div>
                <h1 class="h3 mb-1"><i class="fas fa-folder-open me-2"></i>Manajemen Kategori</h1>
                <p class="page-sub mb-0">Kelola kategori foto dengan gaya Harvard yang rapi dan modern</p>
            </div>
            <div class="header-actions">
                <span class="stats-badge"><i class="fas fa-layer-group me-1"></i>Total: {{ number_format($kategoris->total()) }} kategori</span>
                <button class="btn btn-crimson" data-bs-toggle="modal" data-bs-target="#tambahKategoriModal">
                    <i class="fas fa-plus me-2"></i>Tambah Kategori
                </button>
            </div>
        </div>
    </div>

    <div class="card-shadow p-3">
                    <div class="card-body">
                        {{-- Pesan Sukses/Error --}}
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

                        <div class="table-responsive">
                            <table class="table table-hover" id="kategoriTable">
                                <thead class="table-light">
                                    <tr>
                                        <th width="50">#</th>
                                        <th>Judul Kategori</th>
                                        <th class="text-center">Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    {{-- Iterasi data kategori yang dilewatkan dari controller --}}
                                    @forelse($kategoris as $index => $kategori)
                                        <tr>
                                            <td>{{ $index + 1 }}</td>
                                            <td>{{ $kategori->nama_kategori }}</td>
                                            <td class="text-center">
                                                <div class="btn-group btn-group-sm">
                                                    <button class="btn btn-sm btn-info text-white" data-bs-toggle="modal" data-bs-target="#editKategoriModal"
                                                        data-id="{{ $kategori->id }}"
                                                        data-nama="{{ $kategori->nama_kategori }}">
                                                        <i class="fas fa-edit"></i>
                                                    </button>
                                                    <button class="btn btn-sm btn-danger" data-bs-toggle="modal"
                                                        data-bs-target="#hapusKategoriModal"
                                                        data-id="{{ $kategori->id }}"
                                                        data-judul="{{ $kategori->nama_kategori }}">
                                                        <i class="fas fa-trash"></i>
                                                    </button>
                                                </div>
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="3" class="text-center py-4">
                                                <div class="text-muted">
                                                    <i class="fas fa-tags fa-3x mb-3"></i>
                                                    <h5>Tidak ada kategori yang tersedia</h5>
                                                    <p class="mb-0">Klik tombol "Tambah Kategori" untuk menambahkan kategori baru</p>
                                                </div>
                                            </td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Modal Tambah Kategori --}}
    <div class="modal fade" id="tambahKategoriModal" tabindex="-1" aria-labelledby="tambahKategoriModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <form id="formTambahKategori" action="{{ route('admin.kategori.store') }}" method="POST">
                    @csrf
                    <div class="modal-header">
                        <h5 class="modal-title" id="tambahKategoriModalLabel">
                            <i class="fas fa-plus-circle me-2"></i>Tambah Kategori Baru
                        </h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <div class="mb-2">
                            <label for="nama_kategori" class="form-label">Nama Kategori</label>
                            <input type="text" class="form-control" id="nama_kategori" name="nama_kategori" required>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-save me-1"></i> Simpan
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    {{-- Modal Edit Kategori --}}
    <div class="modal fade" id="editKategoriModal" tabindex="-1" aria-labelledby="editKategoriModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                {{-- **PENTING**: URL action akan diisi via JavaScript --}}
                <form id="formEditKategori" method="POST">
                    @csrf
                    @method('PUT')
                    <div class="modal-header">
                        <h5 class="modal-title" id="editKategoriModalLabel">
                            <i class="fas fa-edit me-2"></i>Edit Kategori
                        </h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <input type="hidden" id="edit_id" name="id">
                        <div class="mb-2">
                            <label for="edit_nama_kategori" class="form-label">Nama Kategori</label>
                            <input type="text" class="form-control" id="edit_nama_kategori" name="nama_kategori" required>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-save me-1"></i> Simpan Perubahan
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    {{-- Modal Hapus Kategori --}}
    <div class="modal fade" id="hapusKategoriModal" tabindex="-1" aria-labelledby="hapusKategoriModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header bg-danger text-white">
                    <h5 class="modal-title" id="hapusKategoriModalLabel">
                        <i class="fas fa-trash-alt me-2"></i>Hapus Kategori
                    </h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                {{-- **PENTING**: URL action akan diisi via JavaScript --}}
                <form id="formHapusKategori" method="POST">
                    @csrf
                    @method('DELETE')
                    <div class="modal-body">
                        <p>Anda yakin ingin menghapus kategori: <strong id="kategoriHapusJudul"></strong>?</p>
                        <p class="text-danger">Perhatian: Tindakan ini akan menghapus semua foto yang terkait dengan kategori ini juga!</p>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-danger">
                            <i class="fas fa-trash-alt me-1"></i> Hapus
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

@endsection

@push('scripts')
    <script>
        // Inisialisasi modal edit
        $('#editKategoriModal').on('show.bs.modal', function (event) {
            const button = $(event.relatedTarget);
            const id = button.data('id');
            const nama = button.data('nama');

            const modal = $(this);
            modal.find('#edit_id').val(id);
            modal.find('#edit_nama_kategori').val(nama);

            // Ganti URL form action untuk update
            const updateUrlTemplate = '{{ route('admin.kategori.update', ['id' => 'id-kategori-placeholder']) }}';
            const finalUpdateUrl = updateUrlTemplate.replace('id-kategori-placeholder', id);

            modal.find('form').attr('action', finalUpdateUrl);
        });

        // Inisialisasi modal hapus
        $('#hapusKategoriModal').on('show.bs.modal', function (event) {
            const button = $(event.relatedTarget);
            const id = button.data('id');
            const judul = button.data('judul');

            const modal = $(this);
            modal.find('#kategoriHapusJudul').text(judul);

            // Ganti URL form action untuk hapus
            const destroyUrlTemplate = '{{ route('admin.kategori.destroy', ['kategori' => 'id-kategori-placeholder']) }}';
            const finalDestroyUrl = destroyUrlTemplate.replace('id-kategori-placeholder', id);

            modal.find('form').attr('action', finalDestroyUrl);
        });

        // Handler AJAX untuk Tambah, Edit, dan Hapus (Menggunakan SweetAlert2 untuk feedback)

        // Handler Tambah Kategori
        $('#formTambahKategori').on('submit', function(e) {
            e.preventDefault();
            const form = $(this);
            const url = form.attr('action');

            $.ajax({
                url: url,
                type: 'POST',
                data: form.serialize(),
                success: function(response) {
                    // Jika backend mengembalikan redirect/HTML, fallback reload
                    if (!response || !response.data) {
                        return location.reload();
                    }
                    // Tutup modal
                    $('#tambahKategoriModal').modal('hide');
                    // Reset form
                    form[0].reset();

                    // Sisipkan baris baru ke tabel tanpa reload (3 kolom: #, Judul, Aksi)
                    const data = response.data;
                    const newRow = `
                        <tr>
                            <td>−</td>
                            <td>${data.nama_kategori ?? data.judul}</td>
                            <td class="text-center">
                                <div class="btn-group btn-group-sm">
                                    <button class="btn btn-sm btn-info text-white" data-bs-toggle="modal" data-bs-target="#editKategoriModal"
                                        data-id="${data.id}"
                                        data-nama="${data.nama_kategori ?? data.judul}">
                                        <i class="fas fa-edit"></i>
                                    </button>
                                    <button class="btn btn-sm btn-danger" data-bs-toggle="modal"
                                        data-bs-target="#hapusKategoriModal"
                                        data-id="${data.id}"
                                        data-judul="${data.nama_kategori ?? data.judul}">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </div>
                            </td>
                        </tr>`;
                    const tbody = $('#kategoriTable tbody');
                    tbody.prepend(newRow);
                    // Renumber index kolom pertama
                    tbody.find('tr').each(function(i){
                        $(this).find('td').first().text(i+1);
                    });

                    // Update badge total
                    const badge = $('.stats-badge');
                    const match = badge.text().match(/Total:\s*(\d+)/);
                    if (match) {
                        const current = parseInt(match[1], 10) + 1;
                        badge.html(`<i class="fas fa-layer-group me-1"></i>Total: ${current.toLocaleString('id-ID')} kategori`);
                    } else {
                        // Fallback jika struktur teks berubah
                        badge.html(`<i class="fas fa-layer-group me-1"></i>Total: ${$('#kategoriTable tbody tr').length} kategori`);
                    }

                    Swal.fire({
                        icon: 'success',
                        title: 'Sukses',
                        text: response.message,
                        timer: 1200,
                        showConfirmButton: false
                    });
                },
                error: function(xhr) {
                    let errorMessage = 'Terjadi kesalahan saat menyimpan data.';
                    if (xhr.responseJSON && xhr.responseJSON.message) {
                        errorMessage = xhr.responseJSON.message;
                    }
                    Swal.fire({
                        icon: 'error',
                        title: 'Error',
                        text: errorMessage
                    });
                }
            });
        });

        // Handler Edit Kategori
        $('#formEditKategori').on('submit', function(e) {
            e.preventDefault();
            const form = $(this);
            const url = form.attr('action');

            $.ajax({
                url: url,
                type: 'POST', // Menggunakan POST karena method PUT di-override
                data: form.serialize(),
                success: function(response) {
                    $('#editKategoriModal').modal('hide');
                    // Perbarui baris yang sesuai (cari tombol yang membuka modal)
                    const id = $('#edit_id').val();
                    const nama = $('#edit_nama_kategori').val();
                    const rowBtn = $(`#kategoriTable button[data-id='${id}'][data-bs-target='#editKategoriModal']`);
                    const row = rowBtn.closest('tr');
                    row.find('td').eq(1).text(nama);

                    Swal.fire({
                        icon: 'success',
                        title: 'Sukses',
                        text: response.message,
                        timer: 1200,
                        showConfirmButton: false
                    });
                },
                error: function(xhr) {
                    let errorMessage = 'Terjadi kesalahan saat mengubah data.';
                    if (xhr.responseJSON && xhr.responseJSON.message) {
                        errorMessage = xhr.responseJSON.message;
                    }
                    Swal.fire({
                        icon: 'error',
                        title: 'Error',
                        text: errorMessage
                    });
                }
            });
        });

        // Handler Hapus Kategori
        $('#formHapusKategori').on('submit', function(e) {
            e.preventDefault();

            const form = $(this);
            const url = form.attr('action');

            Swal.fire({
                title: 'Anda yakin?',
                text: "Data yang dihapus tidak dapat dikembalikan!",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#d33',
                cancelButtonColor: '#6c757d',
                confirmButtonText: 'Ya, hapus!',
                cancelButtonText: 'Batal'
            }).then((result) => {
                if (result.isConfirmed) {
                    $.ajax({
                        url: url,
                        type: 'POST', // Menggunakan POST karena method DELETE di-override
                        data: form.serialize(),
                        success: function(response) {
                            Swal.fire({
                                icon: 'success',
                                title: 'Terhapus!',
                                text: response.message,
                                timer: 1500,
                                showConfirmButton: false
                            }).then(() => {
                                location.reload();
                            });
                        },
                        error: function(xhr) {
                            Swal.fire({
                                icon: 'error',
                                title: 'Error',
                                text: 'Terjadi kesalahan saat menghapus data.'
                            });
                        }
                    });
                }
            });
        });
    </script>
@endpush
