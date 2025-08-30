<?php

namespace Tests\Feature\Factory;

use App\Models\Supplier;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;

class SupplierTest extends TestCase
{
    /**
     * Feature test create.
     */

    public function testCreate()
    {
        $supplier = Supplier::factory()->create();
        $this->assertDatabaseHas('suppliers', [
            'id' => $supplier->id,
        ]);
    }

    /**
     * Feature test update.
     */
    public function testUpdate()
    {
        $supplier = Supplier::factory()->create();
        $supplier->update([
            'supplier_name' => 'john smith'
        ]);
        $this->assertDatabaseHas('suppliers', [
            'id' => $supplier->id,
            'supplier_name' => 'john smith'
        ]);
    }

    /**
     * Feature test delete.
     */
    public function testDelete()
    {
        $supplier = Supplier::factory()->create();
        $supplier->delete();
        $this->assertDatabaseMissing('suppliers', [
            'id' => $supplier->id,
        ]);
    }
}
