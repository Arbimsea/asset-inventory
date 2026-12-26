<?php

namespace App\Http\Controllers;

use App\Support\InventoryView;
use App\Support\InventoryWorkbook;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class InventoryController extends Controller
{
    private const STATUSES = ['Aktif Digunakan', 'Sedang Diservis', 'Cadangan', 'Rusak', 'Afkir', 'Dihapuskan'];
    private const ROLES = ['Super Admin', 'Admin', 'Teknisi', 'Auditor'];

    public static function permissions(string $role): array
    {
        return match ($role) {
            'Super Admin' => ['dashboard','assets','mutations','locations','maintenances','inventory','reports','users','settings'],
            'Admin' => ['dashboard','assets','mutations','locations','maintenances','inventory','reports'],
            'Teknisi' => ['dashboard','assets','locations','maintenances','inventory'],
            'Auditor' => ['dashboard','reports','inventory'],
            default => [],
        };
    }

    private function permit(string $module): void
    {
        abort_unless(in_array($module, self::permissions(auth()->user()->role), true), 403);
    }

    private function setting(string $key, mixed $default = null): mixed
    {
        return DB::table('system_settings')->where('key', $key)->value('value') ?? $default;
    }

    private function saveSetting(string $key, string $value): void
    {
        DB::table('system_settings')->updateOrInsert(['key' => $key], ['value' => $value]);
    }

    private function assetQuery()
    {
        return DB::table('assets as a')
            ->leftJoin('categories as c', 'a.category_id', '=', 'c.id')
            ->leftJoin('locations as l', 'a.location_id', '=', 'l.id')
            ->leftJoin('pics as p', 'a.pic_id', '=', 'p.id')
            ->select('a.*','c.name as category_name','c.code as category_code','c.name as cat_name',
                'l.name as location_name','l.name as loc_name','l.type as location_type',
                'p.name as pic_name','p.department_or_client','p.department_or_client as pic_dept','p.phone as pic_phone');
    }

    private function maintenanceQuery()
    {
        return DB::table('maintenances as m')
            ->join('assets as a','m.asset_id','=','a.id')
            ->leftJoin('users as u','m.user_id','=','u.id')
            ->leftJoin('locations as l','a.location_id','=','l.id')
            ->select('m.*','a.asset_number','a.brand','a.model','a.serial_number','u.name as technician_name','l.name as location_name');
    }

    private function mutationQuery()
    {
        return DB::table('mutations as mt')
            ->join('assets as a','mt.asset_id','=','a.id')
            ->leftJoin('categories as c','a.category_id','=','c.id')
            ->leftJoin('locations as fl','mt.from_location_id','=','fl.id')
            ->leftJoin('locations as tl','mt.to_location_id','=','tl.id')
            ->leftJoin('pics as fp','mt.from_pic_id','=','fp.id')
            ->leftJoin('pics as tp','mt.to_pic_id','=','tp.id')
            ->leftJoin('users as u','mt.created_by_user_id','=','u.id')
            ->select('mt.*','a.asset_number','a.brand','a.model','a.serial_number','a.specification','c.name as category_name',
                'fl.name as from_loc_name','tl.name as to_loc_name','fp.name as from_pic_name','tp.name as to_pic_name',
                'fp.department_or_client as from_pic_dept','tp.department_or_client as to_pic_dept','u.name as creator_name');
    }

    private function master(string $table): array { return DB::table($table)->orderBy('name')->get()->all(); }

    private function globals(): array
    {
        $user = auth()->user();
        $theme = $this->setting('web_theme', 'cyber');
        $notifications = $this->maintenanceQuery()->where('m.status','Sedang Diservis')
            ->orderByDesc('m.started_at')->limit(5)->get()->map(fn ($m) => [
                'title'=>'Servis: '.$m->asset_number,
                'desc'=>$m->brand.' '.$m->model.' - '.Str::limit($m->chronology, 40),
                'time'=>$m->started_at,
            ])->all();
        return [
            'current_user' => $user,
            'user_perms' => self::permissions($user->role),
            'notifications' => $notifications,
            'institution' => ['name'=>'Asset Inventory','logo_path'=>$this->setting('institution_logo')],
            'default_web_theme' => in_array($theme, ['pro','cyber','emerald','navy']) ? $theme : 'pro',
            'voice_greet' => session()->pull('greet', false),
            'now_year' => now()->year,
            'request' => ['endpoint'=>request()->route()?->getName() ?? ''],
        ];
    }

    private function page(string $view, array $data = [])
    {
        return view($view, array_merge($this->globals(), $data));
    }

    public function dashboard()
    {
        $this->permit('dashboard');
        $counts = DB::table('assets')->selectRaw('status, count(*) as n')->groupBy('status')->pluck('n','status')->all();
        $status_counts = array_fill_keys(array_slice(self::STATUSES,0,5),0);
        foreach ($status_counts as $status => $n) $status_counts[$status] = (int)($counts[$status] ?? 0);
        $status_counts['Afkir'] += (int)($counts['Dihapuskan'] ?? 0);
        $kpi = [
            'total'=>DB::table('assets')->count(),'active'=>$status_counts['Aktif Digunakan'],
            'service'=>$status_counts['Sedang Diservis'],'backup'=>$status_counts['Cadangan'],
            'broken'=>$status_counts['Rusak']+$status_counts['Afkir'],
            'total_value'=>(float)DB::table('assets')->sum('purchase_price'),
            'total_cost'=>(float)DB::table('maintenances')->sum('cost'),
        ];
        $categories_chart = DB::table('categories as c')->leftJoin('assets as a','a.category_id','=','c.id')
            ->selectRaw('c.name, count(a.id) as count')->groupBy('c.id','c.name')->get()->all();
        $months = [];
        for ($i=5; $i>=0; $i--) {
            $d=now()->startOfMonth()->subMonths($i);
            $months[$d->format('Y-m')] = ['label'=>$d->locale('id')->translatedFormat('M'),'assets'=>0,'cost'=>0,'services'=>0];
        }
        foreach (DB::table('assets')->pluck('created_at') as $date) {
            $key=substr((string)$date,0,7); if (isset($months[$key])) $months[$key]['assets']++;
        }
        foreach (DB::table('maintenances')->select('started_at','cost')->get() as $m) {
            $key=substr((string)$m->started_at,0,7);
            if (isset($months[$key])) { $months[$key]['services']++; $months[$key]['cost']+=(float)$m->cost; }
        }
        $trend=['labels'=>array_column($months,'label'),'assets'=>array_column($months,'assets'),
            'cost'=>array_column($months,'cost'),'services'=>array_column($months,'services')];
        $roles=[];
        foreach(DB::table('users')->selectRaw('role, count(*) as total, sum(is_active) as active')->groupBy('role')->get() as $u)
            $roles[$u->role]=['total'=>$u->total,'active'=>$u->active];
        $role_stats=[
            'users_per_role'=>$roles,'total_users'=>DB::table('users')->count(),'inactive_users'=>DB::table('users')->where('is_active',0)->count(),
            'total_mutations'=>DB::table('mutations')->count(),'total_locations'=>DB::table('locations')->count(),'total_pics'=>DB::table('pics')->count(),
            'ongoing_services'=>DB::table('maintenances')->where('status','Sedang Diservis')->count(),
            'finished_this_month'=>DB::table('maintenances')->where('status','Selesai')->where('finished_at','>=',now()->startOfMonth())->count(),
            'warranty_expiring'=>DB::table('assets')->whereBetween('warranty_until',[now()->toDateString(),now()->addDays(90)->toDateString()])->count(),
            'warranty_covered'=>DB::table('assets')->whereNotNull('warranty_until')->count(),
            'mutations_this_month'=>DB::table('mutations')->where('effective_date','>=',now()->startOfMonth()->toDateString())->count(),
            'my_services'=>DB::table('maintenances')->where('user_id',auth()->id())->count(),
        ];
        $recent_services=$this->maintenanceQuery()->orderByDesc('m.started_at')->limit(5)->get()->all();
        $recent_mutations=$this->mutationQuery()->orderByDesc('mt.created_at')->limit(5)->get()->all();
        return $this->page('dashboard',compact('kpi','status_counts','categories_chart','trend','role_stats','recent_services','recent_mutations'));
    }

    private function filteredAssets(Request $r, bool $labels=false)
    {
        $q=$this->assetQuery();
        $search=trim((string)$r->query('search',$r->query('cari','')));
        if ($search!=='') $q->where(fn($x)=>$x->where('a.asset_number','like',"%$search%")
            ->orWhere('a.serial_number','like',"%$search%")->orWhere('a.brand','like',"%$search%")
            ->orWhere('a.model','like',"%$search%")->orWhere('p.name','like',"%$search%"));
        if ($r->filled('category')) $q->where('a.category_id',$r->query('category'));
        if ($r->filled('status')) $q->whereIn('a.status',$r->query('status')==='Afkir'?['Afkir','Dihapuskan']:[$r->query('status')]);
        if ($r->filled('location')) $q->where($labels?'l.name':'a.location_id',$r->query('location'));
        return $q;
    }

    public function assets(Request $r)
    {
        $this->permit('assets');
        if ($r->has('edit')) return redirect($r->integer('edit')?route('asset_edit',['id'=>$r->integer('edit')]):route('asset_create'));
        return $this->page('assets.index',[
            'assets'=>$this->filteredAssets($r)->orderByDesc('a.id')->get()->all(),
            'categories'=>$this->master('categories'),'locations'=>$this->master('locations'),
            'search'=>$r->query('search',$r->query('cari','')),'selected_cat'=>$r->query('category',''),
            'selected_status'=>$r->query('status',''),'selected_loc'=>$r->query('location',''),
        ]);
    }

    private function code(int $category): string
    {
        $cat=DB::table('categories')->find($category); abort_unless($cat,404);
        $format=$this->setting('code_format','AST-[CODE]-[YEAR]-[SEQ]');
        if (!str_contains($format,'[SEQ]')) $format='AST-[CODE]-[YEAR]-[SEQ]';
        $seq=1;
        do {
            $code=strtr($format,['[CODE]'=>$cat->code,'[YEAR]'=>now()->format('Y'),'[SEQ]'=>str_pad((string)$seq++,3,'0',STR_PAD_LEFT)]);
        } while (DB::table('assets')->where('asset_number',$code)->exists());
        return $code;
    }

    public function generateCode(int $category_id)
    {
        $this->permit('assets');
        return response()->json(['code'=>$this->code($category_id)]);
    }

    public function assetForm(Request $r, ?int $id=null)
    {
        $this->permit('assets');
        $is_edit=$id!==null;
        $asset=$is_edit?DB::table('assets')->find($id):(object)['status'=>'Aktif Digunakan'];
        abort_unless($asset,404);
        if ($r->isMethod('post')) {
            $data=$r->validate([
                'category_id'=>'required|integer|exists:categories,id','brand'=>'required|string|max:150','model'=>'required|string|max:150',
                'serial_number'=>['required','string','max:150',Rule::unique('assets')->ignore($id)],
                'location_id'=>'nullable|integer|exists:locations,id','pic_id'=>'nullable|integer|exists:pics,id',
                'status'=>['required',Rule::in(self::STATUSES)],'purchase_date'=>'nullable|date','purchase_price'=>'nullable|numeric|min:0',
                'warranty_until'=>'nullable|date','specification'=>'nullable|string|max:10000','photo'=>'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            ]);
            unset($data['photo']);
            if ($r->hasFile('photo')) $data['photo_path']=$this->upload($r,'photo','asset');
            if ($is_edit) { $data['category_id']=$asset->category_id; DB::table('assets')->where('id',$id)->update($data); }
            else { $data['asset_number']=$this->code((int)$data['category_id']); $id=DB::table('assets')->insertGetId($data); }
            return redirect()->route('asset_detail',['id'=>$id])->with('ok','Aset berhasil disimpan.');
        }
        if ($is_edit && $asset->status==='Dihapuskan') $asset->status='Afkir';
        foreach ($r->session()->getOldInput() as $key=>$value) {
            if (in_array($key,['category_id','brand','model','serial_number','location_id','pic_id','status','purchase_date','purchase_price','warranty_until','specification']))
                $asset->$key=$value;
        }
        return $this->page('assets.form',[
            'asset'=>$asset,'is_edit'=>$is_edit,'categories'=>$this->master('categories'),'locations'=>$this->master('locations'),
            'pics'=>$this->master('pics'),'brands'=>DB::table('assets')->distinct()->orderBy('brand')->pluck('brand')->all(),
        ]);
    }

    public function assetDetail(int $id)
    {
        $asset=$this->assetQuery()->where('a.id',$id)->first(); abort_unless($asset,404);
        return $this->page('assets.detail',['asset'=>$asset,
            'maintenances'=>$this->maintenanceQuery()->where('m.asset_id',$id)->orderByDesc('m.started_at')->get()->all(),
            'mutations'=>$this->mutationQuery()->where('mt.asset_id',$id)->orderByDesc('mt.effective_date')->get()->all()]);
    }

    public function assetTag(string $asset_number)
    {
        $asset=$this->assetQuery()->where('a.asset_number',$asset_number)->first();
        abort_unless($asset,404);
        return $this->page('tag',['asset'=>$asset,'maintenances'=>
            $this->maintenanceQuery()->where('m.asset_id',$asset->id)->orderByDesc('m.started_at')->get()->all()]);
    }

    public function assetDelete(int $id)
    {
        abort_unless(in_array(auth()->user()->role,['Super Admin','Admin']),403);
        if (DB::table('maintenances')->where('asset_id',$id)->exists() || DB::table('mutations')->where('asset_id',$id)->exists())
            return back()->with('error','Aset memiliki riwayat. Ubah status menjadi Afkir untuk mempertahankan audit.');
        DB::transaction(function() use($id) {
            DB::table('inventory_checks')->where('asset_id',$id)->delete();
            DB::table('assets')->where('id',$id)->delete();
        });
        return redirect()->route('assets_list')->with('ok','Aset dihapus.');
    }

    public function labels(Request $r)
    {
        $this->permit('assets');
        $ids=array_filter(explode(',',(string)$r->query('ids','')),'ctype_digit');
        $q=$ids?$this->assetQuery()->whereIn('a.id',$ids):$this->filteredAssets($r,true);
        return $this->page('assets.labels',[
            'assets'=>$q->orderBy('a.asset_number')->get()->all(),'locations'=>$this->master('locations'),
            'search'=>$r->query('search',''),'selected_loc'=>$r->query('location',''),'selected_status'=>$r->query('status',''),
        ]);
    }

    public function search(Request $r)
    {
        $q=trim((string)$r->query('q',''));
        if (mb_strlen($q)<2) return response()->json([]);
        return response()->json($this->assetQuery()->where(fn($x)=>$x->where('a.asset_number','like',"%$q%")
            ->orWhere('a.serial_number','like',"%$q%")->orWhere('a.brand','like',"%$q%")
            ->orWhere('a.model','like',"%$q%")->orWhere('p.name','like',"%$q%"))
            ->limit(8)->get()->map(fn($a)=>['id'=>$a->id,'title'=>$a->asset_number.' - '.$a->brand.' '.$a->model,
                'sub'=>'SN: '.$a->serial_number.' | PIC: '.($a->pic_name??'-').' | Lokasi: '.($a->location_name??'-'),'status'=>$a->status]));
    }

    public function locations(Request $r)
    {
        $this->permit('locations');
        if ($r->isMethod('post')) {
            if ($r->input('action')==='add_location') {
                $data=$r->validate(['name'=>'required|string|max:150|unique:locations,name','type'=>'required|string|max:60']);
                DB::table('locations')->insert($data);
            } elseif ($r->input('action')==='add_pic') {
                $data=$r->validate(['name'=>'required|string|max:150','department_or_client'=>'required|string|max:150','phone'=>'nullable|string|max:50']);
                DB::table('pics')->insert($data);
            } else abort(400);
            return redirect()->route('locations_manage')->with('ok','Data berhasil disimpan.');
        }
        $locations=DB::table('locations as l')->select('l.*')->selectSub(DB::table('assets')->selectRaw('count(*)')->whereColumn('location_id','l.id'),'asset_count')->orderBy('l.name')->get()->all();
        $pics=DB::table('pics as p')->select('p.*')->selectSub(DB::table('assets')->selectRaw('count(*)')->whereColumn('pic_id','p.id'),'asset_count')->orderBy('p.name')->get()->all();
        $departments=DB::table('pics')->distinct()->orderBy('department_or_client')->pluck('department_or_client')->all();
        return $this->page('locations.index',compact('locations','pics','departments'));
    }

    public function locationDelete(int $id) { return $this->deleteMaster('locations','location_id',$id); }
    public function picDelete(int $id) { return $this->deleteMaster('pics','pic_id',$id); }

    private function deleteMaster(string $table,string $column,int $id)
    {
        $this->permit('locations');
        if (DB::table('assets')->where($column,$id)->exists() ||
            DB::table('mutations')->where('from_'.$column,$id)->orWhere('to_'.$column,$id)->exists())
            return back()->with('error','Data masih digunakan oleh aset atau riwayat mutasi.');
        DB::table($table)->where('id',$id)->delete();
        return back()->with('ok','Data dihapus.');
    }

    public function maintenances(Request $r)
    {
        $this->permit('maintenances');
        $selected_status=$r->query('status','');
        $q=$this->maintenanceQuery();
        if ($selected_status) $q->where('m.status',$selected_status);
        return $this->page('maintenances.index',['maintenances'=>$q->orderByDesc('m.started_at')->get()->all(),
            'asset_count'=>DB::table('assets')->count(),'selected_status'=>$selected_status]);
    }

    public function maintenanceForm(Request $r)
    {
        $this->permit('maintenances');
        if ($r->isMethod('post')) {
            $data=$r->validate(['asset_id'=>'required|integer|exists:assets,id','chronology'=>'required|string|max:10000','action'=>'nullable|string|max:10000','vendor'=>'nullable|string|max:255']);
            if (DB::table('maintenances')->where('asset_id',$data['asset_id'])->where('status','Sedang Diservis')->exists())
                return back()->with('error','Aset sudah memiliki tiket servis aktif.');
            DB::transaction(function() use($data){
                DB::table('maintenances')->insert($data+['user_id'=>auth()->id(),'status'=>'Sedang Diservis','started_at'=>now()]);
                DB::table('assets')->where('id',$data['asset_id'])->update(['status'=>'Sedang Diservis']);
            });
            return redirect()->route('maintenances_list')->with('ok','Tiket servis dibuat.');
        }
        return $this->page('maintenances.form',['assets'=>$this->assetQuery()->orderBy('a.asset_number')->get()->all(),
            'prefill_asset_id'=>(string)$r->query('asset_id','')]);
    }

    public function completeMaintenance(Request $r,int $id)
    {
        $this->permit('maintenances');
        $data=$r->validate(['action'=>'required|string|max:10000','vendor'=>'nullable|string|max:255','cost'=>'required|numeric|min:0',
            'resulting_status'=>['required',Rule::in(['Aktif Digunakan','Cadangan','Rusak','Afkir'])]]);
        $m=DB::table('maintenances')->where('id',$id)->where('status','Sedang Diservis')->first(); abort_unless($m,404);
        DB::transaction(function() use($data,$m,$id){
            DB::table('maintenances')->where('id',$id)->update(['action'=>$data['action'],'vendor'=>$data['vendor']??null,'cost'=>$data['cost'],'status'=>'Selesai','finished_at'=>now()]);
            DB::table('assets')->where('id',$m->asset_id)->update(['status'=>$data['resulting_status']]);
        });
        return back()->with('ok','Servis selesai dan status aset diperbarui.');
    }

    public function mutations()
    {
        $this->permit('mutations');
        return $this->page('mutations.index',['mutations'=>$this->mutationQuery()->orderByDesc('mt.effective_date')->get()->all(),
            'asset_count'=>DB::table('assets')->count(),'location_count'=>DB::table('locations')->count(),'pic_count'=>DB::table('pics')->count()]);
    }

    public function mutationForm(Request $r)
    {
        $this->permit('mutations');
        if ($r->isMethod('post')) {
            $data=$r->validate(['asset_id'=>'required|integer|exists:assets,id','to_location_id'=>'required|integer|exists:locations,id',
                'to_pic_id'=>'required|integer|exists:pics,id','effective_date'=>'required|date','reason'=>'required|string|max:1000']);
            $id=DB::transaction(function() use($data) {
                $asset=DB::table('assets')->where('id',$data['asset_id'])->lockForUpdate()->first();
                $prefix='BAST/'.now()->format('Y/m').'/';
                $seq=(int)DB::table('mutations')->max('id')+1;
                $id=DB::table('mutations')->insertGetId($data+['from_location_id'=>$asset->location_id,'from_pic_id'=>$asset->pic_id,
                    'bast_number'=>$prefix.str_pad((string)$seq,4,'0',STR_PAD_LEFT),'created_by_user_id'=>auth()->id()]);
                DB::table('assets')->where('id',$asset->id)->update(['location_id'=>$data['to_location_id'],'pic_id'=>$data['to_pic_id']]);
                return $id;
            });
            return redirect()->route('mutation_bast',['id'=>$id])->with('ok','Mutasi tercatat.');
        }
        return $this->page('mutations.form',['assets'=>$this->assetQuery()->orderBy('a.asset_number')->get()->all(),
            'locations'=>$this->master('locations'),'pics'=>$this->master('pics'),'today'=>now()->toDateString()]);
    }

    public function bast(int $id)
    {
        $m=$this->mutationQuery()->where('mt.id',$id)->first(); abort_unless($m,404);
        return $this->page('mutations.bast',compact('m'));
    }

    public function inventory(Request $r)
    {
        $this->permit('inventory');
        $session_name=trim((string)$r->input('session_name',$r->query('session',''))) ?: 'SO-'.now()->toDateString();
        abort_if(mb_strlen($session_name)>150,422);
        if ($r->isMethod('post')) {
            if ($r->input('action')==='check') {
                $code=$r->validate(['asset_number'=>'required|string|max:255'])['asset_number'];
                $asset=DB::table('assets')->where('asset_number',trim($code))->orWhereRaw('upper(serial_number) = upper(?)',[trim($code)])->first();
                if (!$asset) return back()->with('error','Kode atau serial aset tidak ditemukan.');
                DB::table('inventory_checks')->insertOrIgnore(['session_name'=>$session_name,'asset_id'=>$asset->id,'checked_by_user_id'=>auth()->id(),'checked_at'=>now()]);
            } elseif($r->input('action')==='uncheck') {
                DB::table('inventory_checks')->where('session_name',$session_name)->where('asset_id',$r->integer('asset_id'))->delete();
            } else abort(400);
            return redirect()->route('inventory_mode',['session'=>$session_name])->with('ok','Pengecekan inventori diperbarui.');
        }
        $sessions=DB::table('inventory_checks')->distinct()->orderByDesc('session_name')->limit(20)->pluck('session_name')->all();
        $checked=DB::table('inventory_checks as ic')->join('assets as a','ic.asset_id','=','a.id')->leftJoin('users as u','ic.checked_by_user_id','=','u.id')
            ->where('ic.session_name',$session_name)->select('ic.asset_id','ic.checked_at','a.asset_number','a.brand','a.model','u.name as checked_by')->orderByDesc('ic.checked_at')->get()->all();
        $pending=$this->assetQuery()->whereNotIn('a.id',DB::table('inventory_checks')->where('session_name',$session_name)->select('asset_id'))
            ->orderBy('a.asset_number')->get()->all();
        $total_assets=DB::table('assets')->count();
        return $this->page('inventory',compact('session_name','sessions','checked','pending','total_assets'));
    }

    public function reports()
    {
        $this->permit('reports');
        $status_summary=DB::table('assets')->selectRaw('status, count(*) as count, coalesce(sum(purchase_price),0) as total_value')->groupBy('status')->get()->all();
        $category_summary=DB::table('categories as c')->leftJoin('assets as a','a.category_id','=','c.id')->selectRaw('c.name as category_name,count(a.id) as count,coalesce(sum(a.purchase_price),0) as total_value')->groupBy('c.id','c.name')->get()->all();
        $maintenance_summary=DB::table('assets as a')->join('maintenances as m','a.id','=','m.asset_id')->selectRaw('a.asset_number,a.brand,a.model,count(m.id) as service_count,coalesce(sum(m.cost),0) as total_spent')->groupBy('a.id','a.asset_number','a.brand','a.model')->orderByDesc('total_spent')->limit(10)->get()->all();
        $assets=$this->assetQuery()->orderBy('a.asset_number')->get()->all();
        return $this->page('reports.index',compact('status_summary','category_summary','maintenance_summary','assets'));
    }

    public function printReport()
    {
        $this->permit('reports');
        return $this->page('reports.print_pdf',['assets'=>$this->assetQuery()->orderBy('a.asset_number')->get()->all(),
            'date_str'=>InventoryView::date(now()),'total_value'=>DB::table('assets')->sum('purchase_price'),
            'total_service'=>DB::table('maintenances')->sum('cost')]);
    }

    public function export()
    {
        $this->permit('reports');
        $assets=$this->assetQuery()->orderBy('a.asset_number')->get();
        $filename='Rekap_Aset_Inventaris_'.now()->format('Ymd_His');
        $workbook=InventoryWorkbook::create($assets,auth()->user()->name);
        if ($workbook) {
            return response()->download($workbook,$filename.'.xlsx',[
                'Content-Type'=>'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
            ])->deleteFileAfterSend(true);
        }
        // Excel-compatible fallback for PHP installations without ext-zip.
        return response()->streamDownload(function() use($assets) {
            $out=fopen('php://output','w'); fwrite($out,"\xEF\xBB\xBF");
            fputcsv($out,InventoryWorkbook::HEADERS,';', '"', '');
            foreach(InventoryWorkbook::rows($assets) as $row) {
                $row=array_map(fn($v)=>is_string($v)&&preg_match('/^[=+\-@\t\r]/',$v)?"'".$v:$v,$row);
                fputcsv($out,$row,';', '"', '');
            }
            fclose($out);
        },$filename.'.csv',['Content-Type'=>'text/csv; charset=UTF-8']);
    }

    private function upload(Request $r,string $field,string $prefix): string
    {
        $file=$r->file($field);
        $name=$prefix.'_'.Str::uuid().'.'.$file->extension();
        $file->move(public_path('static/uploads'),$name);
        return $name;
    }

    public function profile(Request $r)
    {
        $user=auth()->user();
        if ($r->isMethod('post')) {
            $data=$r->validate(['name'=>'required|string|max:150','password'=>'nullable|string|min:8|same:confirm_password',
                'avatar'=>'nullable|image|mimes:jpg,jpeg,png,webp|max:2048']);
            $update=['name'=>$data['name']];
            if ($r->filled('password')) $update['password_hash']=Hash::make($data['password']);
            if ($r->hasFile('avatar')) $update['avatar_path']=$this->upload($r,'avatar','avatar');
            elseif ($r->boolean('remove_avatar')) $update['avatar_path']=null;
            DB::table('users')->where('id',$user->id)->update($update);
            return redirect()->route('profile')->with('ok','Profil diperbarui.');
        }
        return $this->page('profile',['user'=>$user,'member_since'=>InventoryView::date($user->created_at)]);
    }

    public function settings(Request $r)
    {
        $this->permit('settings');
        if ($r->isMethod('post')) {
            switch ($r->input('action')) {
                case 'mode_web':
                    $mode = in_array($r->input('mode_web'), ['terang', 'gelap'], true) ? $r->input('mode_web') : 'bebas';
                    $this->saveSetting('mode_web', $mode);
                    $this->saveSetting('mode_ver', (string) microtime(true));
                    return redirect()->route('settings')->with('ok', 'Mode tampilan disimpan.');
                case 'wa_admin':
                    $wa = preg_replace('/\D+/', '', (string) $r->input('wa_admin'));
                    if (str_starts_with($wa, '0')) $wa = '62' . substr($wa, 1);
                    if ($wa !== '' && !preg_match('/^\d{9,15}$/', $wa)) return back()->withErrors('Nomor WhatsApp tidak valid.');
                    $this->saveSetting('wa_admin', $wa);
                    return redirect()->route('settings')->with('ok', 'Nomor WhatsApp admin disimpan.');
                case 'add_user':
                    $data=$r->validate(['name'=>'required|string|max:150','email'=>'required|email|max:254|unique:users,email','password'=>'required|string|min:8','role'=>['required',Rule::in(self::ROLES)]]);
                    DB::table('users')->insert(['name'=>$data['name'],'email'=>$data['email'],'password_hash'=>Hash::make($data['password']),'role'=>$data['role'],'is_active'=>1]); break;
                case 'update_settings':
                    $data=$r->validate(['code_format'=>'required|string|max:80|regex:/^[A-Za-z0-9_\-\[\]]+$/']);
                    abort_unless(str_contains($data['code_format'],'[SEQ]'),422,'Format wajib memuat [SEQ].');
                    $this->saveSetting('code_format',$data['code_format']); break;
                case 'update_theme':
                    $data=$r->validate(['web_theme'=>'required|in:pro,cyber,emerald,navy']); $this->saveSetting('web_theme',$data['web_theme']); break;
                case 'upload_logo':
                    $r->validate(['logo'=>'required|image|mimes:jpg,jpeg,png,webp|max:2048']);
                    $this->saveSetting('institution_logo',$this->upload($r,'logo','logo')); break;
                case 'remove_logo':
                    DB::table('system_settings')->where('key','institution_logo')->delete(); break;
                default: abort(400,'Pengaturan halaman login tidak diubah dalam migrasi ini.');
            }
            return redirect()->route('settings')->with('ok','Pengaturan disimpan.');
        }
        return $this->page('settings.index',[
            'users'=>DB::table('users')->select('id','name','email','role','is_active','created_at')->orderBy('id')->get()->all(),
            'code_format'=>$this->setting('code_format','AST-[CODE]-[YEAR]-[SEQ]'),'web_theme'=>$this->setting('web_theme','cyber'),
            'allow_register'=>false,'login_slides'=>array_map('basename',glob(public_path('static/uploads/gambar-login*.{jpg,jpeg,png,webp}'),GLOB_BRACE)?:[]),'daftar_slides'=>[],
        ]);
    }

    public function userUpdate(Request $r,int $id)
    {
        $this->permit('settings');
        $data=$r->validate(['role'=>['required',Rule::in(self::ROLES)],'is_active'=>'required|in:0,1','password'=>'nullable|string|min:8']);
        if ($id===auth()->id() && ($data['role']!=='Super Admin' || (string)$data['is_active']!=='1')) return back()->with('error','Akun sendiri harus tetap aktif sebagai Super Admin.');
        $update=['role'=>$data['role'],'is_active'=>$data['is_active']];
        if ($r->filled('password')) $update['password_hash']=Hash::make($data['password']);
        DB::table('users')->where('id',$id)->update($update);
        return back()->with('ok','Akun diperbarui.');
    }

    public function userDelete(int $id)
    {
        $this->permit('settings');
        if ($id===auth()->id() || DB::table('maintenances')->where('user_id',$id)->exists() || DB::table('mutations')->where('created_by_user_id',$id)->exists() || DB::table('inventory_checks')->where('checked_by_user_id',$id)->exists())
            return back()->with('error','Akun sendiri atau akun dengan riwayat tidak dapat dihapus. Nonaktifkan akun.');
        DB::table('users')->where('id',$id)->delete();
        return back()->with('ok','Akun dihapus.');
    }
}
