<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Report;
use App\Models\ReportCategory;
use App\Models\ReportStatus;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Routing\Controller as BaseController;

class ReportController extends BaseController
{
    /**
     * Terapkan middleware auth pada method tertentu agar hanya user terautentikasi bisa menyimpan / mengubah laporan.
     */
    public function __construct()
    {
        // tambahkan index & show ke middleware auth jika ingin proteksi (sudah disertakan)
        $this->middleware('auth')->only(['store', 'create', 'edit', 'update', 'destroy', 'index', 'show']);
    }

    /**
     * Petugas/Admin menerima laporan (ubah status jadi "delivered")
     */
    public function claim(Request $request, Report $report)
    {
        // hanya admin|petugas
        if (!auth()->check() || !auth()->user()->hasAnyRole(['admin','petugas'])) {
            abort(403);
        }

        // Cek apakah sudah ada status "delivered" (diterima)
        $hasAccepted = $report->statuses()->where('status', 'delivered')->exists();
        
        if ($hasAccepted) {
            return back()->with('info', 'Laporan sudah diterima sebelumnya.');
        }

        // Tambahkan status "delivered" (diterima)
        $report->statuses()->create([
            'status' => 'delivered',
            'description' => 'Laporan diterima oleh ' . (auth()->user()->username ?? auth()->user()->name ?? 'petugas'),
            'image' => null,
        ]);

        return back()->with('success', 'Laporan berhasil diterima. Anda dapat meneruskan ke instansi terkait.');
    }

    /**
     * Lepaskan (unclaim) laporan yang sudah diambil
     */
    public function unclaim(Request $request, Report $report)
    {
        // Hanya admin yang boleh melepas assignment
        if (!auth()->check() || !auth()->user()->hasRole('admin')) {
            abort(403);
        }

        // Reset kolom assignment jika tersedia
        if (Schema::hasColumn('reports', 'assigned_to')) {
            $report->assigned_to = null;
        }
        if (Schema::hasColumn('reports', 'assigned_at')) {
            $report->assigned_at = null;
        }
        $report->save();

        return back()->with('success', 'Laporan telah dilepas.');
    }

    /**
     * Tandai laporan selesai (completed) oleh admin/petugas.
     */
    public function complete(Request $request, Report $report)
    {
        if (!auth()->check() || !auth()->user()->hasAnyRole(['admin','petugas'])) {
            abort(403);
        }

        // Cek status terakhir - tidak boleh complete lagi jika sudah completed atau rejected
        $latestStatus = $report->statuses()->latest('created_at')->first();
        if ($latestStatus && in_array($latestStatus->status, ['completed', 'rejected'])) {
            return redirect()->back()->with('error', 'Laporan ini sudah selesai atau ditolak.');
        }

        // AUTO ASSIGN jika belum di-assign dan user bukan admin
        if (Schema::hasColumn('reports','assigned_to')) {
            if (!$report->assigned_to && !auth()->user()->hasRole('admin')) {
                $report->assigned_to = auth()->id();
                $report->assigned_at = now();
                $report->save();
            }
        }

        $validated = $request->validate([
            'description' => 'required|string',
            'image' => 'nullable|image|max:5120',
        ]);

        $imagePath = null;
        if ($request->hasFile('image')) {
            $file = $request->file('image');
            $filename = time().'_status_'.Str::slug(pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME)).'.'.$file->getClientOriginalExtension();
            $imagePath = $file->storeAs('reports/statuses', $filename, 'public');
        }

        $report->statuses()->create([
            'status' => 'completed',
            'description' => $validated['description'],
            'image' => $imagePath,
        ]);

        // Setelah selesai, kosongkan assignment agar petugas bisa ambil tugas lain
        if (Schema::hasColumn('reports', 'assigned_to')) {
            $report->assigned_to = null;
        }
        if (Schema::hasColumn('reports', 'assigned_at')) {
            $report->assigned_at = null;
        }
        $report->save();

