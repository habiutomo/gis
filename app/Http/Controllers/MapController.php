<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use App\Models\MapLayer;
use App\Models\Wilayah;
use Illuminate\Database\QueryException;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class MapController extends Controller
{
    public function index(): View
    {
        return view('dashboard', [
            'wilayah' => Wilayah::orderBy('nama')->get(),
            'layers' => MapLayer::where('aktif', true)->orderBy('nama')->get(),
            'activities' => ActivityLog::latest()->take(4)->get(),
            'settings' => DB::table('app_settings')->pluck('nilai', 'kunci'),
        ]);
    }

    public function data(Request $request): JsonResponse
    {
        $query = Wilayah::query();
        if ($request->filled('q')) {
            $term = $request->string('q')->toString();
            $query->where(fn ($builder) => $builder->where('nama', 'like', "%{$term}%")
                ->orWhere('provinsi', 'like', "%{$term}%"));
        }
        if ($request->filled('provinsi')) $query->where('provinsi', $request->string('provinsi')->toString());
        if ($request->filled('kategori')) $query->where('kategori', $request->string('kategori')->toString());
        return response()->json($query->orderBy('nama')->get());
    }

    public function page(string $page = 'analysis'): View
    {
        abort_unless(in_array($page, ['analysis', 'map', 'data', 'layers', 'import', 'history', 'settings'], true), 404);
        $data = ['page' => $page, 'layers' => MapLayer::orderBy('nama')->get()];
        if (in_array($page, ['data', 'map', 'analysis', 'layers'], true)) $data['wilayah'] = Wilayah::orderBy('nama')->get();
        if ($page === 'data') {
            $data['items'] = Wilayah::when(request('q'), fn($q, $term) => $q->where(fn($q) => $q->where('nama','like',"%{$term}%")->orWhere('provinsi','like',"%{$term}%")))
                ->when(request('kategori'), fn($q, $term) => $q->where('kategori', $term))->orderBy('provinsi')->orderBy('nama')->paginate(15)->withQueryString();
            $data['editItem'] = request('edit') ? Wilayah::findOrFail(request('edit')) : null;
        }
        if ($page === 'history') $data['activities'] = ActivityLog::latest()->paginate(25);
        $data['settings'] = DB::table('app_settings')->pluck('nilai', 'kunci');
        if ($page === 'analysis') {
            $data['byCategory'] = Wilayah::select('kategori', DB::raw('COUNT(*) as jumlah'), DB::raw('SUM(nilai) as total'))->groupBy('kategori')->orderByDesc('jumlah')->get();
            $data['byProvince'] = Wilayah::select('provinsi', DB::raw('COUNT(*) as jumlah'))->groupBy('provinsi')->orderByDesc('jumlah')->take(10)->get();
        }
        return view('management', $data);
    }

    private function log(string $aksi, ?string $objek, string $keterangan): void
    {
        ActivityLog::create(['aksi' => $aksi, 'objek' => $objek, 'keterangan' => $keterangan, 'pengguna' => 'Administrator']);
    }

    public function store(Request $request)
    {
        $attributes = $request->validate([
            'nama' => 'required|string|max:180', 'provinsi' => 'required|string|max:100',
            'kategori' => 'required|string|max:120', 'nilai' => 'required|integer|min:0',
            'satuan' => 'required|string|max:40', 'status' => 'required|in:Aktif,Normal,Perlu perhatian',
            'latitude' => 'required|numeric|between:-11.5,6.5', 'longitude' => 'required|numeric|between:95,141',
            'deskripsi' => 'nullable|string|max:2000',
        ]);
        $item = Wilayah::create($attributes);
        MapLayer::firstOrCreate(['nama' => $item->kategori], ['warna' => '#167c5a', 'aktif' => true]);
        $this->log('Data ditambahkan', $item->nama, 'Data wilayah baru ditambahkan ke layer ' . $item->kategori . '.');
        return redirect('/data')->with('success', 'Data wilayah berhasil ditambahkan.');
    }

    public function update(Request $request, Wilayah $wilayah)
    {
        $attributes = $request->validate([
            'nama' => 'required|string|max:180', 'provinsi' => 'required|string|max:100',
            'kategori' => 'required|string|max:120', 'nilai' => 'required|integer|min:0',
            'satuan' => 'required|string|max:40', 'status' => 'required|in:Aktif,Normal,Perlu perhatian',
            'latitude' => 'required|numeric|between:-11.5,6.5', 'longitude' => 'required|numeric|between:95,141',
            'deskripsi' => 'nullable|string|max:2000',
        ]);
        $wilayah->update($attributes);
        MapLayer::firstOrCreate(['nama' => $wilayah->kategori], ['warna' => '#167c5a', 'aktif' => true]);
        $this->log('Data diperbarui', $wilayah->nama, 'Informasi dan koordinat wilayah diperbarui.');
        return redirect('/data')->with('success', 'Data wilayah berhasil diperbarui.');
    }

    public function destroy(Wilayah $wilayah)
    {
        $name = $wilayah->nama;
        $wilayah->delete();
        $this->log('Data dihapus', $name, 'Data wilayah dihapus dari basis data.');
        return redirect('/data')->with('success', 'Data wilayah berhasil dihapus.');
    }

    public function saveLayer(Request $request)
    {
        $values = $request->validate(['nama'=>'required|string|max:120|unique:map_layers,nama','warna'=>'required|regex:/^#[0-9A-Fa-f]{6}$/','deskripsi'=>'nullable|string|max:500']);
        $layer = MapLayer::create($values + ['aktif' => true]);
        $this->log('Layer dibuat', $layer->nama, 'Layer peta baru dibuat.');
        return back()->with('success', 'Layer berhasil ditambahkan.');
    }

    public function toggleLayer(MapLayer $layer)
    {
        $layer->update(['aktif' => !$layer->aktif]);
        $this->log($layer->aktif ? 'Layer diaktifkan' : 'Layer dinonaktifkan', $layer->nama, 'Visibilitas layer peta diubah.');
        return back()->with('success', 'Status layer diperbarui.');
    }

    public function deleteLayer(MapLayer $layer)
    {
        if (Wilayah::where('kategori', $layer->nama)->exists()) return back()->withErrors(['layer' => 'Layer masih digunakan data wilayah, sehingga tidak dapat dihapus.']);
        $name = $layer->nama;
        $layer->delete();
        $this->log('Layer dihapus', $name, 'Layer peta dihapus.');
        return back()->with('success', 'Layer berhasil dihapus.');
    }

    public function import(Request $request)
    {
        $request->validate(['file'=>'required|file|mimes:csv,txt|max:5120']);
        $handle = fopen($request->file('file')->getRealPath(), 'rb');
        $headers = fgetcsv($handle);
        if (!$headers || count($headers) < 8) { fclose($handle); return back()->withErrors(['file'=>'Header CSV tidak valid. Unduh contoh format di halaman ini.']); }
        $headers[0] = preg_replace('/^\xEF\xBB\xBF/', '', $headers[0]);
        $headers = array_map(fn($v) => strtolower(trim($v)), $headers);
        $required = ['nama','provinsi','kategori','nilai','satuan','status','latitude','longitude'];
        if (array_diff($required, $headers)) { fclose($handle); return back()->withErrors(['file'=>'Kolom wajib: '.implode(', ', $required).'.']); }
        $added = 0; $skipped = 0;
        DB::transaction(function () use ($handle, $headers, &$added, &$skipped) {
            while (($row = fgetcsv($handle)) !== false) {
                if (count($row) !== count($headers)) { $skipped++; continue; }
                $values = array_combine($headers, array_map('trim', $row));
                $validator = Validator::make($values, ['nama'=>'required|string|max:180','provinsi'=>'required|string|max:100','kategori'=>'required|string|max:120','nilai'=>'required|integer|min:0','satuan'=>'required|string|max:40','status'=>'required|in:Aktif,Normal,Perlu perhatian','latitude'=>'required|numeric|between:-11.5,6.5','longitude'=>'required|numeric|between:95,141','deskripsi'=>'nullable|string|max:2000']);
                if ($validator->fails()) { $skipped++; continue; }
                Wilayah::updateOrCreate(['nama'=>$values['nama'],'provinsi'=>$values['provinsi']], $validator->validated());
                MapLayer::firstOrCreate(['nama'=>$values['kategori']], ['warna'=>'#167c5a','aktif'=>true]);
                $added++;
            }
        });
        fclose($handle);
        $this->log('Impor CSV', null, "Impor selesai: {$added} baris disimpan/diperbarui, {$skipped} baris dilewati.");
        return back()->with('success', "Impor selesai: {$added} baris berhasil, {$skipped} baris dilewati.");
    }

    public function template(): StreamedResponse
    {
        return response()->streamDownload(function () {
            $out = fopen('php://output', 'w');
            fwrite($out, "\xEF\xBB\xBF");
            fputcsv($out, ['nama','provinsi','kategori','nilai','satuan','status','latitude','longitude','deskripsi']);
            fputcsv($out, ['Contoh Kota','Jawa Barat','Fasilitas Kesehatan','12','fasilitas','Aktif','-6.9','107.6','Contoh data']);
            fclose($out);
        }, 'template-import-nusagis.csv', ['Content-Type'=>'text/csv; charset=UTF-8']);
    }

    public function saveSettings(Request $request)
    {
        $values = $request->validate(['nama_instansi'=>'required|string|max:180','nama_portal'=>'required|string|max:100','pusat_latitude'=>'required|numeric|between:-11.5,6.5','pusat_longitude'=>'required|numeric|between:95,141','zoom'=>'required|integer|between:3,12']);
        foreach ($values as $key=>$value) DB::table('app_settings')->updateOrInsert(['kunci'=>$key], ['nilai'=>(string)$value,'updated_at'=>now(),'created_at'=>now()]);
        $this->log('Pengaturan disimpan', null, 'Pengaturan organisasi dan tampilan peta diperbarui.');
        return back()->with('success', 'Pengaturan berhasil disimpan.');
    }

    public function export(): StreamedResponse
    {
        $items = Wilayah::orderBy('provinsi')->orderBy('nama')->get();
        return response()->streamDownload(function () use ($items) {
            $out = fopen('php://output', 'w'); fwrite($out, "\xEF\xBB\xBF");
            fputcsv($out, ['nama','provinsi','kategori','nilai','satuan','status','latitude','longitude','deskripsi']);
            foreach ($items as $item) fputcsv($out, $item->only(['nama','provinsi','kategori','nilai','satuan','status','latitude','longitude','deskripsi']));
            fclose($out);
        }, 'data-wilayah-nusagis-' . now()->format('Ymd-His') . '.csv', ['Content-Type'=>'text/csv; charset=UTF-8']);
    }
}
