<?php
use App\Http\Controllers\InventoryController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Route;

Route::middleware('guest')->group(function () {
    Route::view('/login', 'login')->name('login');
    Route::post('/login', function (Request $r) {
        $r->validate(['email' => 'required', 'password' => 'required']);
        $login = trim((string) $r->email);   // email, nama lengkap, atau username (bagian email sebelum @)
        $aktif = DB::table('users')->where('is_active', 1);
        $u = (clone $aktif)->where('email', $login)->orWhere(fn ($q) => $q->where('is_active', 1)->where('name', $login))->first();
        if (! $u && ! str_contains($login, '@')) {
            $cocok = (clone $aktif)->get()->filter(fn ($x) => strcasecmp(strstr($x->email, '@', true) ?: '', $login) === 0);
            $u = $cocok->count() === 1 ? $cocok->first() : null;
        }
        if ($u && str_starts_with($u->password_hash, '$2') && Auth::attempt(['id' => $u->id, 'password' => $r->password])) {
            $r->session()->regenerate();
            $r->session()->put('greet', true);
            $r->session()->put('splash', true);
            return redirect()->intended('/');
        }
        return back()->withErrors('Username/email atau password salah.');
    })->middleware('throttle:5,1');
});


Route::middleware(['auth', \App\Http\Middleware\ActiveInventoryAccount::class])->group(function () {
    Route::get('/', [InventoryController::class, 'dashboard'])->name('dashboard');
    Route::get('/assets', [InventoryController::class, 'assets'])->name('assets_list');
    Route::match(['get','post'], '/assets/create', [InventoryController::class, 'assetForm'])->name('asset_create');
    Route::get('/tag/{asset_number}', [InventoryController::class, 'assetTag'])->name('asset_tag');
    Route::get('/assets/labels', [InventoryController::class, 'labels'])->name('assets_labels');
    Route::get('/assets/{id}', [InventoryController::class, 'assetDetail'])->whereNumber('id')->name('asset_detail');
    Route::match(['get','post'], '/assets/{id}/edit', [InventoryController::class, 'assetForm'])->whereNumber('id')->name('asset_edit');
    Route::post('/assets/{id}/delete', [InventoryController::class, 'assetDelete'])->whereNumber('id')->name('asset_delete');
    Route::delete('/assets/{id}', [InventoryController::class, 'assetDelete'])->whereNumber('id');
    // Compatibility with the previous Laravel form URLs.
    Route::post('/assets/{id?}', [InventoryController::class, 'assetForm'])->whereNumber('id');
    Route::match(['get','post'], '/locations', [InventoryController::class, 'locations'])->name('locations_manage');
    Route::post('/locations/{id}/delete', [InventoryController::class, 'locationDelete'])->whereNumber('id')->name('location_delete');
    Route::post('/pics/{id}/delete', [InventoryController::class, 'picDelete'])->whereNumber('id')->name('pic_delete');
    Route::get('/maintenances', [InventoryController::class, 'maintenances'])->name('maintenances_list');
    Route::match(['get','post'], '/maintenances/create', [InventoryController::class, 'maintenanceForm'])->name('maintenance_create');
    Route::post('/maintenances/{id}/complete', [InventoryController::class, 'completeMaintenance'])->whereNumber('id')->name('maintenance_complete');
    Route::get('/mutations', [InventoryController::class, 'mutations'])->name('mutations_list');
    Route::match(['get','post'], '/mutations/create', [InventoryController::class, 'mutationForm'])->name('mutation_create');
    Route::get('/mutations/{id}/bast', [InventoryController::class, 'bast'])->whereNumber('id')->name('mutation_bast');
    Route::match(['get','post'], '/inventory', [InventoryController::class, 'inventory'])->name('inventory_mode');
    Route::get('/reports', [InventoryController::class, 'reports'])->name('reports');
    Route::get('/reports/export-excel', [InventoryController::class, 'export'])->name('export_excel');
    Route::get('/reports/print-pdf', [InventoryController::class, 'printReport'])->name('print_pdf_view');
    Route::match(['get','post'], '/profile', [InventoryController::class, 'profile'])->name('profile');
    Route::match(['get','post'], '/settings', [InventoryController::class, 'settings'])->name('settings');
    Route::post('/settings/users/{id}/edit', [InventoryController::class, 'userUpdate'])->whereNumber('id')->name('user_update_role');
    Route::post('/settings/users/{id}/delete', [InventoryController::class, 'userDelete'])->whereNumber('id')->name('user_delete');
    Route::get('/api/search', [InventoryController::class, 'search'])->middleware('throttle:60,1');
    Route::get('/api/generate-asset-code/{category_id}', [InventoryController::class, 'generateCode'])->whereNumber('category_id');
});
Route::post('/logout', function (Request $r) {
    Auth::logout();
    $r->session()->invalidate();
    $r->session()->regenerateToken();
    return redirect('/login');
})->middleware('auth')->name('logout');

// Mode terang/gelap untuk semua akun, hanya Admin dan Super Admin
Route::post('/mode', function (\Illuminate\Http\Request $r) {
    abort_unless(in_array(auth()->user()?->role, ['Super Admin', 'Admin'], true), 403);
    $mode = $r->validate(['mode_web' => 'required|in:terang,gelap'])['mode_web'];
    \Illuminate\Support\Facades\DB::table('system_settings')->updateOrInsert(['key' => 'mode_web'], ['value' => $mode]);
    \Illuminate\Support\Facades\DB::table('system_settings')->updateOrInsert(['key' => 'mode_ver'], ['value' => (string) microtime(true)]);
    return back();
})->middleware('auth')->name('mode.semua');