        return redirect()->route('reports.show', $report->id)->with('success', 'Laporan ditandai selesai.');
    }

    /**
     * Tolak laporan (rejected) oleh admin/petugas dengan alasan.
     */
    public function reject(Request $request, Report $report)
    {
        if (!auth()->check() || !auth()->user()->hasAnyRole(['admin','petugas'])) {
            abort(403);
        }

        // Cek status terakhir - tidak boleh reject jika sudah completed atau rejected
        $latestStatus = $report->statuses()->latest('created_at')->first();
        if ($latestStatus && in_array($latestStatus->status, ['completed', 'rejected'])) {
            return redirect()->back()->with('error', 'Laporan yang sudah selesai atau ditolak tidak dapat ditolak lagi.');
        }

        // AUTO ASSIGN jika belum di-assign dan user bukan admin
        if (Schema::hasColumn('reports','assigned_to')) {
            if (!$report->assigned_to && !auth()->user()->hasRole('admin')) {
                $report->assigned_to = auth()->id();
                $report->assigned_at = now();
                $report->save();
            }
        }

        $validated = $request->validate([
            'reason' => 'required|string|min:10',
        ], [
            'reason.required' => 'Alasan penolakan wajib diisi.',
            'reason.min' => 'Alasan penolakan minimal 10 karakter.',
        ]);

        // Buat status 'rejected' dengan alasan
        $report->statuses()->create([
            'status' => 'rejected',
            'description' => $validated['reason'],
            'image' => null,
        ]);

        // Langsung selesaikan laporan dengan status 'completed' - DITOLAK
        $report->statuses()->create([
            'status' => 'completed',
            'description' => 'Laporan ditolak. Alasan: ' . $validated['reason'],
            'image' => null,
        ]);

        // Kosongkan assignment jika ada
        if (Schema::hasColumn('reports', 'assigned_to')) {
            $report->assigned_to = null;
        }
        if (Schema::hasColumn('reports', 'assigned_at')) {
            $report->assigned_at = null;
        }
        $report->save();

        return redirect()->route('reports.show', $report->id)->with('success', 'Laporan berhasil ditolak dan diselesaikan.');
    }

    /**
     * Halaman kerja khusus petugas untuk laporan yang dipegang
     */
    public function work(Report $report)
    {
        if (!auth()->check() || !auth()->user()->hasAnyRole(['admin','petugas'])) {
            abort(403);
        }
        // Hanya admin atau petugas yang memegang laporan (jika kolom assignment tersedia)
        if (Schema::hasColumn('reports', 'assigned_to')) {
            if (!auth()->user()->hasRole('admin') && $report->assigned_to !== auth()->id()) {
                abort(403, 'Laporan ini bukan milik Anda.');
            }
        }

        $report->load(['category','resident','statuses','assignedTo']);
        return view('reports.work', compact('report'));
    }

    /**
     * Tambah progres (status in_progres) dengan bukti
     */
    public function progress(Request $request, Report $report)
    {
        if (!auth()->check() || !auth()->user()->hasAnyRole(['admin','petugas'])) {
            abort(403);
        }
        if (Schema::hasColumn('reports','assigned_to')) {
            if (!auth()->user()->hasRole('admin') && $report->assigned_to !== auth()->id()) {
                abort(403, 'Laporan ini bukan milik Anda.');
            }
        }

        $validated = $request->validate([
            'description' => 'required|string',
            'image' => 'nullable|image|max:5120',
        ]);

        $imagePath = null;
        if ($request->hasFile('image')) {
            $file = $request->file('image');
            $filename = time().'_progress_'.Str::slug(pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME)).'.'.$file->getClientOriginalExtension();
            $imagePath = $file->storeAs('reports/statuses', $filename, 'public');
        }

        $report->statuses()->create([
            'status' => 'in_progres',
            'description' => $validated['description'],
            'image' => $imagePath,
        ]);

        return redirect()->route('reports.work', $report->id)->with('success', 'Progres tersimpan.');
    }

    /**
     * Store: menyimpan laporan baru
     */
    public function store(Request $request)
    {
        // Validasi dasar
        $validated = $request->validate([
            'title'               => 'required|string|max:255',
            'description'         => 'required|string',
            'occurred_at'         => 'nullable|date',
            'address'             => 'nullable|string|max:500',
            'report_category_id'  => 'required|integer|exists:report_categories,id',
            'image'               => 'nullable|image|max:5120',
            'is_anonymous'        => 'nullable',
            'latitude'            => 'nullable',
            'longitude'           => 'nullable',
            'institution_target'  => 'nullable|string|max:255',
            'custom_category'     => 'nullable|string|max:255',
        ]);

        $category = ReportCategory::find($validated['report_category_id']);
        if (!$category) {
            return redirect()->back()->withInput()->withErrors(['report_category_id' => 'Kategori tidak ditemukan.']);
        }

        // Validasi tambahan: jika kategori adalah "Lainnya", custom_category wajib diisi
        if (strtolower($category->name) === 'lainnya') {
            $request->validate([
                'custom_category' => 'required|string|max:255',
            ], [
                'custom_category.required' => 'Mohon sebutkan kategori laporan Anda.',
            ]);
        }

        DB::beginTransaction();
        try {
            // Buat kode unik
            do {
                $code = 'RPT-' . strtoupper(Str::random(6));
            } while (Report::where('code', $code)->exists());

            $report = new Report();
            $report->code = $code;

            // Simpan pelapor - cari resident berdasarkan user yang login
            if (auth()->check()) {
                // Cari resident untuk user ini
                $resident = \App\Models\Resident::where('user_id', auth()->id())->first();
                
                if ($resident) {
                    $report->resident_id = $resident->id;
                } else {
                    // Jika belum ada resident, buat otomatis
                    $newResident = \App\Models\Resident::create([
                        'user_id' => auth()->id(),
                        'avatar' => ''
                    ]);
                    $report->resident_id = $newResident->id;
                }
                
                // Hanya set user_id jika kolom tersedia (untuk backward compatibility)
                if (Schema::hasColumn('reports', 'user_id')) {
                    $report->user_id = auth()->id();
                }
            } else {
                $report->resident_id = null;
                if (Schema::hasColumn('reports', 'user_id')) {
                    $report->user_id = null;
                }
            }

            $report->report_category_id = $category->id;
            $report->title = $validated['title'];
            $report->description = $validated['description'];

            // Simpan custom_category jika kategori adalah "Lainnya"
            if (Schema::hasColumn('reports', 'custom_category')) {
                if (strtolower($category->name) === 'lainnya' && !empty($validated['custom_category'])) {
                    $report->custom_category = $validated['custom_category'];
                } else {
                    $report->custom_category = null;
                }
            }

            // Upload image
            if ($request->hasFile('image')) {
                $file = $request->file('image');
                $filename = time() . '_' . Str::slug(pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME)) . '.' . $file->getClientOriginalExtension();
                $path = $file->storeAs('reports', $filename, 'public');
                $report->image = $path;
            } else {
                $report->image = ''; // Empty string untuk kolom yang tidak nullable
            }

            // Set field dengan default jika kolom ada
            if (Schema::hasColumn('reports', 'classification')) {
                $report->classification = 'pengaduan';
            }
            
            if (Schema::hasColumn('reports', 'occurred_at')) {
                $report->occurred_at = $validated['occurred_at'] ? Carbon::parse($validated['occurred_at']) : null;
            }
            
            if (Schema::hasColumn('reports', 'location_text')) {
                $report->location_text = $validated['address'] ?? '';
            }
            
            if (Schema::hasColumn('reports', 'institution_target')) {
                $report->institution_target = $validated['institution_target'] ?? '';
            }
            
            if (Schema::hasColumn('reports', 'is_anonymous')) {
                $report->is_anonymous = $request->has('is_anonymous') ? 1 : 0;
            }
            
            $report->address = $validated['address'] ?? '';
            $report->latitude = $validated['latitude'] ?? '';
            $report->longitude = $validated['longitude'] ?? '';

            // Simpan report
            $report->save();

            // Buat status awal "pending" - menunggu persetujuan admin/petugas
            $report->statuses()->create([
                'status' => 'pending',
                'description' => 'Laporan telah diterima dan menunggu persetujuan.',
                'image' => null,
            ]);

            DB::commit();

            // Redirect dengan pesan sukses
            return redirect()->route('landing')->with('success', 'Laporan Anda berhasil terkirim! Kode: ' . $report->code . ' - Menunggu persetujuan.');

        } catch (\Exception $e) {
            DB::rollBack();
            \Log::error('Report store error: '.$e->getMessage());
            return redirect()->back()->withInput()->withErrors(['error' => 'Terjadi kesalahan: ' . $e->getMessage()]);
        }
    }

    /**
     * Approve laporan (admin/petugas)
     */
    public function approve(Report $report)
    {
        if (!auth()->check() || !auth()->user()->hasAnyRole(['admin','petugas'])) {
            abort(403);
        }

        // Buat status "delivered" - laporan disetujui
        $approver = auth()->user()->username ?? auth()->user()->name ?? 'Admin';
        $report->statuses()->create([
            'status' => 'delivered',
            'description' => 'Laporan disetujui oleh ' . $approver . ' dan siap diproses.',
            'image' => null,
        ]);

        return redirect()->back()->with('success', 'Laporan berhasil disetujui dan sekarang dapat dilihat oleh masyarakat.');
    }

    /**
     * Index: daftar laporan (admin)
     */
    public function index(Request $request)
    {
        $reportsQuery = Report::with(['category','resident.user','user','statuses','forwardedToInstitution'])
                            ->latest();

        // Filter kategori jika dipilih
        if ($request->filled('category')) {
            $reportsQuery->where('report_category_id', $request->input('category'));
        }

        // Pencarian judul/kode
        if ($q = trim((string) $request->input('q'))) {
            $reportsQuery->where(function($qb) use ($q) {
                $qb->where('title', 'like', "%{$q}%")
                   ->orWhere('code', 'like', "%{$q}%");
            });
        }

        // Filter Status
        if ($request->filled('status')) {
            $status = $request->input('status');
            $statusMap = [
                'Menunggu' => 'pending',
                'Proses' => 'in_progres',
                'Selesai' => 'completed',
                'Ditolak' => 'rejected'
            ];
            $dbStatus = $statusMap[$status] ?? $status;
            
            $reportsQuery->whereHas('statuses', function($q) use ($dbStatus) {
                $q->whereIn('id', function($subQuery) use ($dbStatus) {
                    $subQuery->select(DB::raw('MAX(id)'))
                        ->from('report_statuses')
                        ->where('status', $dbStatus)
                        ->groupBy('report_id');
                });
            });
        }

        // Filter Bulan (YYYY-MM)
        if ($request->filled('month')) {
            $reportsQuery->whereRaw('DATE_FORMAT(created_at, "%Y-%m") = ?', [$request->input('month')]);
        }

        // Filter Date Range
        if ($request->filled('date_from')) {
            $reportsQuery->whereDate('created_at', '>=', $request->input('date_from'));
        }
        if ($request->filled('date_to')) {
            $reportsQuery->whereDate('created_at', '<=', $request->input('date_to'));
        }

        // Filter Assignment (sudah ditugaskan / belum)
        if ($request->filled('assigned')) {
            if ($request->input('assigned') == 'yes') {
                $reportsQuery->whereNotNull('assigned_to');
            } elseif ($request->input('assigned') == 'no') {
                $reportsQuery->whereNull('assigned_to');
            }
        }

        $reports = $reportsQuery->paginate(20)->withQueryString();
        $categories = \App\Models\ReportCategory::all();

        // Statistik untuk ditampilkan di view (seperti di pelaporan)
        $totalReports = Report::count();
        $reportsThisMonth = Report::whereMonth('created_at', now()->month)
                                 ->whereYear('created_at', now()->year)
                                 ->count();
        
        // Hitung laporan yang ditolak (status terakhir = rejected)
        $rejectedReports = Report::whereHas('statuses', function($q) {
            $q->whereIn('id', function($subQuery) {
                $subQuery->select(DB::raw('MAX(id)'))
                    ->from('report_statuses')
                    ->where('status', 'rejected')
                    ->groupBy('report_id');
            });
        })->count();

        return view('reports.index', compact('reports','categories','totalReports','reportsThisMonth','rejectedReports'));
    }

    /**
     * Show: detail satu laporan
     */
    public function show(Report $report)
    {
        $report->load(['category','resident','statuses','assignedTo']);

        // Flag: id laporan yang saat ini dipegang petugas (jika ada)
        $myActiveReportId = null;
        if (auth()->check() && \Illuminate\Support\Facades\Schema::hasColumn('reports','assigned_to')) {
            $myActiveReportId = Report::where('assigned_to', auth()->id())->value('id');
        }

        return view('reports.show', compact('report','myActiveReportId'));
    }

    /**
     * Print-friendly single report view
     */
    public function print(Report $report)
    {
        $report->load(['category','resident','statuses']);
        return view('reports.print', compact('report'));
    }

    /**
     * Print-friendly list of reports (admin)
     */
    public function printIndex(Request $request)
    {
    $reports = Report::with(['category','resident.user','user','statuses','assignedTo.resident'])
                    ->latest()
                    ->get();
        return view('reports.print_index', compact('reports'));
    }

    /**
     * Daftar "Laporan Saya" untuk pengguna biasa.
     */
    public function myIndex(Request $request)
    {
        if (!auth()->check()) abort(403);

        $reportsQuery = Report::with(['category','statuses','assignedTo.resident'])
                            ->latest();

        // Filter hanya laporan milik user ini
        if (\Illuminate\Support\Facades\Schema::hasColumn('reports','user_id')) {
            $reportsQuery->where('user_id', auth()->id());
        } else {
            // Cari resident milik user ini, lalu filter berdasarkan resident_id
            $resident = \App\Models\Resident::where('user_id', auth()->id())->first();
            if ($resident) {
                $reportsQuery->where('resident_id', $resident->id);
            } else {
                // Jika tidak ada resident, tidak akan ada laporan
                $reportsQuery->where('id', 0);
            }
        }

        if ($q = trim((string) $request->input('q'))) {
            $reportsQuery->where(function($qb) use ($q) {
                $qb->where('title', 'like', "%{$q}%")
                   ->orWhere('code', 'like', "%{$q}%");
            });
        }

        $reports = $reportsQuery->paginate(12)->withQueryString();
        return view('my_reports.index', compact('reports'));
    }

    /**
     * Detail satu "Laporan Saya" + histori status, hanya milik user tersebut.
     */
    public function myShow(Report $report)
    {
        if (!auth()->check()) abort(403);

        $belongs = false;
        if (\Illuminate\Support\Facades\Schema::hasColumn('reports','user_id')) {
            $belongs = ($report->user_id === auth()->id());
        }
        if (!$belongs) {
            // fallback: resident_id sama dengan user id (kompatibel dengan skema lama)
            if (!empty($report->resident_id) && $report->resident_id === auth()->id()) {
                $belongs = true;
            }
        }
        if (!$belongs) {
            // fallback terakhir: jika relasi resident->user ada, cek id user tersebut
            $report->loadMissing(['resident.user']);
            $belongs = optional(optional($report->resident)->user)->id === auth()->id();
        }

        if (!$belongs) {
            abort(404);
        }

        $report->load(['category','statuses','assignedTo']);
        return view('my_reports.show', compact('report'));
    }

    /**
     * Destroy: hapus laporan
     */
    public function destroy(Report $report)
    {
        // opsi: hapus file image jika ada
        try {
            if ($report->image && Storage::disk('public')->exists($report->image)) {
                Storage::disk('public')->delete($report->image);
            }
        } catch (\Throwable $e) {
            \Log::warning('Failed deleting report image: '.$e->getMessage());
        }

        $report->delete();

        return redirect()->route('reports.index')->with('success', 'Laporan dihapus.');
    }

    /**
     * Teruskan laporan ke instansi
     */
    public function forward(Request $request, Report $report)
    {
        // Hanya admin dan petugas yang bisa meneruskan
        if (!auth()->check() || !auth()->user()->hasAnyRole(['admin','petugas'])) {
            abort(403);
        }

        $validated = $request->validate([
            'institution_id' => 'required|exists:institutions,id',
            'forwarding_notes' => 'nullable|string|max:1000',
        ]);

        $report->forwarded_to_institution_id = $validated['institution_id'];
        $report->forwarded_at = now();
        $report->forwarding_notes = $validated['forwarding_notes'] ?? null;
        $report->save();

        // Tambahkan status history
        $institution = \App\Models\Institution::find($validated['institution_id']);
        $notes = $validated['forwarding_notes'] ?? null;
        $report->statuses()->create([
            'status' => 'in_progres',
            'description' => 'Laporan diteruskan ke ' . $institution->name . ($notes ? '. Catatan: ' . $notes : ''),
            'image' => null,
        ]);

        return redirect()->back()->with('success', 'Laporan berhasil diteruskan ke ' . $institution->name);
    }

    /**
     * Hapus lampiran (file) — dipanggil lewat AJAX atau form POST.
     * Menerima input 'path' yang dapat berupa Storage path (reports/xxx.jpg) atau URL (/storage/reports/xxx.jpg).
     */
    public function deleteAttachment(Request $request)
    {
        $request->validate([
            'path' => 'required|string',
        ]);

        $path = $request->input('path');

        // Jika path berupa URL seperti /storage/reports/xxx.jpg, ubah ke storage path 'reports/xxx.jpg'
        if (preg_match('#/storage/(.+)$#', $path, $m)) {
            $storagePath = $m[1];
        } else {
            // Jika user mengirim 'reports/xxx.jpg' gunakan langsung
            $storagePath = ltrim($path, '/');
        }

        try {
            if (Storage::disk('public')->exists($storagePath)) {
                Storage::disk('public')->delete($storagePath);
            }

            // Hapus juga dari session per-user
            $userId = auth()->check() ? auth()->id() : null;
            $sessionKey = $userId ? "uploaded_files_user_{$userId}" : "uploaded_files";

            $uploaded = session($sessionKey, []);
            $publicUrl = Storage::url($storagePath);
            if (($key = array_search($publicUrl, $uploaded, true)) !== false) {
                unset($uploaded[$key]);
                session([$sessionKey => array_values($uploaded)]);
            }

            // Jika ada Report yang memakai image ini, opsi: hapus reference dari DB (non-destruktif)
            // Kita tidak otomatis mengubah database agar tidak merusak data — 
            // Opsional: uncomment jika Anda ingin reference di DB juga dihilangkan
            /*
            Report::where('image', $storagePath)->update(['image' => null]);
            */

            return back()->with('success', 'Lampiran berhasil dihapus.');
        } catch (\Throwable $e) {
            \Log::error('Failed to delete attachment: '.$e->getMessage());
            return back()->withErrors(['error' => 'Gagal menghapus lampiran.']);
        }
    }

    /**
     * Semua Laporan Publik - untuk user biasa melihat laporan dari pengguna lain
     * dengan pagination
     */
    public function publicIndex(Request $request)
    {
        $query = Report::with(['category', 'statuses', 'assignedTo', 'resident.user'])
            ->orderBy('created_at', 'desc');

        // FILTER: Hanya tampilkan laporan yang sudah disetujui (status terakhir BUKAN pending)
        $query->whereHas('statuses', function($q) {
            $q->where('status', '!=', 'pending')
              ->whereRaw('id = (SELECT MAX(id) FROM report_statuses WHERE report_id = reports.id)');
        });

        // Filter berdasarkan kategori jika ada
        if ($request->filled('category')) {
            $query->where('report_category_id', $request->category);
        }

        // Search berdasarkan judul atau kode
        if ($request->filled('q')) {
            $search = $request->q;
            $query->where(function($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                  ->orWhere('code', 'like', "%{$search}%");
            });
        }

        // Filter berdasarkan status pengaduan
        if ($request->filled('status')) {
            $statusFilter = $request->status;
            $query->whereHas('statuses', function($q) use ($statusFilter) {
                $q->whereRaw('id = (SELECT MAX(id) FROM report_statuses WHERE report_id = reports.id)')
                  ->where('status', $statusFilter);
            });
        }

        // Filter berdasarkan tanggal
        if ($request->filled('date_from') && $request->filled('date_to')) {
            // Pastikan date_from tidak lebih besar dari date_to
            $dateFrom = $request->date_from;
            $dateTo = $request->date_to;
            
            if ($dateFrom > $dateTo) {
                // Swap jika salah urutan
                [$dateFrom, $dateTo] = [$dateTo, $dateFrom];
            }
            
            $query->whereDate('created_at', '>=', $dateFrom)
                  ->whereDate('created_at', '<=', $dateTo);
        } elseif ($request->filled('date_from')) {
            $query->whereDate('created_at', '>=', $request->date_from);
        } elseif ($request->filled('date_to')) {
            $query->whereDate('created_at', '<=', $request->date_to);
        }

        // Pagination - Default 9, dengan opsi 15, 25, 35, 45
        $perPage = $request->input('per_page', 9);
        $allowedPerPage = [9, 15, 25, 35, 45];
        
        // Validasi per_page harus dalam daftar yang diizinkan
        if (!in_array($perPage, $allowedPerPage)) {
            $perPage = 9;
        }
        
        $reports = $query->paginate($perPage)->appends($request->except('page'));

        // Ambil semua kategori untuk filter
        $categories = ReportCategory::orderBy('name')->get();

        // Ambil list status yang unik (tanpa pending karena tidak ditampilkan di public)
        $statuses = [
            'delivered' => 'Terkirim',
            'in_progres' => 'Sedang Diproses',
            'completed' => 'Selesai',
            'rejected' => 'Ditolak'
        ];

        return view('public_reports.index', compact('reports', 'categories', 'statuses', 'perPage'));
    }

    /**
     * Detail satu laporan publik - user bisa melihat detail laporan orang lain
     */
    public function publicShow(Report $report)
    {
        // Cek apakah laporan sudah disetujui (status terakhir bukan pending)
        $latestStatus = $report->statuses()->latest()->first();
        if (!$latestStatus || $latestStatus->status === 'pending') {
            abort(404, 'Laporan belum disetujui atau tidak tersedia.');
        }

        $report->load(['category', 'statuses', 'assignedTo', 'resident.user']);
        
        return view('public_reports.show', compact('report'));
    }
}
