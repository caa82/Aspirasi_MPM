<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Aspirasi;
use App\Models\Kategori;
use App\Models\Departemen;
use Illuminate\Support\Str;

class AspirationController extends Controller
{
    /**
     * Display the submission form and landing page.
     */
    public function index()
    {
        $categories = Kategori::where('status', 'Aktif')->get();
        $departments = Departemen::where('status', 'Aktif')->get();
        
        return view('home', compact('categories', 'departments'));
    }

    /**
     * Store a new aspiration.
     */
    public function store(Request $request)
    {
        $request->validate([
            'id_kategori'   => 'required|exists:kategori,id_kategori',
            'id_departemen' => 'required|exists:departemen,id_departemen',
            'judul'         => 'required|string|max:150',
            'deskripsi'     => 'required|string|max:255',
            'lampiran'      => 'required|file|mimes:jpg,jpeg,png,gif,mp4,mov,avi,mkv|max:20480', // limit 20MB
        ], [
            'id_kategori.required'   => 'Kategori harus dipilih.',
            'id_departemen.required' => 'Departemen tujuan harus dipilih.',
            'judul.required'         => 'Judul aspirasi wajib diisi.',
            'judul.max'              => 'Judul aspirasi maksimal 150 karakter.',
            'deskripsi.required'     => 'Deskripsi aspirasi wajib diisi.',
            'deskripsi.max'          => 'Deskripsi aspirasi maksimal 255 karakter.',
            'lampiran.required'      => 'Bukti aspirasi berupa foto/video wajib diunggah.',
            'lampiran.file'          => 'Bukti harus berupa file yang valid.',
            'lampiran.mimes'         => 'Format bukti harus berupa foto (jpg, jpeg, png, gif) atau video (mp4, mov, avi, mkv).',
            'lampiran.max'           => 'Ukuran bukti maksimal adalah 20MB.',
        ]);

        // Generate a unique id_aspirasi (max VARCHAR(20))
        do {
            $id_aspirasi = 'ASP-' . Str::upper(Str::random(8));
        } while (Aspirasi::where('id_aspirasi', $id_aspirasi)->exists());

        // Handle attachment upload
        $filePath = null;
        if ($request->hasFile('lampiran')) {
            $file = $request->file('lampiran');
            $fileName = $id_aspirasi . '_' . time() . '.' . $file->getClientOriginalExtension();
            // Store directly in public disk (under uploads/aspirasi)
            $file->move(public_path('uploads/aspirasi'), $fileName);
            $filePath = 'uploads/aspirasi/' . $fileName;
        }

        // Create the aspiration record
        Aspirasi::create([
            'id_aspirasi'   => $id_aspirasi,
            'id_kategori'   => $request->id_kategori,
            'id_departemen' => $request->id_departemen,
            'judul'         => $request->judul,
            'deskripsi'     => $request->deskripsi,
            'lampiran'      => $filePath,
            'status'        => 'di proses', // Initial status
        ]);

        return redirect()->route('home')->with([
            'success_code' => $id_aspirasi,
            'success_message' => 'Aspirasi Anda berhasil dikirim! Silakan simpan kode tracking di bawah ini untuk memantau status aspirasi Anda.'
        ]);
    }

    /**
     * Show tracking page and search results.
     */
    public function track(Request $request)
    {
        $code = $request->input('code');
        $aspiration = null;

        if ($code) {
            $code = trim(Str::upper($code));
            $aspiration = Aspirasi::with(['kategori', 'departemen', 'tanggapan.user'])
                ->where('id_aspirasi', $code)
                ->first();
                
            if (!$aspiration) {
                return view('track', [
                    'error' => 'Kode tracking tidak ditemukan. Silakan periksa kembali kode Anda.',
                    'code' => $code
                ]);
            }
        }

        return view('track', compact('aspiration', 'code'));
    }

    /**
     * Show the public dashboard of finished/resolved aspirations (approved or rejected).
     */
    public function kinerja(Request $request)
    {
        $departments = Departemen::all();
        $categories = Kategori::all();

        $query = Aspirasi::with(['kategori', 'departemen', 'tanggapan.user'])
            ->whereIn('status', ['di setujui', 'di tolak']);

        // Filter by Department
        if ($request->filled('departemen')) {
            $query->where('id_departemen', $request->departemen);
        }

        // Filter by Category
        if ($request->filled('kategori')) {
            $query->where('id_kategori', $request->kategori);
        }

        $aspirations = $query->latest()->get();

        return view('kinerja', compact('aspirations', 'departments', 'categories'));
    }
}
