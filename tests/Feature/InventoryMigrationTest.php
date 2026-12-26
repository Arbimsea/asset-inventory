<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

/** Uses a disposable copy of the supplied inventory database, never the actual file. */
class InventoryMigrationTest extends TestCase
{
    private string $fixture;

    protected function setUp(): void
    {
        parent::setUp();
        $this->fixture=tempnam(sys_get_temp_dir(),'inventory-test-');
        copy(database_path('database.sqlite'),$this->fixture);
        config(['database.default'=>'sqlite','database.connections.sqlite.database'=>$this->fixture,'database.connections.sqlite.url'=>null]);
        DB::purge('sqlite');
        $this->actingAs(User::where('role','Super Admin')->where('is_active',1)->firstOrFail());
    }

    protected function tearDown(): void
    {
        DB::disconnect('sqlite');
        if (isset($this->fixture)) @unlink($this->fixture);
        parent::tearDown();
    }

    public function test_all_migrated_pages_render_with_existing_data(): void
    {
        $asset=DB::table('assets')->first();
        foreach (['/','/assets','/assets/create','/assets/labels','/assets/'.$asset->id,
            '/assets/'.$asset->id.'/edit','/tag/'.rawurlencode($asset->asset_number),
            '/locations','/maintenances','/maintenances/create','/mutations','/mutations/create',
            '/inventory','/reports','/reports/print-pdf','/profile','/settings'] as $path) {
            $this->get($path)->assertOk();
        }
    }

    public function test_inventory_check_and_service_and_mutation_use_existing_tables(): void
    {
        $asset=DB::table('assets')->first();
        $session='migration-smoke-test';
        $this->post('/inventory',['action'=>'check','session_name'=>$session,'asset_number'=>$asset->asset_number])->assertRedirect();
        $this->assertDatabaseHas('inventory_checks',['asset_id'=>$asset->id,'session_name'=>$session]);
        $this->post('/maintenances/create',['asset_id'=>$asset->id,'chronology'=>'Smoke test'])->assertRedirect();
        $ticket=DB::table('maintenances')->where('asset_id',$asset->id)->latest('id')->first();
        $this->assertDatabaseHas('assets',['id'=>$asset->id,'status'=>'Sedang Diservis']);
        $this->post('/maintenances/'.$ticket->id.'/complete',['action'=>'Test','cost'=>0,'resulting_status'=>'Aktif Digunakan'])->assertRedirect();
        $this->assertDatabaseHas('maintenances',['id'=>$ticket->id,'status'=>'Selesai']);
        $loc=DB::table('locations')->first();
        $pic=DB::table('pics')->first();
        $this->post('/mutations/create',['asset_id'=>$asset->id,'to_location_id'=>$loc->id,'to_pic_id'=>$pic->id,
            'effective_date'=>now()->toDateString(),'reason'=>'Smoke test'])->assertRedirect();
        $this->assertDatabaseHas('mutations',['asset_id'=>$asset->id,'to_location_id'=>$loc->id,'to_pic_id'=>$pic->id]);
        $this->get('/mutations/'.DB::table('mutations')->latest('id')->value('id').'/bast')->assertOk();
    }

    public function test_auditor_cannot_modify_assets_or_manage_settings(): void
    {
        $auditor=User::where('role','Auditor')->where('is_active',1)->firstOrFail();
        $this->actingAs($auditor);
        $this->get('/reports')->assertOk();
        $this->get('/settings')->assertForbidden();
        $this->post('/assets/create',[])->assertForbidden();
    }
}
