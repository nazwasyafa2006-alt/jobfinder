@extends('layouts.main')
@section('title', 'Kelola Lamaran - JobFinder Bandung')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h3 class="fw-bold mb-0">
        {{ Auth::user()->role === 'admin' ? 'Semua Lamaran Masuk' : 'Lamaran Pekerjaan Saya' }}
    </h3>
    @if(Auth::user()->role === 'pelamar')
        <button type="button" class="btn btn-primary" id="btnTambahLamaran">+ Ajukan Lamaran</button>
    @endif
</div>

{{-- Alert AJAX --}}
<div id="ajaxAlert" class="alert d-none" role="alert"></div>

{{-- Tabel Data Lamaran (Dimuat via AJAX) --}}
<div class="card shadow-sm">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th>No</th>
                    @if(Auth::user()->role === 'admin')
                        <th>Nama Pelamar</th>
                    @endif
                    <th>Posisi & Perusahaan</th>
                    <th>Deskripsi Lamaran</th>
                    <th>Dokumen CV</th>
                    <th>Waktu Kirim</th>
                    <th width="160">Aksi</th>
                </tr>
            </thead>
            <tbody id="tabelLamaranBody">
                <tr>
                    <td colspan="{{ Auth::user()->role === 'admin' ? 7 : 6 }}" class="text-center py-4">
                        Memuat data lamaran...
                    </td>
                </tr>
            </tbody>
        </table>
    </div>
</div>

{{-- Modal Form Tambah / Edit Lamaran (Khusus Pelamar) --}}
@if(Auth::user()->role === 'pelamar')
<div class="modal fade" id="modalLamaran" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <form id="formLamaran" class="modal-content ajax-form" enctype="multipart/form-data">
            <div class="modal-header">
                <h5 class="modal-title fw-bold" id="modalLamaranTitle">Ajukan Lamaran Pekerjaan</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <input type="hidden" id="lamaran_id" name="id">

                <div class="mb-3">
                    <label class="form-label">Pilih Lowongan <span class="text-danger">*</span></label>
                    <select name="lowongan_id" id="lowongan_id" class="form-select">
                        <option value="">-- Pilih Lowongan --</option>
                        @foreach($lowongans as $low)
                            <option value="{{ $low->id }}">{{ $low->posisi }} - {{ $low->perusahaan }}</option>
                        @endforeach
                    </select>
                    <div class="invalid-feedback" id="error-lowongan_id"></div>
                </div>

                <div class="mb-3">
                    <label class="form-label">Deskripsi Singkat Lamaran <span class="text-danger">*</span></label>
                    <textarea name="deskripsi_lamaran" id="deskripsi_lamaran" rows="3" class="form-control" placeholder="Ceritakan secara singkat kualifikasi dan pengalaman Anda..."></textarea>
                    <div class="invalid-feedback" id="error-deskripsi_lamaran"></div>
                </div>

                <div class="mb-3">
                    <label class="form-label">Upload CV (PDF/DOC/DOCX, Maks. 2 MB)</label>
                    <input type="file" name="cv_file" id="cv_file" class="form-control" accept=".pdf,.doc,.docx">
                    <div class="invalid-feedback" id="error-cv_file"></div>
                    <small class="text-muted d-block mt-1" id="infoCvLama"></small>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                <button type="submit" class="btn btn-primary" id="btnSimpanLamaran">Kirim Lamaran</button>
            </div>
        </form>
    </div>
</div>
@endif
@endsection

