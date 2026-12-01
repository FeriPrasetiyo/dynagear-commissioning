<?php

namespace App\Http\Controllers;

use App\Models\Company;
use App\Models\Device;
use App\Models\CommissioningReport;
use App\Models\VisualReport;
use App\Models\ReportItem;
use App\Models\Electromotor;
use Illuminate\Http\Request;

class CommissioningReportController extends Controller
{
    public function index(Request $request)
    {
        $user = auth()->user();

        $query = CommissioningReport::with(['company', 'items', 'visualReports']);

        if (!$user->isAdmin()) {
            if ($user->company_id) {
                $query->where('company_id', $user->company_id);
            } else {
                $query->whereRaw('1 = 0');
            }
        }

        $search        = $request->input('search');
        $tanggalDari   = $request->input('tanggal_dari');
        $tanggalSampai = $request->input('tanggal_sampai');

        $reports = $query->when($search, function ($q, $search) {
                return $q->where('judul_laporan', 'like', "%{$search}%")
                        ->orWhereHas('company', function ($subq) use ($search) {
                            $subq->where('nama_perusahaan', 'like', "%{$search}%");
                        });
            })
            ->when($tanggalDari, function ($q, $tanggalDari) {
                return $q->whereDate('tanggal_mulai', '>=', $tanggalDari);
            })
            ->when($tanggalSampai, function ($q, $tanggalSampai) {
                return $q->whereDate('tanggal_selesai', '<=', $tanggalSampai);
            })
            ->latest()
            ->paginate(10);

        return view('reports.index', compact('reports'));
    }

    public function create()
    {
        $companies = Company::all();
        return view('reports.create', compact('companies'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'company_id'      => 'required|exists:companies,id',
            'judul_laporan'   => 'required|string|max:255',
            'tanggal_mulai'   => 'required|date',
            'tanggal_selesai' => 'required|date',
        ]);

        CommissioningReport::create($request->all());

        return redirect()->route('reports.index')->with('success', 'Laporan berhasil dibuat!');
    }

    public function show(CommissioningReport $report)
    {
        $report->load('items', 'company');
        return view('reports.show', compact('report'));
    }

    public function destroy(CommissioningReport $report)
    {
        $report->delete();
        return redirect()->route('reports.index')->with('success', 'Laporan berhasil dihapus!');
    }

    // Form Tambah Visual Report (DISESUAIKAN KE reports.create_visual)
    public function createVisual($reportId)
    {
        $report = CommissioningReport::with('company')->findOrFail($reportId);
        $devices = Device::all();
        $electromotors = Electromotor::all();

        return view('reports.create_visual', compact('report', 'devices', 'electromotors'));
    }

    // Simpan Data Visual Report & Upload Foto
    public function storeVisual(Request $request, $report_id)
    {
        $data = $request->all();
        $data['commissioning_report_id'] = $report_id;

        // Nilai default tanda tangan agar tidak error NOT NULL constraint
        $data['dikerjakan_oleh_nama']    = $request->input('dikerjakan_oleh_nama') ?? '-';
        $data['dikerjakan_oleh_jabatan'] = $request->input('dikerjakan_oleh_jabatan') ?? 'Field Service';
        $data['disetujui_oleh_nama']     = $request->input('disetujui_oleh_nama') ?? '-';
        $data['disetujui_oleh_jabatan']  = $request->input('disetujui_oleh_jabatan') ?? 'Client Representative';

        // 1. Upload Foto Unit
        if ($request->hasFile('unit_image')) {
            $data['unit_image'] = $request->file('unit_image')->store('visual_reports', 'public');
        }

        // 2. Upload Foto Temuan 1
        if ($request->hasFile('finding_image_1')) {
            $data['finding_image_1'] = $request->file('finding_image_1')->store('visual_reports', 'public');
        }

        // 3. Upload Foto Temuan 2
        if ($request->hasFile('finding_image_2')) {
            $data['finding_image_2'] = $request->file('finding_image_2')->store('visual_reports', 'public');
        }

        // 4. Temuan Tambahan (> 2)
        $extraFindings = [];
        if ($request->has('extra_findings') && is_array($request->input('extra_findings'))) {
            foreach ($request->input('extra_findings') as $index => $finding) {
                $imagePath = null;
                if ($request->hasFile("extra_findings.{$index}.image")) {
                    $imagePath = $request->file("extra_findings.{$index}.image")->store('visual_reports', 'public');
                }

                $title = $finding['title'] ?? null;
                $recommendation = $finding['recommendation'] ?? null;

                if ($title || $recommendation || $imagePath) {
                    $extraFindings[] = [
                        'title'          => $title,
                        'recommendation' => $recommendation,
                        'image'          => $imagePath,
                    ];
                }
            }
        }
        $data['extra_findings'] = !empty($extraFindings) ? $extraFindings : null;

        VisualReport::create($data);

        return redirect()->route('reports.visual.index', $report_id)->with('success', 'Visual Report berhasil ditambahkan!');
    }

