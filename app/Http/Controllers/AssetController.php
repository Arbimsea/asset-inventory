<?php
namespace App\Http\Controllers;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class AssetController extends Controller
{
    public function index(Request $r)
    {
        $like = '%' . $r->query('cari') . '%';
        $assets = DB::table('assets')->where(fn ($q) => $q->where('asset_number', 'like', $like)->orWhere('serial_number', 'like', $like)
            ->orWhere('brand', 'like', $like)->orWhere('model', 'like', $like))->orderByDesc('id')->paginate(20)->withQueryString();
        $edit = $r->has('edit') && $r->user()->role !== 'Auditor' ? (DB::table('assets')->find($r->query('edit')) ?? (object) []) : null;
        return view('assets', [
            'assets' => $assets, 'edit' => $edit,
            'status' => ['Aktif Digunakan', 'Cadangan', 'Sedang Diservis', 'Rusak', 'Dihapuskan'],
            'opts' => collect(['category_id' => 'categories', 'location_id' => 'locations', 'pic_id' => 'pics'])
                ->map(fn ($t) => DB::table($t)->orderBy('name')->pluck('name', 'id')),
        ]);
    }

    public function save(Request $r, ?int $id = null)
    {
        abort_if($r->user()->role === 'Auditor', 403);
        $data = $r->validate([
            'asset_number' => ['required', Rule::unique('assets')->ignore($id)],
            'serial_number' => ['required', Rule::unique('assets')->ignore($id)],
            'brand' => 'required', 'model' => 'required', 'category_id' => 'required|exists:categories,id',
            'location_id' => 'nullable|exists:locations,id', 'pic_id' => 'nullable|exists:pics,id',
            'status' => 'required', 'purchase_date' => 'nullable|date', 'purchase_price' => 'nullable|numeric|min:0',
            'warranty_until' => 'nullable|date', 'specification' => 'nullable',
        ]);
        $id ? DB::table('assets')->where('id', $id)->update($data) : DB::table('assets')->insert($data);
        return redirect('/assets')->with('ok', 'Aset disimpan.');
    }

    public function destroy(Request $r, int $id)
    {
        abort_unless(in_array($r->user()->role, ['Super Admin', 'Admin']), 403);
        DB::table('assets')->where('id', $id)->delete();
        return redirect('/assets')->with('ok', 'Aset dihapus.');
    }
}
