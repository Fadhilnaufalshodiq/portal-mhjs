<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\PhoneExtension;
use Illuminate\Http\Request;

class PhoneExtensionController extends Controller
{
    public function index(Request $request)
    {
        $extensions = PhoneExtension::when($request->filled('search'), function ($q) use ($request) {
                $search = $request->search;
                $q->where('department', 'like', "%{$search}%")
                  ->orWhere('area_name', 'like', "%{$search}%")
                  ->orWhere('extension_number', 'like', "%{$search}%");
            })
            ->orderBy('department', 'asc')
            ->orderBy('extension_number', 'asc')
            ->paginate(15)
            ->withQueryString();

        return view('admin.phone-extensions.index', compact('extensions'));
    }

    public function create()
    {
        return view('admin.phone-extensions.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'department'       => 'required|string|max:255',
            'area_name'        => 'required|string|max:255',
            'floor'            => 'nullable|string|max:50',
            'tower'            => 'nullable|string|max:100',
            'extension_number' => 'required|string|max:20',
        ], [
            'department.required'       => 'Departemen wajib diisi.',
            'area_name.required'        => 'Nama area wajib diisi.',
            'extension_number.required' => 'Nomor extension wajib diisi.',
        ]);

        PhoneExtension::create($validated);

        return redirect()
            ->route('admin.phone-extensions.index')
            ->with('success', 'Extension telepon berhasil ditambahkan.');
    }

    public function edit(PhoneExtension $phoneExtension)
    {
        return view('admin.phone-extensions.edit', compact('phoneExtension'));
    }

    public function update(Request $request, PhoneExtension $phoneExtension)
    {
        $validated = $request->validate([
            'department'       => 'required|string|max:255',
            'area_name'        => 'required|string|max:255',
            'floor'            => 'nullable|string|max:50',
            'tower'            => 'nullable|string|max:100',
            'extension_number' => 'required|string|max:20',
        ], [
            'department.required'       => 'Departemen wajib diisi.',
            'area_name.required'        => 'Nama area wajib diisi.',
            'extension_number.required' => 'Nomor extension wajib diisi.',
        ]);

        $phoneExtension->update($validated);

        return redirect()
            ->route('admin.phone-extensions.index')
            ->with('success', 'Data extension telepon berhasil diperbarui.');
    }

    public function destroy(PhoneExtension $phoneExtension)
    {
        $phoneExtension->delete();

        return redirect()
            ->route('admin.phone-extensions.index')
            ->with('success', 'Extension telepon berhasil dihapus.');
    }

    /**
     * Export semua data phone extensions ke CSV (bisa langsung dibuka di Excel).
     */
    public function export()
    {
        $fileName = 'phone-extensions-' . date('Y-m-d_H-i') . '.csv';
        $extensions = PhoneExtension::orderBy('department', 'asc')
            ->orderBy('extension_number', 'asc')
            ->get();

        $headers = [
            'Content-Type'        => 'text/csv; charset=UTF-8',
            'Content-Disposition' => "attachment; filename=\"$fileName\"",
            'Pragma'              => 'no-cache',
            'Cache-Control'       => 'must-revalidate, post-check=0, pre-check=0',
            'Expires'             => '0',
        ];

        $callback = function () use ($extensions) {
            $file = fopen('php://output', 'w');
            fprintf($file, chr(0xEF) . chr(0xBB) . chr(0xBF));

            fputcsv($file, ['department', 'area_name', 'floor', 'tower', 'extension_number']);

            foreach ($extensions as $ext) {
                fputcsv($file, [
                    $ext->department,
                    $ext->area_name,
                    $ext->floor,
                    $ext->tower,
                    $ext->extension_number,
                ]);
            }

            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }

    /**
     * Download template CSV contoh untuk diisi sebelum Import.
     */
    public function downloadTemplate()
    {
        $headers = [
            'Content-Type'        => 'text/csv; charset=UTF-8',
            'Content-Disposition' => 'attachment; filename="template-phone-extensions.csv"',
        ];

        $callback = function () {
            $file = fopen('php://output', 'w');
            fprintf($file, chr(0xEF) . chr(0xBB) . chr(0xBF));

            fputcsv($file, ['department', 'area_name', 'floor', 'tower', 'extension_number']);
            fputcsv($file, ['IT', 'IT STAFF 1', 'B1', 'Tower 1', '6200']);
            fputcsv($file, ['HRD', 'RECRUITMENT', '16', 'Tower 2', '6201']);

            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }

    /**
     * Import data massal dari file Excel (.xlsx) atau CSV (.csv).
     * Data yang sama (extension_number + area_name) akan otomatis di-replace.
     */
    public function import(Request $request)
    {
        $request->validate([
            'file' => 'required|file|mimes:xlsx,csv,txt|max:5120',
        ], [
            'file.required' => 'Pilih file Excel atau CSV terlebih dahulu.',
            'file.mimes'    => 'Format file harus berupa .xlsx (Excel) atau .csv.',
            'file.max'      => 'Ukuran file maksimal 5MB.',
        ]);

        $file = $request->file('file');
        $extension = strtolower($file->getClientOriginalExtension());
        $path = $file->getRealPath();

        $rows = ($extension === 'xlsx')
            ? $this->parseXlsx($path)
            : $this->parseCsv($path);

        $createdCount = 0;
        $updatedCount = 0;

        foreach ($rows as $index => $row) {
            if ($index === 0 && isset($row[0]) && strtolower(trim($row[0])) === 'department') {
                continue;
            }

            if (empty(array_filter($row))) {
                continue;
            }

            $department      = trim((string) ($row[0] ?? ''));
            $areaName        = trim((string) ($row[1] ?? ''));
            $floor           = trim((string) ($row[2] ?? ''));
            $tower           = trim((string) ($row[3] ?? ''));
            $extensionNumber = trim((string) ($row[4] ?? ''));

            if ($department === '' || $areaName === '' || $extensionNumber === '') {
                continue;
            }

            $record = PhoneExtension::updateOrCreate(
                [
                    'extension_number' => $extensionNumber,
                    'area_name'        => $areaName,
                ],
                [
                    'department' => $department,
                    'floor'      => $floor !== '' ? $floor : null,
                    'tower'      => $tower !== '' ? $tower : null,
                ]
            );

            if ($record->wasRecentlyCreated) {
                $createdCount++;
            } else {
                $updatedCount++;
            }
        }

        return redirect()
            ->route('admin.phone-extensions.index')
            ->with('success', "Import selesai: {$createdCount} data baru ditambahkan, {$updatedCount} data lama diperbarui.");
    }

    private function parseCsv(string $path): array
    {
        $rows = [];
        $handle = fopen($path, 'r');

        $firstLine = fgets($handle);
        $delimiter = (substr_count($firstLine, ';') > substr_count($firstLine, ',')) ? ';' : ',';
        rewind($handle);

        $lineNum = 0;
        while (($row = fgetcsv($handle, 2000, $delimiter)) !== false) {
            $lineNum++;
            if ($lineNum === 1 && isset($row[0])) {
                $row[0] = preg_replace('/^\xEF\xBB\xBF/', '', $row[0]);
            }
            $rows[] = $row;
        }

        fclose($handle);
        return $rows;
    }

    private function parseXlsx(string $path): array
    {
        $zip = new \ZipArchive();
        if ($zip->open($path) !== true) {
            return [];
        }

        $sharedStrings = [];
        if (($xmlStrings = $zip->getFromName('xl/sharedStrings.xml')) !== false) {
            $sxe = simplexml_load_string($xmlStrings);
            foreach ($sxe->si as $si) {
                $text = '';
                if (isset($si->t)) {
                    $text = (string) $si->t;
                } elseif (isset($si->r)) {
                    foreach ($si->r as $r) {
                        $text .= (string) $r->t;
                    }
                }
                $sharedStrings[] = $text;
            }
        }

        $rows = [];
        if (($xmlSheet = $zip->getFromName('xl/worksheets/sheet1.xml')) !== false) {
            $sheet = simplexml_load_string($xmlSheet);
            foreach ($sheet->sheetData->row as $row) {
                $rowData = [];
                foreach ($row->c as $cell) {
                    $ref = (string) $cell['r'];
                    $colLetters = preg_replace('/[0-9]/', '', $ref);
                    $colIndex = $this->columnLettersToIndex($colLetters);

                    $type = (string) $cell['t'];
                    $value = isset($cell->v) ? (string) $cell->v : '';

                    if ($type === 's' && isset($sharedStrings[(int) $value])) {
                        $value = $sharedStrings[(int) $value];
                    } elseif ($type === 'inlineStr' && isset($cell->is->t)) {
                        $value = (string) $cell->is->t;
                    }

                    $rowData[$colIndex] = $value;
                }

                if (!empty($rowData)) {
                    $maxCol = max(array_keys($rowData));
                    $normalized = [];
                    for ($i = 0; $i <= $maxCol; $i++) {
                        $normalized[] = $rowData[$i] ?? '';
                    }
                    $rows[] = $normalized;
                }
            }
        }

        $zip->close();
        return $rows;
    }

    private function columnLettersToIndex(string $letters): int
    {
        $index = 0;
        $letters = strtoupper($letters);
        for ($i = 0; $i < strlen($letters); $i++) {
            $index = $index * 26 + (ord($letters[$i]) - 64);
        }
        return $index - 1;
    }
}
