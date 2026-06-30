@extends('layout')

@section('title', 'Lacak Aspirasi - Politeknik Astra')

@section('content')
<div class="container" style="padding-top: 40px; padding-bottom: 60px;">
    <!-- Search Box -->
    <div class="card track-search-card" style="margin-bottom: 40px;">
        <h2>Lacak Status Aspirasi Anda</h2>
        <p>Masukkan kode tracking unik (misal: ASP-XXXXXXXX) yang Anda dapatkan saat mengirim aspirasi.</p>
        <form action="{{ route('aspirasi.track') }}" method="GET">
            <div class="track-input-group" style="max-width: 500px; margin: 0 auto;">
                <input type="text" name="code" value="{{ $code ?? '' }}" placeholder="Masukkan Kode Tracking" required>
                <button type="submit">Cari</button>
            </div>
        </form>
    </div>

    @if(isset($error))
        <div style="background-color: var(--danger-light); border: 1.5px solid rgba(239, 68, 68, 0.3); padding: 20px; border-radius: var(--radius-lg); text-align: center; max-width: 600px; margin: 0 auto;">
            <span style="font-size: 2.5rem;">⚠️</span>
            <p style="color: var(--danger); font-weight: 700; font-size: 1rem; margin-top: 10px;">{{ $error }}</p>
        </div>
    @endif

    @if(isset($aspiration) && $aspiration)
        <div class="layout-split">
            <!-- Aspiration Details -->
            <div class="card">
                <div style="display: flex; justify-content: space-between; align-items: flex-start; border-bottom: 1.5px solid var(--border-color); padding-bottom: 20px; margin-bottom: 24px; flex-wrap: wrap; gap: 16px;">
                    <div>
                        <span style="font-size: 0.85rem; color: var(--text-muted); font-weight: 700;">KODE LACAK: {{ $aspiration->id_aspirasi }}</span>
                        <h2 style="font-size: 1.6rem; font-weight: 800; color: var(--text-main); margin-top: 4px;">{{ $aspiration->judul }}</h2>
                        <div style="display: flex; gap: 8px; margin-top: 10px; flex-wrap: wrap;">
                            <span class="badge badge-ajukan">{{ $aspiration->kategori->nama_kategori }}</span>
                            <span class="badge badge-tinjau">{{ $aspiration->departemen->nama_departemen }}</span>
                        </div>
                    </div>
                    <div style="text-align: right;">
                        <span style="font-size: 0.85rem; color: var(--text-muted); display: block; font-weight: 500;">Dikirim Pada</span>
                        <strong style="color: var(--text-main); font-size: 0.95rem;">{{ $aspiration->created_at->format('d F Y H:i') }}</strong>
                    </div>
                </div>

                <!-- Description -->
                <div style="margin-bottom: 30px;">
                    <h4 style="font-size: 0.9rem; text-transform: uppercase; color: var(--text-muted); font-weight: 700; margin-bottom: 8px;">Deskripsi Aspirasi</h4>
                    <p style="font-size: 1rem; line-height: 1.6; color: var(--text-main);">
                        {{ $aspiration->deskripsi }}
                    </p>
                </div>

                <!-- Lampiran Bukti -->
                <div style="margin-bottom: 30px; padding: 20px; background: var(--bg-main); border-radius: var(--radius-md); border: 1px solid var(--border-color);">
                    <h4 style="font-size: 0.9rem; text-transform: uppercase; color: var(--text-muted); font-weight: 700; margin-bottom: 12px;">📁 Bukti Lampiran (Foto/Video)</h4>
                    @php
                        $extension = strtolower(pathinfo($aspiration->lampiran, PATHINFO_EXTENSION));
                        $videoExtensions = ['mp4', 'mov', 'avi', 'mkv'];
                    @endphp

                    @if(in_array($extension, $videoExtensions))
                        <video class="preview-media" controls style="max-height: 350px;">
                            <source src="{{ asset($aspiration->lampiran) }}" type="video/{{ $extension == 'mov' ? 'mp4' : $extension }}">
                            Browser Anda tidak mendukung tag video.
                        </video>
                    @else
                        <img src="{{ asset($aspiration->lampiran) }}" alt="Bukti Lampiran" class="preview-media" style="max-height: 350px;">
                    @endif
                    <div style="margin-top: 12px;">
                        <a href="{{ asset($aspiration->lampiran) }}" download class="btn btn-secondary" style="padding: 8px 16px; font-size: 0.85rem;">⬇️ Unduh File Bukti</a>
                    </div>
                </div>

                <!-- Status Specific Blocks: Rejected or Approved -->
                @if($aspiration->status == 'di tolak')
                    <div style="background-color: var(--danger-light); border: 1.5px solid rgba(239, 68, 68, 0.3); padding: 20px; border-radius: var(--radius-md); margin-bottom: 30px;">
                        <h4 style="color: var(--danger); font-weight: 800; margin-bottom: 6px; font-size: 1rem;">❌ Alasan Penolakan</h4>
                        <p style="color: var(--text-main); font-size: 0.95rem; line-height: 1.5;">
                            {{ $aspiration->alasan_penolakan ?? 'Tidak ada keterangan alasan penolakan.' }}
                        </p>
                    </div>
                @elseif($aspiration->status == 'di setujui')
                    <div style="background-color: var(--success-light); border: 1.5px solid rgba(16, 185, 129, 0.3); padding: 20px; border-radius: var(--radius-md); margin-bottom: 30px;">
                        <h4 style="color: var(--success); font-weight: 800; margin-bottom: 6px; font-size: 1rem;">✔️ Bukti/Dokumentasi Persetujuan</h4>
                        <p style="color: var(--text-main); font-size: 0.95rem; line-height: 1.5; margin-bottom: 12px;">
                            Aspirasi ini disetujui! Anda dapat melihat atau mengunduh file dokumentasi/bukti persetujuan di bawah ini.
                        </p>
                        @if($aspiration->dokumentasi_persetujuan)
                            <a href="{{ asset($aspiration->dokumentasi_persetujuan) }}" download class="btn btn-success" style="padding: 10px 20px; font-size: 0.9rem;">
                                📄 Unduh Dokumentasi Persetujuan
                            </a>
                        @else
                            <p style="color: var(--text-muted); font-size: 0.85rem; font-style: italic;">File dokumentasi belum diunggah.</p>
                        @endif
                    </div>
                @endif

                <!-- Comments Section (Tanggapan) -->
                <div>
                    <h3 style="font-weight: 800; border-top: 1.5px solid var(--border-color); padding-top: 24px; margin-bottom: 16px; color: var(--text-main);">💬 Tanggapan MPM ({{ $aspiration->tanggapan->count() }})</h3>
                    @if($aspiration->tanggapan->count() > 0)
                        <div class="tanggapan-list">
                            @foreach($aspiration->tanggapan as $tgp)
                                <div class="tanggapan-item">
                                    <div class="tanggapan-header">
                                        <span class="tanggapan-user">📌 {{ $tgp->user->nama }} ({{ $tgp->user->role }})</span>
                                        <span class="tanggapan-date">{{ $tgp->created_at->format('d M Y H:i') }}</span>
                                    </div>
                                    <div class="tanggapan-content">
                                        {{ $tgp->isi_tanggapan }}
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @else
                        <div style="background: var(--bg-main); border: 1px dashed var(--border-color); padding: 20px; border-radius: var(--radius-md); text-align: center; color: var(--text-muted); font-size: 0.9rem; font-style: italic;">
                            Belum ada tanggapan atau komentar dari anggota MPM.
                        </div>
                    @endif
                </div>
            </div>

            <!-- Timeline Status Tracker -->
            <div>
                <div class="card" style="position: sticky; top: 100px;">
                    <h3 style="font-weight: 800; margin-bottom: 20px; color: var(--text-main);">📌 Progres Aspirasi</h3>
                    
                    @php
                        $status = $aspiration->status;
                        
                        $isProses = in_array($status, ['di proses', 'di tinjau', 'di ajukan', 'di setujui', 'di tolak']);
                        $isTinjau = in_array($status, ['di tinjau', 'di ajukan', 'di setujui', 'di tolak']);
                        $isAjukan = in_array($status, ['di ajukan', 'di setujui', 'di tolak']);
                        
                        $isSetujui = ($status === 'di setujui');
                        $isTolak = ($status === 'di tolak');
                    @endphp

                    <div class="timeline">
                        <!-- Step 1: Di Proses -->
                        <div class="timeline-item @if($isProses && !$isTinjau && !$isTolak) active @elseif($isTinjau) completed @endif">
                            <div class="timeline-icon"></div>
                            <div class="timeline-content">
                                <h4 class="timeline-title">Aspirasi Diterima (Di Proses)</h4>
                                <span class="timeline-date">Langkah Pertama</span>
                                <p class="timeline-desc">Aspirasi Anda telah sukses masuk ke dalam database kami dan sedang menunggu verifikasi awal.</p>
                            </div>
                        </div>

                        <!-- Step 2: Di Tinjau -->
                        <div class="timeline-item @if($isTinjau && !$isAjukan && !$isTolak) active @elseif($isAjukan) completed @endif">
                            <div class="timeline-icon"></div>
                            <div class="timeline-content">
                                <h4 class="timeline-title">Sedang Ditinjau (Di Tinjau)</h4>
                                <span class="timeline-date">Langkah Kedua</span>
                                <p class="timeline-desc">Aspirasi sedang dianalisis oleh internal MPM untuk menentukan kecocokan departemen dan relevansi.</p>
                            </div>
                        </div>

                        <!-- Step 3: Di Ajukan -->
                        <div class="timeline-item @if($isAjukan && !$isSetujui && !$isTolak) active @elseif($isSetujui || $isTolak) completed @endif">
                            <div class="timeline-icon"></div>
                            <div class="timeline-content">
                                <h4 class="timeline-title">Diajukan ke Departemen (Di Ajukan)</h4>
                                <span class="timeline-date">Langkah Ketiga</span>
                                <p class="timeline-desc">Aspirasi telah diteruskan secara formal ke departemen tujuan untuk diproses lebih lanjut.</p>
                            </div>
                        </div>

                        <!-- Final Step: Di Setujui OR Di Tolak -->
                        @if($isTolak)
                            <div class="timeline-item active danger">
                                <div class="timeline-icon"></div>
                                <div class="timeline-content">
                                    <h4 class="timeline-title" style="color: var(--danger);">Ditolak (Di Tolak)</h4>
                                    <span class="timeline-date">Langkah Akhir</span>
                                    <p class="timeline-desc">Aspirasi Anda ditolak. Silakan periksa alasan penolakan di panel rincian.</p>
                                </div>
                            </div>
                        @else
                            <div class="timeline-item @if($isSetujui) active success @endif">
                                <div class="timeline-icon"></div>
                                <div class="timeline-content">
                                    <h4 class="timeline-title" @if($isSetujui) style="color: var(--success);" @endif>Disetujui & Direalisasi (Di Setujui)</h4>
                                    <span class="timeline-date">Langkah Akhir</span>
                                    <p class="timeline-desc">Aspirasi disetujui oleh departemen terkait dan dokumentasi realisasi telah dilampirkan.</p>
                                </div>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    @endif
</div>
@endsection
