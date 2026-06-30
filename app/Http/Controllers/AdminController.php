<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Aspirasi;
use App\Models\Departemen;
use App\Models\Tanggapan;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Auth;
use Barryvdh\DomPDF\Facade\Pdf;

class AdminController extends Controller
{
    /**
     * Show admin dashboard with filtered aspirations.
     */
    public function dashboard(Request $request)
    {
        $departments = Departemen::all();
        
        // Build query for aspirations
        $query = Aspirasi::with(['kategori', 'departemen', 'tanggapan.user']);

        // Filter by Month
        if ($request->filled('bulan')) {
            $date = $request->bulan; // format 'YYYY-MM'
            $parts = explode('-', $date);
            if (count($parts) == 2) {
                $query->whereYear('created_at', $parts[0])
                      ->whereMonth('created_at', $parts[1]);
            }
        }

        // Filter by Department
        if ($request->filled('departemen')) {
            $query->where('id_departemen', $request->departemen);
        }

        $aspirations = $query->latest()->get();

        // Compute overall statistics (unfiltered for accurate overview)
        $stats = [
            'total' => Aspirasi::count(),
            'proses' => Aspirasi::where('status', 'di proses')->count(),
            'tinjau' => Aspirasi::where('status', 'di tinjau')->count(),
            'ajukan' => Aspirasi::where('status', 'di ajukan')->count(),
            'tolak' => Aspirasi::where('status', 'di tolak')->count(),
            'setujui' => Aspirasi::where('status', 'di setujui')->count(),
        ];

        return view('dashboard', compact('aspirations', 'departments', 'stats'));
    }

    /**
     * Update the status of an aspiration.
     */
    public function updateStatus(Request $request, $id)
    {
        $request->validate([
            'status' => 'required|in:di proses,di tinjau,di ajukan,di tolak,di setujui',
            'alasan_penolakan' => 'required_if:status,di tolak|nullable|string|max:255',
            'dokumentasi_persetujuan' => 'required_if:status,di setujui|nullable|file|mimes:jpg,jpeg,png,pdf,docx|max:10240',
        ], [
            'alasan_penolakan.required_if' => 'Alasan penolakan wajib diisi jika status di tolak.',
            'alasan_penolakan.max' => 'Alasan penolakan maksimal 255 karakter.',
            'dokumentasi_persetujuan.required_if' => 'Dokumentasi bukti persetujuan wajib diunggah jika status di setujui.',
            'dokumentasi_persetujuan.mimes' => 'Bukti dokumentasi harus berupa foto (jpg, jpeg, png) atau dokumen (pdf, docx).',
            'dokumentasi_persetujuan.max' => 'Ukuran file dokumentasi maksimal 10MB.',
        ]);

        $aspiration = Aspirasi::findOrFail($id);
        $aspiration->status = $request->status;

        // If rejected, save reason and clear documentation
        if ($request->status === 'di tolak') {
            $aspiration->alasan_penolakan = $request->alasan_penolakan;
            $aspiration->dokumentasi_persetujuan = null;
        } 
        // If approved, handle upload and clear rejection reason
        elseif ($request->status === 'di setujui') {
            if ($request->hasFile('dokumentasi_persetujuan')) {
                $file = $request->file('dokumentasi_persetujuan');
                $fileName = 'doc_' . $id . '_' . time() . '.' . $file->getClientOriginalExtension();
                $file->move(public_path('uploads/dokumentasi'), $fileName);
                $aspiration->dokumentasi_persetujuan = 'uploads/dokumentasi/' . $fileName;
            }
            $aspiration->alasan_penolakan = null;
        } 
        // For other statuses, clear both
        else {
            $aspiration->alasan_penolakan = null;
            $aspiration->dokumentasi_persetujuan = null;
        }

        $aspiration->save();

        return redirect()->route('admin.dashboard')->with('success', 'Status aspirasi ' . $id . ' berhasil diperbarui.');
    }

