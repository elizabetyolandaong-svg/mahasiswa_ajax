
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Mahasiswa | Akademik</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <style>
        body { background: #f3f5f9; font-family: Arial, sans-serif; }
        .navbar { background: #183153; }
        .card { border: 0; border-radius: 12px; }
        .page-title { color: #183153; }
        .table thead th { background: #eaf0f8; color: #183153; padding: 15px; }
        .table tbody td { padding: 13px; }
        .btn-primary { background: #183153; border-color: #183153; }
        .btn-primary:hover { background: #294c75; }
        .modal-content { border: 0; border-radius: 12px; }
    </style>
</head>
<body>

<nav class="navbar navbar-dark shadow-sm">
    <div class="container">
        <span class="navbar-brand fw-bold">
            <i class="bi bi-mortarboard-fill me-2"></i>AKADEMIK MAHASISWA
        </span>
    </div>
</nav>

<div class="container py-5">
    <div class="d-flex justify-content-between align-items-center flex-wrap gap-3 mb-4">
        <div>
            <h3 class="fw-bold page-title mb-1">Data Mahasiswa</h3>
            <p class="text-secondary mb-0">Pengelolaan data mahasiswa terintegrasi RESTful API dan AJAX.</p>
        </div>
        <button class="btn btn-primary" onclick="tambahMahasiswa()">
            <i class="bi bi-plus-lg me-1"></i> Tambah Mahasiswa
        </button>
    </div>

    <div class="row g-3 mb-4">
        <div class="col-md-4">
            <div class="card shadow-sm p-3">
                <div class="text-secondary small">Total Mahasiswa</div>
                <h3 class="fw-bold page-title mb-0" id="totalMahasiswa">0</h3>
            </div>
        </div>
        <div class="col-md-8">
            <div class="card shadow-sm p-3 h-100 d-flex justify-content-center">
                <div class="text-secondary small">Status Koneksi API</div>
                <div class="fw-semibold text-success" id="statusAPI">
                    <i class="bi bi-arrow-repeat me-1"></i Menghubungkan...
                </div>
            </div>
        </div>
    </div>

    <div class="card shadow-sm">
        <div class="card-body p-4">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h5 class="fw-bold mb-0">Daftar Mahasiswa</h5>
                <button class="btn btn-outline-primary btn-sm" onclick="tampilData()">
                    <i class="bi bi-arrow-clockwise"></i> Refresh Data
                </button>
            </div>

            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>NIM</th>
                            <th>Nama Mahasiswa</th>
                            <th>Program Studi</th>
                            <th class="text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody id="dataMahasiswa">
                        <tr><td colspan="5" class="text-center py-4">Memuat data...</td></tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="modalMahasiswa" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content shadow">
            <div class="modal-header text-white" style="background:#183153">
                <h5 class="modal-title" id="judulModal">Tambah Mahasiswa</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body p-4">
                <form id="formMahasiswa">
                    <input type="hidden" id="mahasiswa_id">

                    <div class="mb-3">
                        <label class="form-label fw-semibold">NIM</label>
                        <input type="text" id="nim" class="form-control" placeholder="Masukkan NIM" required maxlength="50">
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold">Nama Mahasiswa</label>
                        <input type="text" id="nama" class="form-control" placeholder="Masukkan nama mahasiswa" required maxlength="255">
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold">Program Studi</label>
                        <input type="text" id="prodi" class="form-control" placeholder="Masukkan program studi" required maxlength="255">
                    </div>

                    <div class="d-flex justify-content-end gap-2">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-primary" id="btnSimpan">
                            <i class="bi bi-save me-1"></i> Simpan Data
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
const API_URL = '/api/mahasiswa';
const modalMahasiswa = new bootstrap.Modal(document.getElementById('modalMahasiswa'));

function notifikasiBerhasil(pesan) {
    Swal.fire({
        icon: 'success',
        title: 'Berhasil!',
        text: pesan,
        confirmButtonColor: '#183153'
    });
}

function notifikasiGagal(pesan) {
    Swal.fire({
        icon: 'error',
        title: 'Gagal!',
        text: pesan,
        confirmButtonColor: '#dc3545'
    });
}

function escapeHTML(value) {
    return String(value ?? '').replace(/[&<>"']/g, char => ({
        '&': '&amp;',
        '<': '&lt;',
        '>': '&gt;',
        '"': '&quot;',
        "'": '&#039;'
    })[char]);
}

async function requestAPI(url, options = {}) {
    const response = await fetch(url, {
        ...options,
        headers: {
            'Accept': 'application/json',
            ...(options.body ? {'Content-Type': 'application/json'} : {}),
            ...options.headers
        }
    });

    const result = await response.json();

    if (!response.ok) {
        throw result;
    }

    return result;
}

function pesanError(error) {
    if (error.errors) {
        return Object.values(error.errors).flat().join('\n');
    }

    return error.message || 'Terjadi kesalahan pada sistem.';
}

async function tampilData() {
    const tbody = document.getElementById('dataMahasiswa');

    try {
        const data = await requestAPI(API_URL);

        document.getElementById('totalMahasiswa').textContent = data.length;
        document.getElementById('statusAPI').innerHTML =
            '<i class="bi bi-check-circle-fill me-1"></i> Terhubung ke API';

        if (data.length === 0) {
            tbody.innerHTML = `
                <tr>
                    <td colspan="5" class="text-center text-secondary py-4">
                        Belum ada data mahasiswa.
                    </td>
                </tr>`;
            return;
        }

        tbody.innerHTML = data.map((m, index) => `
            <tr>
                <td>${index + 1}</td>
                <td>${escapeHTML(m.nim)}</td>
                <td>${escapeHTML(m.nama)}</td>
                <td>${escapeHTML(m.prodi)}</td>
                <td class="text-center">
                    <button class="btn btn-warning btn-sm me-1"
                        onclick="editMahasiswa(${Number(m.id)})">
                        <i class="bi bi-pencil-square"></i> Edit
                    </button>
                    <button class="btn btn-danger btn-sm"
                        onclick="hapusMahasiswa(${Number(m.id)})">
                        <i class="bi bi-trash"></i> Hapus
                    </button>
                </td>
            </tr>
        `).join('');

    } catch (error) {
        document.getElementById('statusAPI').innerHTML =
            '<i class="bi bi-x-circle-fill me-1"></i> Koneksi API gagal';

        tbody.innerHTML = `
            <tr>
                <td colspan="5" class="text-center text-danger py-4">
                    ${escapeHTML(pesanError(error))}
                </td>
            </tr>`;

        notifikasiGagal(pesanError(error));
    }
}

function tambahMahasiswa() {
    document.getElementById('formMahasiswa').reset();
    document.getElementById('mahasiswa_id').value = '';
    document.getElementById('judulModal').textContent = 'Tambah Mahasiswa';
    modalMahasiswa.show();
}

async function editMahasiswa(id) {
    try {
        const mahasiswa = await requestAPI(`${API_URL}/${id}`);

        document.getElementById('mahasiswa_id').value = mahasiswa.id;
        document.getElementById('nim').value = mahasiswa.nim;
        document.getElementById('nama').value = mahasiswa.nama;
        document.getElementById('prodi').value = mahasiswa.prodi;

        document.getElementById('judulModal').textContent = 'Edit Mahasiswa';
        modalMahasiswa.show();

    } catch (error) {
        notifikasiGagal(pesanError(error));
    }
}

document.getElementById('formMahasiswa').addEventListener('submit', async function(e) {
    e.preventDefault();

    const id = document.getElementById('mahasiswa_id').value;

    const data = {
        nim: document.getElementById('nim').value.trim(),
        nama: document.getElementById('nama').value.trim(),
        prodi: document.getElementById('prodi').value.trim()
    };

    if (!data.nim || !data.nama || !data.prodi) {
        notifikasiGagal('Semua formulir wajib diisi.');
        return;
    }

    const tombol = document.getElementById('btnSimpan');
    tombol.disabled = true;
    tombol.textContent = 'Menyimpan...';

    try {
        const result = await requestAPI(
            id ? `${API_URL}/${id}` : API_URL,
            {
                method: id ? 'PUT' : 'POST',
                body: JSON.stringify(data)
            }
        );

        modalMahasiswa.hide();
        document.getElementById('formMahasiswa').reset();
        document.getElementById('mahasiswa_id').value = '';

        await tampilData();
        notifikasiBerhasil(result.message);

    } catch (error) {
        notifikasiGagal(pesanError(error));

    } finally {
        tombol.disabled = false;
        tombol.innerHTML = '<i class="bi bi-save me-1"></i> Simpan Data';
    }
});

async function hapusMahasiswa(id) {
    const konfirmasi = await Swal.fire({
        title: 'Hapus Data?',
        text: 'Data mahasiswa yang dihapus tidak dapat dikembalikan.',
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#dc3545',
        cancelButtonColor: '#6c757d',
        confirmButtonText: 'Ya, Hapus!',
        cancelButtonText: 'Batal'
    });

    if (!konfirmasi.isConfirmed) return;

    try {
        const result = await requestAPI(`${API_URL}/${id}`, {
            method: 'DELETE'
        });

        await tampilData();
        notifikasiBerhasil(result.message);

    } catch (error) {
        notifikasiGagal(pesanError(error));
    }
}

document.addEventListener('DOMContentLoaded', tampilData);
</script>

</body>
</html>