@push('scripts')
<script>
$(document).ready(function () {
    const userRole = "{{ Auth::user()->role }}";
    const csrfToken = $('meta[name="csrf-token"]').attr('content');
    const modalEl = document.getElementById('modalLamaran');
    const modalLamaran = modalEl ? new bootstrap.Modal(modalEl) : null;

    $.ajaxSetup({
        headers: { 'X-CSRF-TOKEN': csrfToken }
    });

    function showAlert(type, message) {
        const alertBox = $('#ajaxAlert');
        alertBox.removeClass('d-none alert-success alert-danger')
                .addClass('alert-' + type)
                .text(message);
        setTimeout(() => alertBox.addClass('d-none'), 4000);
    }

    function clearErrors() {
        $('#formLamaran .form-control, #formLamaran .form-select').removeClass('is-invalid');
        $('#formLamaran .invalid-feedback').text('');
    }

    // 1. Load Data Lamaran via AJAX
    function loadLamaran() {
        $.ajax({
            url: "{{ route('lamaran.data') }}",
            type: "GET",
            success: function (res) {
                let rows = '';
                const colSpan = userRole === 'admin' ? 7 : 6;

                if (res.data.length === 0) {
                    rows = `<tr><td colspan="${colSpan}" class="text-center text-muted py-4">Belum ada data lamaran.</td></tr>`;
                } else {
                    res.data.forEach((item, idx) => {
                        const cvBtn = item.cv_url
                            ? `<a href="${item.cv_url}" target="_blank" class="btn btn-sm btn-outline-info">Lihat CV</a>
                               <div class="small text-muted mt-1">${item.nama_cv ?? ''}</div>`
                            : `<span class="text-muted small">Tidak ada CV</span>`;

                        const editBtn = userRole === 'pelamar'
                            ? `<button type="button" class="btn btn-sm btn-warning btn-edit" data-id="${item.id}">Edit</button> `
                            : '';

                        rows += `
                            <tr>
                                <td>${idx + 1}</td>
                                ${userRole === 'admin' ? `<td class="fw-semibold">${item.nama_pelamar}</td>` : ''}
                                <td>
                                    <div class="fw-semibold">${item.posisi}</div>
                                    <small class="text-muted">${item.perusahaan}</small>
                                </td>
                                <td>${item.deskripsi_lamaran}</td>
                                <td>${cvBtn}</td>
                                <td><small>${item.created_at}</small></td>
                                <td>
                                    ${editBtn}
                                    <button type="button" class="btn btn-sm btn-danger btn-hapus" data-id="${item.id}">Hapus</button>
                                </td>
                            </tr>
                        `;
                    });
                }

                $('#tabelLamaranBody').html(rows);
            },
            error: function () {
                showAlert('danger', 'Gagal memuat data lamaran.');
            }
        });
    }

    loadLamaran();

    // 2. Buka Modal Tambah
    $('#btnTambahLamaran').on('click', function () {
        clearErrors();
        $('#formLamaran')[0].reset();
        $('#lamaran_id').val('');
        $('#infoCvLama').text('');
        $('#modalLamaranTitle').text('Ajukan Lamaran Pekerjaan');
        $('#btnSimpanLamaran').text('Kirim Lamaran');
        modalLamaran.show();
    });

    // 3. Buka Modal Edit (Ambil detail via AJAX)
    $(document).on('click', '.btn-edit', function () {
        const id = $(this).data('id');
        clearErrors();
        $('#globalLoader').css('display', 'flex');

        $.ajax({
            url: `/lamaran/${id}`,
            type: "GET",
            success: function (res) {
                $('#globalLoader').hide();
                const d = res.data;
                $('#lamaran_id').val(d.id);
                $('#lowongan_id').val(d.lowongan_id);
                $('#deskripsi_lamaran').val(d.deskripsi_lamaran);
                $('#cv_file').val('');
                $('#infoCvLama').text(d.nama_cv ? `CV saat ini: ${d.nama_cv} (kosongkan jika tidak diganti)` : '');
                $('#modalLamaranTitle').text('Edit Lamaran Pekerjaan');
                $('#btnSimpanLamaran').text('Perbarui Lamaran');
                modalLamaran.show();
            },
            error: function () {
                $('#globalLoader').hide();
                showAlert('danger', 'Gagal mengambil data lamaran.');
            }
        });
    });

    // 4. Simpan (Tambah / Update) Lamaran dengan FormData
    $('#formLamaran').on('submit', function (e) {
        e.preventDefault();
        clearErrors();

        const id = $('#lamaran_id').val();
        const formData = new FormData(this);
        let url = "{{ route('lamaran.store') }}";

        if (id) {
            url = `/lamaran/${id}`;
            formData.append('_method', 'PUT'); // Method spoofing agar upload file terbaca saat PUT
        }

        $('#globalLoader').css('display', 'flex');

        $.ajax({
            url: url,
            type: "POST",
            data: formData,
            processData: false,
            contentType: false,
            success: function (res) {
                $('#globalLoader').hide();
                modalLamaran.hide();
                showAlert('success', res.message);
                loadLamaran();
            },
            error: function (xhr) {
                $('#globalLoader').hide();
                if (xhr.status === 422) {
                    const errors = xhr.responseJSON.errors;
                    Object.keys(errors).forEach(function (field) {
                        $(`#${field}`).addClass('is-invalid');
                        $(`#error-${field}`).text(errors[field][0]);
                    });
                } else {
                    showAlert('danger', xhr.responseJSON?.message || 'Terjadi kesalahan saat menyimpan lamaran.');
                }
            }
        });
    });

    // 5. Hapus Lamaran via AJAX
    $(document).on('click', '.btn-hapus', function () {
        if (!confirm('Yakin ingin menghapus lamaran ini?')) return;

        const id = $(this).data('id');
        $('#globalLoader').css('display', 'flex');

        $.ajax({
            url: `/lamaran/${id}`,
            type: "DELETE",
            success: function (res) {
                $('#globalLoader').hide();
                showAlert('success', res.message);
                loadLamaran();
            },
            error: function (xhr) {
                $('#globalLoader').hide();
                showAlert('danger', xhr.responseJSON?.message || 'Gagal menghapus lamaran.');
            }
        });
    });
});
</script>
@endpush