    public function showVisual($id)
    {
        $visual = VisualReport::with('commissioningReport.company')->findOrFail($id);
        return view('reports.visual', compact('visual'));
    }

    public function createItem($report_id)
    {
        $report = CommissioningReport::findOrFail($report_id);
        $devices = Device::all();
        return view('reports.create_item', compact('report', 'devices'));
    }

    public function storeItem(Request $request, $report_id)
    {
        $request->validate([
            'deskripsi'     => 'required|string',
            'type_gearbox'  => 'required|string',
            'station'       => 'required|string',
            'serial_number' => 'required|string',
        ]);

        $data = $request->all();
        $data['commissioning_report_id'] = $report_id;
        $data['station_description'] = $request->deskripsi . ' - ' . $request->station;

        ReportItem::create($data);

        return redirect()->route('reports.item.index', $report_id)->with('success', 'Baris inspeksi berhasil ditambahkan!');
    }

    public function printByFilter(Request $request)
    {
        $search        = $request->input('search');
        $tanggalDari   = $request->input('tanggal_dari');
        $tanggalSampai = $request->input('tanggal_sampai');

        $reports = CommissioningReport::with(['company', 'items'])
            ->when($search, function ($query, $search) {
                return $query->where('judul_laporan', 'like', "%{$search}%")
                            ->orWhereHas('company', function ($q) use ($search) {
                                $q->where('nama_perusahaan', 'like', "%{$search}%");
                            });
            })
            ->when($tanggalDari, function ($query, $tanggalDari) {
                return $query->whereDate('tanggal_mulai', '>=', $tanggalDari);
            })
            ->when($tanggalSampai, function ($query, $tanggalSampai) {
                return $query->whereDate('tanggal_selesai', '<=', $tanggalSampai);
            })
            ->latest()
            ->get();

        return view('reports.print_filter', compact('reports', 'tanggalDari', 'tanggalSampai', 'search'));
    }

    public function indexItem($report_id)
    {
        $report = CommissioningReport::with('items', 'company')->findOrFail($report_id);
        return view('reports.items.index', compact('report'));
    }

    public function editItem($report_id, $item_id)
    {
        $report = CommissioningReport::findOrFail($report_id);
        $item = ReportItem::where('commissioning_report_id', $report_id)->findOrFail($item_id);
        $devices = Device::all();

        return view('reports.items.edit', compact('report', 'item', 'devices'));
    }

    public function updateItem(Request $request, $report_id, $item_id)
    {
        $request->validate([
            'deskripsi'     => 'required|string',
            'type_gearbox'  => 'required|string',
            'station'       => 'required|string',
            'serial_number' => 'required|string',
        ]);

        $item = ReportItem::where('commissioning_report_id', $report_id)->findOrFail($item_id);

        $data = $request->all();
        $data['station_description'] = $request->deskripsi . ' - ' . $request->station;

        $item->update($data);

        return redirect()->route('reports.item.index', $report_id)->with('success', 'Baris inspeksi berhasil diperbarui!');
    }

    public function destroyItem($report_id, $item_id)
    {
        $item = ReportItem::where('commissioning_report_id', $report_id)->findOrFail($item_id);
        $item->delete();

        return redirect()->route('reports.item.index', $report_id)->with('success', 'Baris inspeksi berhasil dihapus!');
    }

