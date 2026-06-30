@extends('layout')

@section('title', 'Kinerja MPM (Transparansi Aspirasi) - Politeknik Astra')

@section('content')
<div class="container" style="padding-top: 40px; padding-bottom: 60px;">
    <!-- Page Title Header -->
    <div style="text-align: center; margin-bottom: 40px;">
        <span style="font-size: 3rem;">📊</span>
        <h1 style="font-size: 2.5rem; font-weight: 800; color: var(--text-main); margin-top: 10px;">Dashboard Kinerja & Transparansi MPM</h1>
        <p style="color: var(--text-muted); max-width: 700px; margin: 10px auto 0 auto; line-height: 1.6; font-size: 1.05rem;">
            Sebagai wujud akuntabilitas, halaman ini menampilkan seluruh aspirasi mahasiswa Politeknik Astra yang telah ditindaklanjuti dan diselesaikan (**Disetujui** atau **Ditolak**) oleh MPM.
        </p>
    </div>

    <!-- Filters Section -->
    <section class="filter-card">
        <h3 style="font-weight: 700; font-size: 1.1rem; margin-bottom: 16px; color: var(--primary);">🔍 Filter Aspirasi Selesai</h3>
        <form action="{{ route('aspirasi.kinerja') }}" method="GET">
            <div class="filter-grid" style="grid-template-columns: repeat(auto-fit, minmax(220px, 1fr)) auto;">
                <div class="form-group" style="margin-bottom: 0;">
                    <label for="filter-dept" class="form-label">Tujuan Departemen</label>
                    <select name="departemen" id="filter-dept" class="form-control">
                        <option value="">Semua Departemen</option>
                        @foreach($departments as $dept)
                            <option value="{{ $dept->id_departemen }}" {{ request('departemen') == $dept->id_departemen ? 'selected' : '' }}>
                                {{ $dept->nama_departemen }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="form-group" style="margin-bottom: 0;">
                    <label for="filter-kategori" class="form-label">Kategori</label>
                    <select name="kategori" id="filter-kategori" class="form-control">
                        <option value="">Semua Kategori</option>
                        @foreach($categories as $cat)
                            <option value="{{ $cat->id_kategori }}" {{ request('kategori') == $cat->id_kategori ? 'selected' : '' }}>
                                {{ $cat->nama_kategori }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div style="display: flex; gap: 8px;">
                    <button type="submit" class="btn btn-primary" style="padding: 12px 24px;">Filter</button>
                    <a href="{{ route('aspirasi.kinerja') }}" class="btn btn-secondary" style="padding: 12px 24px;">Reset</a>
                </div>
            </div>
        </form>
    </section>

    <!-- Data Table Card -->
    <div class="table-wrapper">
        <div class="table-responsive">
            <table class="custom-table">
                <thead>
                    <tr>
                        <th style="width: 15%;">ID Aspirasi</th>
                        <th style="width: 15%;">Tanggal</th>
                        <th style="width: 15%;">Kategori</th>
                        <th style="width: 15%;">Departemen</th>
                        <th style="width: 25%;">Judul Aspirasi</th>
                        <th style="width: 15%;">Lampiran Awal</th>
                        <th style="width: 10%;">Status</th>
                        <th style="width: 10%;">Aksi</th>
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
                                <span style="font-weight: 600; display: block; max-width: 220px; overflow: hidden; text-overflow: ellipsis; white-space: nowrap;">
                                    {{ $asp->judul }}
                                </span>
                            </td>
                            <td>
                                @if($asp->lampiran)
                                    @php
                                        $ext = strtolower(pathinfo($asp->lampiran, PATHINFO_EXTENSION));
                                        $videoExts = ['mp4', 'mov', 'avi', 'mkv'];
                                    @endphp
                                    @if(in_array($ext, $videoExts))
                                        <a href="{{ asset($asp->lampiran) }}" target="_blank" style="color: var(--secondary); font-weight: 700; text-decoration: underline; font-size: 0.85rem;">
                                            🎥 Lihat Video Bukti
                                        </a>
                                    @else
                                        <a href="{{ asset($asp->lampiran) }}" target="_blank" style="color: var(--secondary); font-weight: 700; text-decoration: underline; font-size: 0.85rem;">
                                            📷 Lihat Foto Bukti
                                        </a>
                                    @endif
                                @else
                                    <span style="color: var(--text-muted); font-style: italic;">Tidak ada</span>
                                @endif
                            </td>
                            <td>
                                <span class="badge badge-{{ $asp->status == 'di setujui' ? 'setujui' : 'tolak' }}">{{ $asp->status }}</span>
                            </td>
                            <td>
                                <button class="btn btn-secondary" 
                                    style="padding: 6px 12px; font-size: 0.8rem;"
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
                                    Lihat Rincian
                                </button>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" style="text-align: center; padding: 50px; color: var(--text-muted); font-style: italic;">
                                Belum ada data aspirasi disetujui atau ditolak yang sesuai filter.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- ================= READONLY DETAIL MODAL ================= -->
<div id="detail-modal" class="modal-overlay">
    <div class="modal-box">
        <div class="modal-header">
            <h3 class="modal-title">Detail & Hasil Tindak Lanjut</h3>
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
                    <div class="detail-label">Status Akhir</div>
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
                <div class="detail-label">Bukti Lampiran Awal (Pelapor)</div>
                <div id="det-media-container"></div>
            </div>

            <!-- Dynamic Rejection Section -->
            <div class="detail-item" id="det-rejection-section" style="display: none; background: var(--danger-light); padding: 12px; border-radius: var(--radius-md); border: 1px solid rgba(239, 68, 68, 0.2);">
                <div class="detail-label" style="color: var(--danger);">Keterangan / Alasan Penolakan</div>
                <div class="detail-value" id="det-alasan" style="color: var(--text-main);"></div>
            </div>

            <!-- Dynamic Approval Section -->
            <div class="detail-item" id="det-approval-section" style="display: none; background: var(--success-light); padding: 12px; border-radius: var(--radius-md); border: 1px solid rgba(16, 185, 129, 0.2);">
                <div class="detail-label" style="color: var(--success);">Bukti / Dokumentasi Persetujuan</div>
                <a href="#" id="det-doc-link" download class="btn btn-success" style="padding: 6px 12px; font-size: 0.8rem; margin-top: 6px;">⬇️ Unduh File Dokumentasi</a>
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
@endsection

@section('scripts')
<script>
    function openModal(id) {
        document.getElementById(id).classList.add('active');
    }

    function closeModal(id) {
        document.getElementById(id).classList.remove('active');
    }

    // Modal Close when clicking outside box
    window.addEventListener('click', function(e) {
        const modal = document.getElementById('detail-modal');
        if (e.target === modal) {
            modal.classList.remove('active');
        }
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
            container.innerHTML = '<div style="font-size:0.85rem; color:var(--text-muted); font-style:italic; text-align:center; padding: 10px 0;">Belum ada tanggapan.</div>';
        }

        openModal('detail-modal');
    }
</script>
@endsection
