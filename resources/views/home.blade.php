@extends('layout')

@section('title', 'Kirim Aspirasi - Politeknik Astra')

@section('content')
<div class="container">
    <!-- Hero Header Section -->
    <section class="hero" style="display: flex; flex-direction: column; align-items: center;">
        <div style="display: flex; align-items: center; justify-content: center; gap: 16px; margin-bottom: 15px;">
            <img src="{{ asset('img/logo_mpm.png') }}" alt="Logo MPM" style="height: 70px; width: 70px; border-radius: 50%; object-fit: cover; filter: drop-shadow(0 4px 6px rgba(0,0,0,0.05));">
            <img src="{{ asset('img/logo_astra.png') }}" alt="Logo Astra" style="height: 70px; width: 70px; border-radius: 50%; object-fit: cover; filter: drop-shadow(0 4px 6px rgba(0,0,0,0.05));">
        </div>
        <div class="hero-badge">MPM Politeknik Astra</div>
        <h1 class="hero-title">Sampaikan <span>Aspirasi Anda</span><br>Demi Kemajuan Bersama</h1>
        <p class="hero-subtitle">
            Kirimkan aspirasi, kritik, atau saran Anda secara anonim. Suara Anda adalah kontribusi berharga bagi Politeknik Astra.
        </p>
        <div class="hero-actions">
            <a href="#kirim-aspirasi-section" class="btn btn-primary">Mulai Kirim Aspirasi</a>
            <a href="{{ route('aspirasi.track') }}" class="btn btn-secondary">Pantau Aspirasi Anda</a>
        </div>
    </section>

    <!-- Main Content Grid -->
    <div class="layout-split" id="kirim-aspirasi-section">
        <!-- Submission Form Card -->
        <div class="card">
            <h2 class="form-title">
                <span style="font-size: 1.8rem;">✍️</span> Form Aspirasi Mahasiswa
            </h2>
            
            @if(session('success_code'))
                <div style="background-color: var(--success-light); border: 1.5px solid rgba(16, 185, 129, 0.3); padding: 24px; border-radius: var(--radius-md); margin-bottom: 24px; text-align: center;">
                    <span style="font-size: 3rem;">🎉</span>
                    <h3 style="color: var(--success); font-weight: 800; margin-top: 10px; margin-bottom: 8px;">Aspirasi Berhasil Dikirim!</h3>
                    <p style="color: var(--text-main); font-size: 0.95rem; margin-bottom: 20px;">{{ session('success_message') }}</p>
                    
                    <div style="background: rgba(255,255,255,0.9); border: 2px dashed var(--primary); border-radius: var(--radius-md); padding: 16px; display: inline-flex; flex-direction: column; align-items: center; justify-content: center; gap: 8px;">
                        <span style="font-size: 0.75rem; color: var(--text-muted); font-weight: 700; text-transform: uppercase;">Kode Tracking Anda</span>
                        <span style="font-size: 1.75rem; font-weight: 800; color: var(--primary); letter-spacing: 2px;" id="tracking-code">{{ session('success_code') }}</span>
                        <button onclick="copyTrackingCode()" class="btn btn-secondary" style="padding: 6px 12px; font-size: 0.8rem; margin-top: 4px;">Salin Kode</button>
                    </div>
                </div>
            @endif

            @if($errors->any())
                <div style="background-color: var(--danger-light); border: 1.5px solid rgba(239, 68, 68, 0.3); padding: 16px; border-radius: var(--radius-md); margin-bottom: 24px;">
                    <h4 style="color: var(--danger); font-weight: 700; margin-bottom: 8px;">Silakan koreksi kesalahan berikut:</h4>
                    <ul style="padding-left: 20px; color: var(--text-main); font-size: 0.9rem;">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('aspirasi.store') }}" method="POST" enctype="multipart/form-data">
                @csrf
                
                <div class="form-row">
                    <div class="form-group">
                        <label for="id_kategori" class="form-label">Kategori Aspirasi</label>
                        <select name="id_kategori" id="id_kategori" class="form-control" required>
                            <option value="" disabled selected>Pilih Kategori</option>
                            @foreach($categories as $cat)
                                <option value="{{ $cat->id_kategori }}" {{ old('id_kategori') == $cat->id_kategori ? 'selected' : '' }}>
                                    {{ $cat->nama_kategori }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="form-group">
                        <label for="id_departemen" class="form-label">Tujuan Departemen</label>
                        <select name="id_departemen" id="id_departemen" class="form-control" required>
                            <option value="" disabled selected>Pilih Departemen</option>
                            @foreach($departments as $dept)
                                <option value="{{ $dept->id_departemen }}" {{ old('id_departemen') == $dept->id_departemen ? 'selected' : '' }}>
                                    {{ $dept->nama_departemen }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <div class="form-group">
                    <label for="judul" class="form-label">Judul Aspirasi</label>
                    <input type="text" name="judul" id="judul" class="form-control" value="{{ old('judul') }}" placeholder="Contoh: Perbaikan AC Kelas 302" required>
                </div>

                <div class="form-group">
                    <label for="deskripsi" class="form-label">Deskripsi Lengkap</label>
                    <textarea name="deskripsi" id="deskripsi" class="form-control" placeholder="Jelaskan secara rinci detail aspirasi atau keluhan Anda..." required>{{ old('deskripsi') }}</textarea>
                </div>

                <div class="form-group">
                    <label class="form-label">Upload Bukti Lampiran <span style="color: var(--danger); font-size: 0.8rem;">*Wajib (Foto/Video)</span></label>
                    <div class="file-upload-wrapper">
                        <div class="file-upload-icon">📁</div>
                        <div class="file-upload-text">
                            <strong>Klik untuk upload</strong> atau drag dan drop file di sini
                        </div>
                        <div style="font-size: 0.75rem; color: var(--text-muted); margin-top: 6px;">
                            Maksimal 20MB (JPG, PNG, MP4, MOV)
                        </div>
                        <input type="file" name="lampiran" id="lampiran" class="file-upload-input" accept="image/*,video/*" required>
                    </div>
                    <div class="selected-file-info" id="selected-file-info">File terpilih: -</div>
                </div>

                <button type="submit" class="btn btn-primary" style="width: 100%; margin-top: 10px;">
                    Kirim Aspirasi Secara Anonim
                </button>
            </form>
        </div>

        <!-- Information / FAQ Card -->
        <div>
            <div class="card" style="margin-bottom: 24px;">
                <h3 style="font-weight: 700; margin-bottom: 16px; color: var(--text-main);">💡 Alur Pengiriman Aspirasi</h3>
                <ul style="list-style: none; display: flex; flex-direction: column; gap: 16px;">
                    <li style="display: flex; gap: 12px; align-items: flex-start;">
                        <span style="background: var(--primary-light); color: var(--primary); width: 28px; height: 28px; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-weight: 700; flex-shrink: 0;">1</span>
                        <div>
                            <strong style="display: block; font-size: 0.95rem; margin-bottom: 2px;">Kirim Aspirasi</strong>
                            <span style="font-size: 0.85rem; color: var(--text-muted);">Isi formulir dan unggah bukti pendukung berupa gambar/video secara anonim.</span>
                        </div>
                    </li>
                    <li style="display: flex; gap: 12px; align-items: flex-start;">
                        <span style="background: var(--primary-light); color: var(--primary); width: 28px; height: 28px; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-weight: 700; flex-shrink: 0;">2</span>
                        <div>
                            <strong style="display: block; font-size: 0.95rem; margin-bottom: 2px;">Dapatkan Kode Lacak</strong>
                            <span style="font-size: 0.85rem; color: var(--text-muted);">Simpan kode tracking unik untuk memeriksa progres aspirasi Anda kapan saja.</span>
                        </div>
                    </li>
                    <li style="display: flex; gap: 12px; align-items: flex-start;">
                        <span style="background: var(--primary-light); color: var(--primary); width: 28px; height: 28px; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-weight: 700; flex-shrink: 0;">3</span>
                        <div>
                            <strong style="display: block; font-size: 0.95rem; margin-bottom: 2px;">Penanganan oleh MPM</strong>
                            <span style="font-size: 0.85rem; color: var(--text-muted);">MPM akan memverifikasi, meneruskan ke departemen terkait, dan menindaklanjutinya.</span>
                        </div>
                    </li>
                </ul>
            </div>

            <div class="card" style="background: linear-gradient(135deg, var(--primary), var(--secondary)); color: #fff; border: none;">
                <h3 style="font-weight: 800; margin-bottom: 12px; color: #fff;">🔒 Kerahasiaan Terjamin</h3>
                <p style="font-size: 0.9rem; line-height: 1.5; color: rgba(255,255,255,0.9);">
                    Sistem ini tidak merekam identitas diri Anda (Nama, NIM, atau Email). Anda sepenuhnya bersifat anonim demi kenyamanan dan keamanan dalam berpendapat.
                </p>
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
    // Show selected filename
    document.getElementById('lampiran').addEventListener('change', function(e) {
        const fileInfo = document.getElementById('selected-file-info');
        if (this.files && this.files.length > 0) {
            fileInfo.textContent = '✔️ File terpilih: ' + this.files[0].name;
            fileInfo.style.display = 'block';
        } else {
            fileInfo.style.display = 'none';
        }
    });

    // Copy tracking code function
    function copyTrackingCode() {
        const codeElement = document.getElementById('tracking-code');
        const range = document.createRange();
        range.selectNode(codeElement);
        window.getSelection().removeAllRanges();
        window.getSelection().addRange(range);
        try {
            document.execCommand('copy');
            alert('Kode tracking berhasil disalin ke clipboard!');
        } catch (err) {
            alert('Gagal menyalin kode. Silakan salin secara manual.');
        }
        window.getSelection().removeAllRanges();
    }
</script>
@endsection