    public function indexVisual(Request $request, $report_id)
    {
        $report = CommissioningReport::with('company')->findOrFail($report_id);

        $search = $request->input('search');

        $visualReports = VisualReport::where('commissioning_report_id', $report_id)
            ->when($search, function ($query, $search) {
                return $query->where('application', 'like', "%{$search}%")
                             ->orWhere('merk_gearbox', 'like', "%{$search}%")
                             ->orWhere('serial_gearbox', 'like', "%{$search}%")
                             ->orWhere('merk_motor', 'like', "%{$search}%");
            })
            ->get();

        return view('reports.visuals.index', compact('report', 'visualReports', 'search'));
    }

    public function editVisual($report_id, $visual_id)
    {
        $report = CommissioningReport::findOrFail($report_id);
        $visual = VisualReport::where('commissioning_report_id', $report_id)->findOrFail($visual_id);
        $devices = Device::all();

        return view('reports.visuals.edit', compact('report', 'visual', 'devices'));
    }

    public function updateVisual(Request $request, $report_id, $visual_id)
    {
        $visual = VisualReport::where('commissioning_report_id', $report_id)->findOrFail($visual_id);
        $data = $request->all();

        if ($request->hasFile('unit_image')) {
            $data['unit_image'] = $request->file('unit_image')->store('visual_reports', 'public');
        }
        if ($request->hasFile('finding_image_1')) {
            $data['finding_image_1'] = $request->file('finding_image_1')->store('visual_reports', 'public');
        }
        if ($request->hasFile('finding_image_2')) {
            $data['finding_image_2'] = $request->file('finding_image_2')->store('visual_reports', 'public');
        }

        if ($request->has('extra_findings') && is_array($request->input('extra_findings'))) {
            $existingExtra = is_array($visual->extra_findings) ? $visual->extra_findings : [];
            $extraFindings = [];

            foreach ($request->input('extra_findings') as $index => $finding) {
                $imagePath = $existingExtra[$index]['image'] ?? null;
                if ($request->hasFile("extra_findings.{$index}.image")) {
                    $imagePath = $request->file("extra_findings.{$index}.image")->store('visual_reports', 'public');
                }

                $title = $finding['title'] ?? null;
                $recommendation = $finding['recommendation'] ?? null;

                if ($title || $recommendation || $imagePath) {
                    $extraFindings[] = [
                        'title'          => $title,
                        'recommendation' => $recommendation,
                        'image'          => $imagePath,
                    ];
                }
            }
            $data['extra_findings'] = !empty($extraFindings) ? $extraFindings : null;
        }

        $visual->update($data);

        return redirect()->route('reports.visual.index', $report_id)->with('success', 'Visual Report berhasil diperbarui!');
    }

    public function destroyVisual($report_id, $visual_id)
    {
        $visual = VisualReport::where('commissioning_report_id', $report_id)->findOrFail($visual_id);
        $visual->delete();

        return redirect()->route('reports.visual.index', $report_id)->with('success', 'Visual Report berhasil dihapus!');
    }

    public function printItems($report_id)
    {
        $report = CommissioningReport::with('company', 'items')->findOrFail($report_id);
        return view('reports.items.print', compact('report'));
    }

    public function printVisualByFilter(Request $request)
    {
        $search        = $request->input('search');
        $tanggalDari   = $request->input('tanggal_dari');
        $tanggalSampai = $request->input('tanggal_sampai');

        $reports = CommissioningReport::with(['company', 'visualReports'])
            ->whereHas('visualReports')
            ->when($search, function ($query, $search) {
                return $query->where('judul_laporan', 'like', "%{$search}%")
                           ->orWhereHas('company', function ($q) use ($search) {
                               $q->where('nama_perusahaan', 'like', "%{$search}%");
                           });
            })
            ->when($tanggalDari, function ($query, $tanggalDari) {
                return $query->whereDate('tanggal_mulai', '>=', $tanggalDari);
            })
            ->when($tanggalSampai, function ($query, $tanggalSampai) {
                return $query->whereDate('tanggal_selesai', '<=', $tanggalSampai);
            })
            ->latest()
            ->get();

        return view('reports.print_visual_filter', compact('reports', 'tanggalDari', 'tanggalSampai', 'search'));
    }

    public function printVisualReport($report_id)
    {
        $report = CommissioningReport::with('company', 'visualReports')->findOrFail($report_id);
        return view('reports.visuals.print', compact('report'));
    }
}