    /**
     * Add a response/comment (tanggapan) to an aspiration.
     */
    public function addTanggapan(Request $request, $id)
    {
        $request->validate([
            'isi_tanggapan' => 'required|string|max:255',
        ], [
            'isi_tanggapan.required' => 'Isi tanggapan tidak boleh kosong.',
            'isi_tanggapan.max' => 'Isi tanggapan maksimal 255 karakter.',
        ]);

        // Verify the aspiration exists
        $aspiration = Aspirasi::findOrFail($id);

        // Generate custom id_tanggapan
        do {
            $id_tanggapan = 'TGP-' . Str::upper(Str::random(8));
        } while (Tanggapan::where('id_tanggapan', $id_tanggapan)->exists());

        Tanggapan::create([
            'id_tanggapan'  => $id_tanggapan,
            'id_aspirasi'   => $aspiration->id_aspirasi,
            'id_user'       => Auth::id(), // Authenticated user
            'isi_tanggapan' => $request->isi_tanggapan,
        ]);

        return redirect()->route('admin.dashboard')->with('success', 'Tanggapan berhasil dikirim untuk aspirasi ' . $id . '.');
    }

    /**
     * Export report as PDF.
     */
    public function exportPdf(Request $request)
    {
        $query = Aspirasi::with(['kategori', 'departemen']);

        $filterDeptName = 'Semua Departemen';
        if ($request->filled('departemen')) {
            $query->where('id_departemen', $request->departemen);
            $dept = Departemen::find($request->departemen);
            if ($dept) {
                $filterDeptName = $dept->nama_departemen;
            }
        }

        $filterMonthName = 'Semua Bulan';
        if ($request->filled('bulan')) {
            $date = $request->bulan;
            $parts = explode('-', $date);
            if (count($parts) == 2) {
                $query->whereYear('created_at', $parts[0])
                      ->whereMonth('created_at', $parts[1]);
                $filterMonthName = date('F Y', strtotime($date . '-01'));
            }
        }

        $aspirations = $query->latest()->get();

        $pdf = Pdf::loadView('pdf_report', compact('aspirations', 'filterDeptName', 'filterMonthName'));
        
        return $pdf->download('Laporan_Aspirasi_' . date('Ymd_His') . '.pdf');
    }

    /**
     * Export report as Excel (UTF-8 BOM CSV format).
     */
    public function exportExcel(Request $request)
    {
        $query = Aspirasi::with(['kategori', 'departemen']);

        if ($request->filled('departemen')) {
            $query->where('id_departemen', $request->departemen);
        }

        if ($request->filled('bulan')) {
            $date = $request->bulan;
            $parts = explode('-', $date);
            if (count($parts) == 2) {
                $query->whereYear('created_at', $parts[0])
                      ->whereMonth('created_at', $parts[1]);
            }
        }

        $aspirations = $query->latest()->get();

        $headers = [
            "Content-type"        => "text/csv; charset=utf-8",
            "Content-Disposition" => "attachment; filename=Laporan_Aspirasi_" . date('Ymd_His') . ".csv",
            "Pragma"              => "no-cache",
            "Cache-Control"       => "must-revalidate, post-check=0, pre-check=0",
            "Expires"             => "0"
        ];

        $callback = function() use($aspirations) {
            $file = fopen('php://output', 'w');
            
            // Add UTF-8 BOM
            fprintf($file, chr(0xEF).chr(0xBB).chr(0xBF));
            
            // Headers
            fputcsv($file, [
                'ID Aspirasi', 
                'Tanggal Masuk', 
                'Kategori', 
                'Departemen Tujuan', 
                'Judul', 
                'Deskripsi', 
                'Status', 
                'Keterangan Tambahan'
            ]);

            foreach ($aspirations as $asp) {
                $additional = '';
                if ($asp->status === 'di tolak') {
                    $additional = 'Alasan Ditolak: ' . $asp->alasan_penolakan;
                } elseif ($asp->status === 'di setujui') {
                    $additional = 'Dokumentasi: ' . url($asp->dokumentasi_persetujuan);
                }

                fputcsv($file, [
                    $asp->id_aspirasi,
                    $asp->created_at->format('d-m-Y H:i'),
                    $asp->kategori->nama_kategori,
                    $asp->departemen->nama_departemen,
                    $asp->judul,
                    $asp->deskripsi,
                    $asp->status,
                    $additional
                ]);
            }

            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }
}
