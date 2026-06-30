@extends('layout')

@section('title', 'Dashboard Admin MPM - Politeknik Astra')

@section('content')
<div class="dashboard-wrapper">
    <!-- Sidebar Navigation -->
    <aside class="sidebar">
        <div style="margin-bottom: 30px; text-align: center; border-bottom: 1px solid var(--border-color); padding-bottom: 20px;">
            <img src="{{ asset('img/logo_mpm.png') }}" alt="Logo MPM" style="height: 60px; width: 60px; border-radius: 50%; object-fit: cover; margin-bottom: 10px;">
            <span style="font-size: 0.85rem; color: var(--text-muted); font-weight: 700; display: block; text-transform: uppercase;">Sudah Masuk Sebagai</span>
            <strong style="font-size: 1.1rem; color: var(--text-main); display: block; margin-top: 4px;">{{ Auth::user()->nama }}</strong>
            <span class="badge badge-ajukan" style="margin-top: 6px;">{{ Auth::user()->role }}</span>
        </div>

        <h3 class="sidebar-title">Menu Utama</h3>
        <ul class="sidebar-menu">
            <li class="sidebar-item">
                <a href="{{ route('admin.dashboard') }}" class="sidebar-link active">
                    📂 Kelola Aspirasi
                </a>
            </li>
            <li class="sidebar-item" style="margin-top: 30px; border-top: 1px solid var(--border-color); padding-top: 20px;">
                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit" class="sidebar-link" style="width: 100%; border: none; background: transparent; cursor: pointer; text-align: left; color: var(--danger);">
                        🚪 Keluar (Logout)
                    </button>
                </form>
            </li>
        </ul>
    </aside>

    <!-- Main Content Area -->
    <main style="padding: 30px 40px; overflow-y: auto;">
        
        <!-- Alerts and Messages -->
        @if(session('success'))
            <div style="background-color: var(--success-light); border: 1.5px solid rgba(16, 185, 129, 0.3); padding: 16px; border-radius: var(--radius-md); margin-bottom: 24px; color: var(--success); font-weight: 700;">
                ✔️ {{ session('success') }}
            </div>
        @endif

        @if($errors->any())
            <div style="background-color: var(--danger-light); border: 1.5px solid rgba(239, 68, 68, 0.3); padding: 16px; border-radius: var(--radius-md); margin-bottom: 24px; color: var(--danger);">
                <h4 style="font-weight: 700; margin-bottom: 8px;">Terdapat kesalahan pada input Anda:</h4>
                <ul style="padding-left: 20px; font-size: 0.9rem;">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <!-- Statistics Panel -->
        <section class="stats-grid">
            <div class="stat-card">
                <div class="stat-icon total">📂</div>
                <div>
                    <div class="stat-val">{{ $stats['total'] }}</div>
                    <div class="stat-lbl">Total Aspirasi</div>
                </div>
            </div>
            <div class="stat-card">
                <div class="stat-icon proses">⏳</div>
                <div>
                    <div class="stat-val">{{ $stats['proses'] }}</div>
                    <div class="stat-lbl">Di Proses</div>
                </div>
            </div>
            <div class="stat-card">
                <div class="stat-icon tinjau">🔍</div>
                <div>
                    <div class="stat-val">{{ $stats['tinjau'] }}</div>
                    <div class="stat-lbl">Di Tinjau</div>
                </div>
            </div>
            <div class="stat-card">
                <div class="stat-icon setujui">🟢</div>
                <div>
                    <div class="stat-val">{{ $stats['setujui'] }}</div>
                    <div class="stat-lbl">Di Setujui</div>
                </div>
            </div>
            <div class="stat-card">
                <div class="stat-icon tolak">🔴</div>
                <div>
                    <div class="stat-val">{{ $stats['tolak'] }}</div>
                    <div class="stat-lbl">Di Tolak</div>
                </div>
            </div>
        </section>

        <!-- Filters and Reports -->
        <section class="filter-card">
            <h3 style="font-weight: 700; font-size: 1rem; margin-bottom: 16px; color: var(--text-main);">🔍 Pencarian & Unduh Laporan</h3>
            <form action="{{ route('admin.dashboard') }}" method="GET" style="margin-bottom: 20px;">
                <div class="filter-grid">
                    <div class="form-group" style="margin-bottom: 0;">
                        <label for="filter-bulan" class="form-label">Filter Bulan</label>
                        <input type="month" name="bulan" id="filter-bulan" class="form-control" value="{{ request('bulan') }}">
                    </div>

                    <div class="form-group" style="margin-bottom: 0;">
                        <label for="filter-dept" class="form-label">Filter Departemen</label>
                        <select name="departemen" id="filter-dept" class="form-control">
                            <option value="">Semua Departemen</option>
                            @foreach($departments as $dept)
                                <option value="{{ $dept->id_departemen }}" {{ request('departemen') == $dept->id_departemen ? 'selected' : '' }}>
                                    {{ $dept->nama_departemen }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div style="display: flex; gap: 8px;">
                        <button type="submit" class="btn btn-primary" style="padding: 12px 20px;">Filter</button>
                        <a href="{{ route('admin.dashboard') }}" class="btn btn-secondary" style="padding: 12px 20px;">Reset</a>
                    </div>
                </div>
            </form>

            <div style="border-top: 1.5px solid var(--border-color); padding-top: 16px; display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 12px;">
                <span style="font-size: 0.88rem; color: var(--text-muted); font-weight: 500;">
                    Ditemukan: <strong>{{ $aspirations->count() }}</strong> data aspirasi sesuai filter.
                </span>
                
                <div style="display: flex; gap: 10px;">
                    <a href="{{ route('admin.export.pdf', request()->query()) }}" class="btn btn-secondary" style="background-color: hsl(354, 75%, 95%); color: var(--danger); border-color: rgba(239, 68, 68, 0.2); font-size: 0.85rem; padding: 10px 16px;">
                        📄 PDF Report
                    </a>
                    <a href="{{ route('admin.export.excel', request()->query()) }}" class="btn btn-secondary" style="background-color: hsl(145, 63%, 95%); color: var(--success); border-color: rgba(16, 185, 129, 0.2); font-size: 0.85rem; padding: 10px 16px;">
                        📊 Excel Report
                    </a>
                </div>
            </div>
        </section>

        <!-- Data Table -->
        <section class="table-wrapper">
            <div class="table-responsive">
                <table class="custom-table">
                    <thead>
                        <tr>
                            <th>ID Aspirasi</th>
                            <th>Tanggal</th>
                            <th>Kategori</th>
                            <th>Departemen</th>
                            <th>Judul</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($aspirations as $asp)
                            <tr>
                                <td>
                                    <strong style="color: var(--primary); font-family: monospace; font-size: 0.95rem;">
                                        {{ $asp->id_aspirasi }}
                                    </strong>
                                </td>
                                <td>{{ $asp->created_at->format('d-m-Y H:i') }}</td>
                                <td><span class="badge badge-ajukan" style="background-color: var(--primary-light); color: var(--primary);">{{ $asp->kategori->nama_kategori }}</span></td>
                                <td>{{ $asp->departemen->nama_departemen }}</td>
                                <td>
                                    <span style="font-weight: 600; display: block; max-width: 200px; overflow: hidden; text-overflow: ellipsis; white-space: nowrap;">
                                        {{ $asp->judul }}
                                    </span>
                                </td>
                                <td>
                                    @php
                                        $statusClass = str_replace(' ', '-', $asp->status);
                                    @endphp
                                    <span class="badge badge-{{ $statusClass }}">{{ $asp->status }}</span>
                                </td>
                                <td>
                                    <div class="action-btns">
                                        <!-- View Details Button -->
                                        <button class="btn-icon btn-icon-view" 
                                            title="Lihat Detail"
                                            data-id="{{ $asp->id_aspirasi }}"
                                            data-judul="{{ $asp->judul }}"
                                            data-deskripsi="{{ $asp->deskripsi }}"
                                            data-kategori="{{ $asp->kategori->nama_kategori }}"
                                            data-departemen="{{ $asp->departemen->nama_departemen }}"
                                            data-status="{{ $asp->status }}"
                                            data-lampiran="{{ $asp->lampiran }}"
                                            data-tanggal="{{ $asp->created_at->format('d F Y H:i') }}"
                                            data-alasan="{{ $asp->alasan_penolakan }}"
                                            data-dokumentasi="{{ $asp->dokumentasi_persetujuan }}"
                                            data-tanggapan="{{ json_encode($asp->tanggapan) }}"
                                            onclick="openDetailModal(this)">
                                            👁️
                                        </button>
                                        
                                        <!-- Update Status Button -->
                                        <button class="btn-icon" 
                                            style="background-color: var(--info-light); color: var(--info);"
                                            title="Ubah Status"
                                            onclick="openStatusModal('{{ $asp->id_aspirasi }}', '{{ $asp->status }}')">
                                            ✏️
                                        </button>
                                        
                                        <!-- Add Tanggapan Button -->
                                        <button class="btn-icon" 
                                            style="background-color: var(--primary-light); color: var(--primary);"
                                            title="Beri Tanggapan"
                                            onclick="openTanggapanModal('{{ $asp->id_aspirasi }}')">
                                            💬
                                        </button>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" style="text-align: center; padding: 40px; color: var(--text-muted); font-style: italic;">
                                    Belum ada data aspirasi mahasiswa yang terdaftar.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </section>
    </main>
</div>

<!-- ================= MODALS ================= -->

<!-- 1. MODAL DETAIL ASPIRASI -->
<div id="detail-modal" class="modal-overlay">
    <div class="modal-box">
        <div class="modal-header">
            <h3 class="modal-title">Detail Aspirasi Mahasiswa</h3>
            <button class="modal-close" onclick="closeModal('detail-modal')">&times;</button>
        </div>
        <div class="modal-body">
            <div class="detail-item">
                <div class="detail-label">ID / Kode Lacak</div>
                <div class="detail-value" id="det-id" style="font-family: monospace; font-weight: 700; color: var(--primary);"></div>
            </div>
            
            <div class="detail-item">
                <div class="detail-label">Judul</div>
                <div class="detail-value" id="det-judul" style="font-weight: 700;"></div>
            </div>

            <div class="form-row">
                <div class="detail-item">
                    <div class="detail-label">Kategori</div>
                    <div class="detail-value" id="det-kategori"></div>
                </div>
                <div class="detail-item">
                    <div class="detail-label">Tujuan Departemen</div>
                    <div class="detail-value" id="det-departemen"></div>
                </div>
            </div>

            <div class="form-row">
                <div class="detail-item">
                    <div class="detail-label">Tanggal Masuk</div>
                    <div class="detail-value" id="det-tanggal"></div>
                </div>
                <div class="detail-item">
                    <div class="detail-label">Status Saat Ini</div>
                    <div class="detail-value">
                        <span id="det-status" class="badge"></span>
                    </div>
                </div>
            </div>

            <div class="detail-item">
                <div class="detail-label">Deskripsi Aspirasi</div>
                <div class="detail-value" id="det-deskripsi" style="white-space: pre-wrap;"></div>
            </div>

            <div class="detail-item">
                <div class="detail-label">Bukti Lampiran (Foto/Video)</div>
                <div id="det-media-container"></div>
            </div>

            <!-- Dynamic Rejection Section -->
            <div class="detail-item" id="det-rejection-section" style="display: none; background: var(--danger-light); padding: 12px; border-radius: var(--radius-md); border: 1px solid rgba(239, 68, 68, 0.2);">
                <div class="detail-label" style="color: var(--danger);">Alasan Penolakan</div>
                <div class="detail-value" id="det-alasan" style="color: var(--text-main);"></div>
            </div>

            <!-- Dynamic Approval Section -->
            <div class="detail-item" id="det-approval-section" style="display: none; background: var(--success-light); padding: 12px; border-radius: var(--radius-md); border: 1px solid rgba(16, 185, 129, 0.2);">
                <div class="detail-label" style="color: var(--success);">Dokumentasi Persetujuan</div>
                <a href="#" id="det-doc-link" download class="btn btn-success" style="padding: 6px 12px; font-size: 0.8rem; margin-top: 6px;">⬇️ Unduh Dokumentasi</a>
                <span id="det-doc-empty" style="font-size: 0.85rem; color: var(--text-muted); font-style: italic;">File dokumentasi belum diunggah.</span>
            </div>

            <!-- Tanggapan Trail -->
            <div class="detail-item">
                <div class="detail-label">Histori Tanggapan MPM</div>
                <div id="det-tanggapan-list"></div>
            </div>
        </div>
        <div class="modal-footer">
            <button type="button" class="btn btn-secondary" onclick="closeModal('detail-modal')">Tutup</button>
        </div>
    </div>
</div>

<!-- 2. MODAL UPDATE STATUS -->
<div id="status-modal" class="modal-overlay">
    <div class="modal-box">
        <div class="modal-header">
            <h3 class="modal-title">Perbarui Status Aspirasi</h3>
            <button class="modal-close" onclick="closeModal('status-modal')">&times;</button>
        </div>
        <form id="status-form" method="POST" enctype="multipart/form-data">
            @csrf
            <div class="modal-body">
                <div class="form-group">
                    <label for="status-select" class="form-label">Pilih Status Baru</label>
                    <select name="status" id="status-select" class="form-control" onchange="toggleStatusInputs(this.value)" required>
                        <option value="di proses">di proses</option>
                        <option value="di tinjau">di tinjau</option>
                        <option value="di ajukan">di ajukan</option>
                        <option value="di tolak">di tolak</option>
                        <option value="di setujui">di setujui</option>
                    </select>
                </div>
                
                <!-- Rejected specific inputs -->
                <div class="form-group" id="alasan-wrapper" style="display: none;">
                    <label for="alasan_penolakan" class="form-label">Alasan Penolakan <span style="color: var(--danger);">*Wajib</span></label>
                    <textarea name="alasan_penolakan" id="alasan_penolakan" class="form-control" placeholder="Tulis alasan penolakan aspirasi..."></textarea>
                </div>
                
                <!-- Approved specific inputs -->
                <div class="form-group" id="dokumentasi-wrapper" style="display: none;">
                    <label for="dokumentasi_persetujuan" class="form-label">Upload File Dokumentasi Persetujuan <span style="color: var(--danger);">*Wajib (Foto/PDF/Dokumen)</span></label>
                    <input type="file" name="dokumentasi_persetujuan" id="dokumentasi_persetujuan" class="form-control" accept="image/*,application/pdf,application/msword,application/vnd.openxmlformats-officedocument.wordprocessingml.document">
                    <small style="color: var(--text-muted); display: block; margin-top: 4px;">Pilih file bukti/dokumentasi persetujuan realisasi (maks 10MB)</small>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" onclick="closeModal('status-modal')">Batal</button>
                <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
            </div>
        </form>
    </div>
</div>

<!-- 3. MODAL KIRIM TANGGAPAN -->
<div id="tanggapan-modal" class="modal-overlay">
    <div class="modal-box">
        <div class="modal-header">
            <h3 class="modal-title">Kirim Tanggapan MPM</h3>
            <button class="modal-close" onclick="closeModal('tanggapan-modal')">&times;</button>
        </div>
        <form id="tanggapan-form" method="POST">
            @csrf
            <div class="modal-body">
                <p style="font-size: 0.9rem; color: var(--text-muted); margin-bottom: 16px;">
                    Tanggapan/komentar yang Anda tulis di bawah akan langsung muncul pada halaman lacak milik mahasiswa.
                </p>
                <div class="form-group">
                    <label for="isi_tanggapan" class="form-label">Tulis Tanggapan</label>
                    <textarea name="isi_tanggapan" id="isi_tanggapan" class="form-control" placeholder="Tulis tanggapan atau respons resmi di sini..." required></textarea>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" onclick="closeModal('tanggapan-modal')">Batal</button>
                <button type="submit" class="btn btn-primary">Kirim Tanggapan</button>
            </div>
        </form>
    </div>
</div>

@endsection

@section('scripts')
<script>
    // General Modal Control Functions
    function openModal(id) {
        document.getElementById(id).classList.add('active');
    }

    function closeModal(id) {
        document.getElementById(id).classList.remove('active');
    }

    // Modal Close when clicking outside box
    window.addEventListener('click', function(e) {
        document.querySelectorAll('.modal-overlay').forEach(modal => {
            if (e.target === modal) {
                modal.classList.remove('active');
            }
        });
    });

    // Populate and open Detail Modal
    function openDetailModal(button) {
        document.getElementById('det-id').textContent = button.dataset.id;
        document.getElementById('det-judul').textContent = button.dataset.judul;
        document.getElementById('det-deskripsi').textContent = button.dataset.deskripsi;
        document.getElementById('det-kategori').textContent = button.dataset.kategori;
        document.getElementById('det-departemen').textContent = button.dataset.departemen;
        document.getElementById('det-tanggal').textContent = button.dataset.tanggal;
        
        // Status Badge styling
        const status = button.dataset.status;
        const statusClass = status.replace(' ', '-');
        const badge = document.getElementById('det-status');
        badge.className = 'badge badge-' + statusClass;
        badge.textContent = status;
        
        // Show Lampiran media
        const lampiran = button.dataset.lampiran;
        const mediaContainer = document.getElementById('det-media-container');
        mediaContainer.innerHTML = '';
        if (lampiran) {
            const ext = lampiran.split('.').pop().toLowerCase();
            const videoExts = ['mp4', 'mov', 'avi', 'mkv'];
            if (videoExts.includes(ext)) {
                mediaContainer.innerHTML = `
                    <video class="preview-media" controls>
                        <source src="${window.location.origin}/${lampiran}" type="video/mp4">
                        Browser tidak mendukung pemutaran video.
                    </video>
                `;
            } else {
                mediaContainer.innerHTML = `
                    <img src="${window.location.origin}/${lampiran}" alt="Lampiran Bukti" class="preview-media">
                `;
            }
        } else {
            mediaContainer.innerHTML = '<span style="font-size:0.85rem; color:var(--text-muted); font-style:italic;">Tidak ada file lampiran</span>';
        }

        // Show Rejection section if status is ditolak
        const rejectionSection = document.getElementById('det-rejection-section');
        if (status === 'di tolak') {
            document.getElementById('det-alasan').textContent = button.dataset.alasan || 'Tidak dicantumkan alasan.';
            rejectionSection.style.display = 'block';
        } else {
            rejectionSection.style.display = 'none';
        }

        // Show Approval documentation if status is disetujui
        const approvalSection = document.getElementById('det-approval-section');
        if (status === 'di setujui') {
            const doc = button.dataset.dokumentasi;
            const docLink = document.getElementById('det-doc-link');
            const docEmpty = document.getElementById('det-doc-empty');
            
            if (doc && doc !== 'null' && doc !== '') {
                docLink.href = `${window.location.origin}/${doc}`;
                docLink.style.display = 'inline-flex';
                docEmpty.style.display = 'none';
            } else {
                docLink.style.display = 'none';
                docEmpty.style.display = 'block';
            }
            approvalSection.style.display = 'block';
        } else {
            approvalSection.style.display = 'none';
        }

        // Parse comments/tanggapan list
        const tanggapan = JSON.parse(button.dataset.tanggapan || '[]');
        const container = document.getElementById('det-tanggapan-list');
        container.innerHTML = '';
        
        if (tanggapan.length > 0) {
            let html = '<div class="tanggapan-list">';
            tanggapan.forEach(t => {
                // Formatting Date manually
                const date = new Date(t.created_at);
                const formattedDate = date.getDate().toString().padStart(2, '0') + '-' + 
                                      (date.getMonth() + 1).toString().padStart(2, '0') + '-' + 
                                      date.getFullYear() + ' ' + 
                                      date.getHours().toString().padStart(2, '0') + ':' + 
                                      date.getMinutes().toString().padStart(2, '0');
                
                // Fetching role/name from user relation mapping if present
                const user_nama = t.user ? t.user.nama : 'Anggota MPM';
                const user_role = t.user ? t.user.role : 'MPM';
                
                html += `
                    <div class="tanggapan-item">
                        <div class="tanggapan-header">
                            <span class="tanggapan-user">📌 ${user_nama} (${user_role})</span>
                            <span class="tanggapan-date">${formattedDate}</span>
                        </div>
                        <div class="tanggapan-content">${t.isi_tanggapan}</div>
                    </div>
                `;
            });
            html += '</div>';
            container.innerHTML = html;
        } else {
            container.innerHTML = '<div style="font-size:0.85rem; color:var(--text-muted); font-style:italic; text-align:center; padding: 10px 0;">Belum ada tanggapan untuk aspirasi ini.</div>';
        }

        openModal('detail-modal');
    }

    // Set action and values for Status Modal
    function openStatusModal(id, status) {
        const form = document.getElementById('status-form');
        form.action = `${window.location.origin}/admin/aspirasi/${id}/status`;
        
        const select = document.getElementById('status-select');
        select.value = status;
        
        toggleStatusInputs(status);
        openModal('status-modal');
    }

    // Show/hide fields conditionally inside status modal
    function toggleStatusInputs(status) {
        const alasan = document.getElementById('alasan-wrapper');
        const dokumentasi = document.getElementById('dokumentasi-wrapper');
        const alasanField = document.getElementById('alasan_penolakan');
        const docField = document.getElementById('dokumentasi_persetujuan');

        if (status === 'di tolak') {
            alasan.style.display = 'block';
            alasanField.required = true;
            
            dokumentasi.style.display = 'none';
            docField.required = false;
        } else if (status === 'di setujui') {
            alasan.style.display = 'none';
            alasanField.required = false;
            
            dokumentasi.style.display = 'block';
            docField.required = true;
        } else {
            alasan.style.display = 'none';
            alasanField.required = false;
            
            dokumentasi.style.display = 'none';
            docField.required = false;
        }
    }

    // Set action for Tanggapan Modal
    function openTanggapanModal(id) {
        const form = document.getElementById('tanggapan-form');
        form.action = `${window.location.origin}/admin/aspirasi/${id}/tanggapan`;
        document.getElementById('isi_tanggapan').value = '';
        openModal('tanggapan-modal');
    }
</script>
@endsection
