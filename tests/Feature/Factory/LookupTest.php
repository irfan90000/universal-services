<?php

namespace Tests\Feature\Factory;

use App\Models\Customer;
use App\Models\Lookup;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;

class LookupTest extends TestCase
{
    /**
     * A basic feature test example.
     *
     * @return void
     */
    public function testCreate()
    {
        $lookup = Lookup::factory()->create();
        $this->assertDatabaseHas('Lookups', [
            'id' => $lookup->id
        ]);
    }

    /**
     * Feature test update.
     */
    public function testUpdate()
    {
        $lookup = Lookup::factory()->create();
        $lookup->update([
            'type' => 'paid',
        ]);

        $this->assertDatabaseHas('Lookups', [
            'id' => $lookup->id,
            'type' => 'paid',
        ]);
    }

    /**
     * Feature test delete.
     */
    public function testDelete()
    {
        $lookup = Lookup::factory()->create();
        $lookup->delete();

        $this->assertDatabaseMissing('Lookups', [
            'id' => $lookup->id
        ]);
    }
}
