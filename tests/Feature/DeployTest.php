<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

// pieces used when the site runs on Vercel
class DeployTest extends TestCase
{
    use RefreshDatabase;

    public function test_files_can_live_in_the_database(): void
    {
        $disk = Storage::build(['driver' => 'database', 'name' => 'test']);

        $disk->put('receipts/a.txt', 'hello');

        $this->assertTrue($disk->exists('receipts/a.txt'));
        $this->assertSame('hello', $disk->get('receipts/a.txt'));
        $this->assertSame(5, $disk->size('receipts/a.txt'));
        $this->assertSame(['receipts/a.txt'], $disk->allFiles('receipts'));

        $disk->deleteDirectory('receipts');
        $this->assertFalse($disk->exists('receipts/a.txt'));
    }

    public function test_the_reset_link_needs_the_secret(): void
    {
        config(['demo.ops_secret' => '']);
        $this->get('/ops/reset?key=')->assertNotFound();

        config(['demo.ops_secret' => 'right']);
        $this->get('/ops/reset?key=wrong')->assertNotFound();
    }

    public function test_the_reset_link_sets_up_the_demo_data(): void
    {
        config(['demo.ops_secret' => 'right']);

        Artisan::shouldReceive('call')->once()->with('demo:reset', ['--force' => true]);

        $this->withHeader('Authorization', 'Bearer right')->get('/ops/reset')->assertOk();
    }
}
