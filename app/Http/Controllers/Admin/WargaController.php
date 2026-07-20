<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\KartuKeluarga;
use App\Models\User;
use App\Models\Warga;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class WargaController extends Controller
{
    public function index(Request $request)
    {
        $query = Warga::with('kartuKeluarga');

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('nik', 'like', "%{$search}%")
                  ->orWhere('nama_lengkap', 'like', "%{$search}%");
            });
        }

        if ($request->filled('jenis_kelamin')) {
            $query->where('jenis_kelamin', $request->jenis_kelamin);
        }

        if ($request->filled('dusun')) {
            $query->whereHas('kartuKeluarga', fn($q) => $q->where('dusun', $request->dusun));
        }

        $wargas = $query->latest()->paginate(15)->withQueryString();
        $dusuns = KartuKeluarga::distinct()->orderBy('dusun')->pluck('dusun');

        // Stats untuk header
        $totalLaki    = Warga::where('jenis_kelamin', 'Laki-laki')->count();
        $totalPerempuan = Warga::where('jenis_kelamin', 'Perempuan')->count();

        return view('admin.warga.index', compact('wargas', 'dusuns', 'totalLaki', 'totalPerempuan'));
    }

    public function create()
    {
        $kartuKeluargas = KartuKeluarga::orderBy('kepala_keluarga')->get();
        return view('admin.warga.create', compact('kartuKeluargas'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'kartu_keluarga_id' => 'required|exists:kartu_keluargas,id',
            'nik'               => 'required|digits:16|unique:wargas,nik',
            'nama_lengkap'      => 'required|string|max:255',
            'tempat_lahir'      => 'required|string|max:100',
            'tanggal_lahir'     => 'required|date|before:today',
            'jenis_kelamin'     => 'required|in:Laki-laki,Perempuan',
            'agama'             => 'required|in:Islam,Kristen,Katolik,Hindu,Buddha,Konghucu',
            'pendidikan'        => 'required|string',
            'pekerjaan'         => 'required|string|max:100',
            'status_perkawinan' => 'required|in:Belum Kawin,Kawin,Cerai Hidup,Cerai Mati',
        ], [
            'nik.digits'  => 'NIK harus tepat 16 digit angka.',
            'nik.unique'  => 'NIK sudah terdaftar di sistem.',
            'tanggal_lahir.before' => 'Tanggal lahir tidak valid.',
        ]);

        Warga::create($validated);

        return redirect()->route('admin.warga.index')
                         ->with('success', 'Data warga berhasil ditambahkan.');
    }

    public function show(Warga $warga)
    {
        $warga->load('kartuKeluarga', 'pengajuanSurats');
        return view('admin.warga.show', compact('warga'));
    }

    public function edit(Warga $warga)
    {
        $kartuKeluargas = KartuKeluarga::orderBy('kepala_keluarga')->get();
        return view('admin.warga.edit', compact('warga', 'kartuKeluargas'));
    }

    public function update(Request $request, Warga $warga)
    {
        $validated = $request->validate([
            'kartu_keluarga_id' => 'required|exists:kartu_keluargas,id',
            'nik'               => "required|digits:16|unique:wargas,nik,{$warga->id}",
            'nama_lengkap'      => 'required|string|max:255',
            'tempat_lahir'      => 'required|string|max:100',
            'tanggal_lahir'     => 'required|date|before:today',
            'jenis_kelamin'     => 'required|in:Laki-laki,Perempuan',
            'agama'             => 'required|in:Islam,Kristen,Katolik,Hindu,Buddha,Konghucu',
            'pendidikan'        => 'required|string',
            'pekerjaan'         => 'required|string|max:100',
            'status_perkawinan' => 'required|in:Belum Kawin,Kawin,Cerai Hidup,Cerai Mati',
        ], [
            'nik.digits' => 'NIK harus tepat 16 digit angka.',
            'nik.unique' => 'NIK sudah terdaftar di sistem.',
        ]);

        $warga->update($validated);

        return redirect()->route('admin.warga.index')
                         ->with('success', 'Data warga berhasil diperbarui.');
    }

    public function destroy(Warga $warga)
    {
        // Jika warga terhubung dengan akun User, hapus akunnya juga
        // agar tidak ada akun 'zombie' yang bisa login tanpa data warga
        if ($warga->user_id && $user = \App\Models\User::find($warga->user_id)) {
            $user->delete();
        }

        $warga->delete();

        return redirect()->route('admin.warga.index')
                         ->with('success', 'Data warga dan akun terkait berhasil dihapus.');
    }

    public function export()
    {
        $wargas = Warga::with('kartuKeluarga')->orderBy('nama_lengkap')->get();

        $headers = [
            'Content-Type'        => 'text/csv; charset=UTF-8',
            'Content-Disposition' => 'attachment; filename="data-warga-benayah-' . now()->format('Y-m-d') . '.csv"',
        ];

        $callback = function () use ($wargas) {
            $file = fopen('php://output', 'w');
            fputs($file, "\xEF\xBB\xBF");

            fputcsv($file, [
                'No', 'NIK', 'Nama Lengkap', 'Tempat Lahir', 'Tanggal Lahir',
                'Jenis Kelamin', 'Agama', 'Pendidikan', 'Pekerjaan',
                'Status Perkawinan', 'No. KK', 'Kepala Keluarga',
                'Alamat', 'RT', 'RW', 'Dusun',
            ]);

            foreach ($wargas as $i => $w) {
                fputcsv($file, [
                    $i + 1,
                    $w->nik,
                    $w->nama_lengkap,
                    $w->tempat_lahir,
                    $w->tanggal_lahir?->format('d-m-Y'),
                    $w->jenis_kelamin,
                    $w->agama,
                    $w->pendidikan,
                    $w->pekerjaan,
                    $w->status_perkawinan,
                    $w->kartuKeluarga?->no_kk,
                    $w->kartuKeluarga?->kepala_keluarga,
                    $w->kartuKeluarga?->alamat,
                    $w->kartuKeluarga?->rt,
                    $w->kartuKeluarga?->rw,
                    $w->kartuKeluarga?->dusun,
                ]);
            }
            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }

    // ── Import Form ──────────────────────────────────────────
    public function importForm()
    {
        return view('admin.warga.import');
    }

    // ── Download Template Excel (XLSX) with Data Validations ────────────────
    public function downloadTemplate()
    {
        $spreadsheet = new \PhpOffice\PhpSpreadsheet\Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();
        $sheet->setTitle('Template Import');

        // Header kolom
        $headers = [
            'no_kk', 'nik', 'nama_lengkap', 'tempat_lahir', 'tanggal_lahir',
            'jenis_kelamin', 'agama', 'pendidikan', 'pekerjaan', 'status_perkawinan',
            'kepala_keluarga', 'alamat', 'rt', 'rw', 'dusun'
        ];

        foreach ($headers as $colIdx => $header) {
            $colLetter = \PhpOffice\PhpSpreadsheet\Cell\Coordinate::stringFromColumnIndex($colIdx + 1);
            $sheet->setCellValue("{$colLetter}1", $header);
        }

        // Contoh baris
        $sample = [
            '1404060101234567',
            '1404060101900001',
            'Budi Santoso',
            'Siak',
            '1990-05-15',
            'Laki-laki',
            'Islam',
            'SMA/Sederajat',
            'Petani',
            'Kawin',
            'Budi Santoso',
            'Jl. Siak No. 12',
            '001',
            '001',
            'Dusun I Seberang'
        ];

        foreach ($sample as $colIdx => $val) {
            $colLetter = \PhpOffice\PhpSpreadsheet\Cell\Coordinate::stringFromColumnIndex($colIdx + 1);
            $sheet->setCellValue("{$colLetter}2", $val);
        }

        // Set Data Validation Dropdowns
        // 1. Jenis Kelamin (Column F - column 6)
        $validationJK = $sheet->getCell('F2')->getDataValidation();
        $validationJK->setType(\PhpOffice\PhpSpreadsheet\Cell\DataValidation::TYPE_LIST);
        $validationJK->setErrorStyle(\PhpOffice\PhpSpreadsheet\Cell\DataValidation::STYLE_INFORMATION);
        $validationJK->setAllowBlank(true);
        $validationJK->setShowInputMessage(true);
        $validationJK->setShowErrorMessage(true);
        $validationJK->setShowDropDown(true);
        $validationJK->setFormula1('"Laki-laki,Perempuan"');

        // Apply dropdowns to rows 2-100
        for ($row = 2; $row <= 100; $row++) {
            $sheet->getCell("F{$row}")->setDataValidation(clone $validationJK);
        }

        // 2. Agama (Column G - column 7)
        $validationAgama = $sheet->getCell('G2')->getDataValidation();
        $validationAgama->setType(\PhpOffice\PhpSpreadsheet\Cell\DataValidation::TYPE_LIST);
        $validationAgama->setErrorStyle(\PhpOffice\PhpSpreadsheet\Cell\DataValidation::STYLE_INFORMATION);
        $validationAgama->setAllowBlank(true);
        $validationAgama->setShowInputMessage(true);
        $validationAgama->setShowErrorMessage(true);
        $validationAgama->setShowDropDown(true);
        $validationAgama->setFormula1('"Islam,Kristen,Katolik,Hindu,Buddha,Konghucu"');
        for ($row = 2; $row <= 100; $row++) {
            $sheet->getCell("G{$row}")->setDataValidation(clone $validationAgama);
        }

        // 3. Pendidikan (Column H - column 8)
        $validationPendidikan = $sheet->getCell('H2')->getDataValidation();
        $validationPendidikan->setType(\PhpOffice\PhpSpreadsheet\Cell\DataValidation::TYPE_LIST);
        $validationPendidikan->setErrorStyle(\PhpOffice\PhpSpreadsheet\Cell\DataValidation::STYLE_INFORMATION);
        $validationPendidikan->setAllowBlank(true);
        $validationPendidikan->setShowInputMessage(true);
        $validationPendidikan->setShowErrorMessage(true);
        $validationPendidikan->setShowDropDown(true);
        $validationPendidikan->setFormula1('"Tidak/Belum Sekolah,SD/Sederajat,SMP/Sederajat,SMA/Sederajat,Diploma,Sarjana,Pascasarjana"');
        for ($row = 2; $row <= 100; $row++) {
            $sheet->getCell("H{$row}")->setDataValidation(clone $validationPendidikan);
        }

        // 4. Status Perkawinan (Column J - column 10)
        $validationStatus = $sheet->getCell('J2')->getDataValidation();
        $validationStatus->setType(\PhpOffice\PhpSpreadsheet\Cell\DataValidation::TYPE_LIST);
        $validationStatus->setErrorStyle(\PhpOffice\PhpSpreadsheet\Cell\DataValidation::STYLE_INFORMATION);
        $validationStatus->setAllowBlank(true);
        $validationStatus->setShowInputMessage(true);
        $validationStatus->setShowErrorMessage(true);
        $validationStatus->setShowDropDown(true);
        $validationStatus->setFormula1('"Belum Kawin,Kawin,Cerai Hidup,Cerai Mati"');
        for ($row = 2; $row <= 100; $row++) {
            $sheet->getCell("J{$row}")->setDataValidation(clone $validationStatus);
        }

        // Auto-fit column widths
        foreach (range('A', 'O') as $col) {
            $sheet->getColumnDimension($col)->setAutoSize(true);
        }

        $writer = new \PhpOffice\PhpSpreadsheet\Writer\Xlsx($spreadsheet);

        return response()->streamDownload(function () use ($writer) {
            $writer->save('php://output');
        }, 'template-import-warga.xlsx', [
            'Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
            'Cache-Control' => 'max-age=0',
        ]);
    }

    // ── Process Import ───────────────────────────────────────
    public function import(Request $request)
    {
        $request->validate([
            'file' => 'required|file|mimes:csv,txt,xlsx,xls|max:5120',
        ], [
            'file.required' => 'File harus diunggah.',
            'file.mimes'    => 'Format file harus CSV atau Excel (.xlsx/.xls).',
            'file.max'      => 'Ukuran file maksimal 5MB.',
        ]);

        $file     = $request->file('file');
        $ext      = strtolower($file->getClientOriginalExtension());
        $rows     = [];

        if ($ext === 'csv' || $ext === 'txt') {
            $rows = $this->parseCsv($file->getRealPath());
        } elseif ($ext === 'xlsx' || $ext === 'xls') {
            $rows = $this->parseXlsx($file->getRealPath());
        }

        if (empty($rows)) {
            return back()->with('error', 'File kosong atau format tidak dikenali.');
        }

        // Tentukan header
        $header = array_map('strtolower', array_map('trim', $rows[0]));
        $header = array_map(fn($h) => str_replace(' ', '_', $h), $header);

        $berhasil  = 0;
        $gagal     = 0;
        $duplikat  = 0;
        $errors    = [];

        DB::beginTransaction();
        try {
            foreach (array_slice($rows, 1) as $rowIndex => $row) {
                $lineNum = $rowIndex + 2;

                if (count($row) < 2) continue;

                $data = [];
                foreach ($header as $idx => $colName) {
                    $data[$colName] = isset($row[$idx]) ? trim($row[$idx]) : '';
                }

                // Ambil field
                $noKk             = trim($data['no_kk'] ?? '');
                $nik              = trim($data['nik'] ?? '');
                $namaLengkap      = trim($data['nama_lengkap'] ?? '');
                $tempatLahir      = trim($data['tempat_lahir'] ?? '');
                $tanggalLahir     = trim($data['tanggal_lahir'] ?? '');
                $jenisKelamin     = trim($data['jenis_kelamin'] ?? '');
                $agama            = trim($data['agama'] ?? 'Islam');
                $pendidikan       = trim($data['pendidikan'] ?? 'Tidak/Belum Sekolah');
                $pekerjaan        = trim($data['pekerjaan'] ?? '-');
                $statusPerkawinan = trim($data['status_perkawinan'] ?? 'Belum Kawin');
                $kepalaKeluarga   = trim($data['kepala_keluarga'] ?? '');
                $alamat           = trim($data['alamat'] ?? '');
                $rt               = trim($data['rt'] ?? '001');
                $rw               = trim($data['rw'] ?? '001');
                $dusun            = trim($data['dusun'] ?? '');

                // Skip baris panduan/contoh bantuan pilihan
                if (str_contains(strtolower($noKk), 'contoh') || str_contains(strtolower($nik), 'contoh') || str_contains(strtolower($jenisKelamin), 'pilihan')) {
                    continue;
                }

                // Validasi wajib
                if (empty($nik) || empty($namaLengkap) || empty($noKk)) {
                    $errors[] = "Baris {$lineNum}: NIK, Nama, atau No. KK kosong.";
                    $gagal++;
                    continue;
                }

                if (strlen($nik) !== 16 || !ctype_digit($nik)) {
                    $errors[] = "Baris {$lineNum}: NIK '{$nik}' harus 16 digit angka.";
                    $gagal++;
                    continue;
                }

                // Cek duplikat NIK
                if (Warga::where('nik', $nik)->exists()) {
                    $errors[] = "Baris {$lineNum}: NIK {$nik} ({$namaLengkap}) sudah terdaftar.";
                    $duplikat++;
                    continue;
                }

                // Cari/buat KK
                $kk = KartuKeluarga::firstOrCreate(
                    ['no_kk' => $noKk],
                    [
                        'kepala_keluarga' => $kepalaKeluarga ?: $namaLengkap,
                        'alamat'          => $alamat ?: '-',
                        'rt'              => $rt,
                        'rw'              => $rw,
                        'dusun'           => $dusun ?: '-',
                    ]
                );

                // Normalize jenis kelamin
                $jenisKelaminNorm = str_contains(strtolower($jenisKelamin), 'laki') ? 'Laki-laki' : 'Perempuan';

                // Normalize pendidikan
                $pendidikanOpts   = ['Tidak/Belum Sekolah', 'SD/Sederajat', 'SMP/Sederajat', 'SMA/Sederajat', 'Diploma', 'Sarjana', 'Pascasarjana'];
                if (!in_array($pendidikan, $pendidikanOpts)) $pendidikan = 'Tidak/Belum Sekolah';

                // Normalize status perkawinan
                $statusOpts = ['Belum Kawin', 'Kawin', 'Cerai Hidup', 'Cerai Mati'];
                if (!in_array($statusPerkawinan, $statusOpts)) $statusPerkawinan = 'Belum Kawin';

                // Normalize agama
                $agamaOpts = ['Islam', 'Kristen', 'Katolik', 'Hindu', 'Buddha', 'Konghucu'];
                if (!in_array($agama, $agamaOpts)) $agama = 'Islam';

                // Parse tanggal lahir
                $parsedTgl = null;
                foreach (['Y-m-d', 'd-m-Y', 'd/m/Y', 'm/d/Y', 'Y/m/d'] as $fmt) {
                    $dt = \DateTime::createFromFormat($fmt, $tanggalLahir);
                    if ($dt && $dt->format($fmt) === $tanggalLahir) {
                        $parsedTgl = $dt->format('Y-m-d');
                        break;
                    }
                }

                if (!$parsedTgl) {
                    $errors[] = "Baris {$lineNum}: Format tanggal lahir '{$tanggalLahir}' tidak valid.";
                    $gagal++;
                    continue;
                }

                Warga::create([
                    'kartu_keluarga_id' => $kk->id,
                    'nik'               => $nik,
                    'nama_lengkap'      => $namaLengkap,
                    'tempat_lahir'      => $tempatLahir ?: '-',
                    'tanggal_lahir'     => $parsedTgl,
                    'jenis_kelamin'     => $jenisKelaminNorm,
                    'agama'             => $agama,
                    'pendidikan'        => $pendidikan,
                    'pekerjaan'         => $pekerjaan,
                    'status_perkawinan' => $statusPerkawinan,
                ]);

                $berhasil++;
            }

            DB::commit();
        } catch (\Throwable $e) {
            DB::rollBack();
            return back()->with('error', 'Terjadi kesalahan sistem: ' . $e->getMessage());
        }

        $msg = "{$berhasil} warga berhasil diimpor.";
        if ($duplikat > 0) $msg .= " {$duplikat} duplikat dilewati.";
        if ($gagal > 0)    $msg .= " {$gagal} baris gagal.";

        $sessionKey = $gagal > 0 || $duplikat > 0 ? 'warning' : 'success';

        return redirect()->route('admin.warga.index')
                         ->with($sessionKey, $msg)
                         ->with('import_errors', $errors);
    }

    // ── CSV Parser ───────────────────────────────────────────
    private function parseCsv(string $path): array
    {
        $rows = [];
        if (($handle = fopen($path, 'r')) !== false) {
            // Detect and remove BOM
            $bom = fread($handle, 3);
            if ($bom !== "\xEF\xBB\xBF") {
                fseek($handle, 0);
            }
            while (($row = fgetcsv($handle, 0, ',')) !== false) {
                if (!empty(array_filter($row))) {
                    $rows[] = $row;
                }
            }
            fclose($handle);
        }
        return $rows;
    }

    // ── XLSX Parser (native PHP ZipArchive + SimpleXML) ──────
    private function parseXlsx(string $path): array
    {
        if (!class_exists('ZipArchive')) {
            return [];
        }

        $zip = new \ZipArchive();
        if ($zip->open($path) !== true) return [];

        // Read shared strings
        $sharedStrings = [];
        $ssXml = $zip->getFromName('xl/sharedStrings.xml');
        if ($ssXml) {
            $ss = simplexml_load_string($ssXml);
            foreach ($ss->si as $si) {
                $text = '';
                if (isset($si->t)) {
                    $text = (string)$si->t;
                } elseif (isset($si->r)) {
                    foreach ($si->r as $r) {
                        $text .= (string)$r->t;
                    }
                }
                $sharedStrings[] = $text;
            }
        }

        // Read first sheet
        $sheetXml = $zip->getFromName('xl/worksheets/sheet1.xml');
        $zip->close();

        if (!$sheetXml) return [];

        $sheet = simplexml_load_string($sheetXml);
        $rows  = [];

        foreach ($sheet->sheetData->row as $row) {
            $rowData = [];
            $maxCol  = 0;

            foreach ($row->c as $cell) {
                // Parse col index from cell reference (e.g. A1, B2, AA3)
                preg_match('/([A-Z]+)(\d+)/', (string)$cell['r'], $m);
                $col = 0;
                foreach (str_split($m[1]) as $char) {
                    $col = $col * 26 + (ord($char) - 64);
                }
                $col--; // 0-indexed

                $type  = (string)($cell['t'] ?? '');
                $value = (string)($cell->v ?? '');

                if ($type === 's' && isset($sharedStrings[(int)$value])) {
                    $value = $sharedStrings[(int)$value];
                } elseif ($type === 'b') {
                    $value = $value ? 'TRUE' : 'FALSE';
                }

                // Fill gaps with empty strings
                while (count($rowData) < $col) $rowData[] = '';
                $rowData[$col] = $value;
                $maxCol = max($maxCol, $col);
            }

            if (!empty(array_filter($rowData))) {
                $rows[] = $rowData;
            }
        }

        return $rows;
    }
}
