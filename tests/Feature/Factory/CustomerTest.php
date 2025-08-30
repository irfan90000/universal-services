<?php

namespace Tests\Feature\Factory;

use App\Models\Customer;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;

class CustomerTest extends TestCase
{
    /**
     * Feature test create.
     */
    public function testCreate()
    {
        $customer = Customer::factory()->create();

        $this->assertDatabaseHas('customers', [
            'id' => $customer->id,
        ]);
    }

    /**
     * Feature test update.
     */
    public function testUpdate()
    {
        $customer = Customer::factory()->create();
        $customer->update([
            'first_name' => 'John smith',
        ]);

        $this->assertDatabaseHas('customers', [
            'id' => $customer->id,
            'first_name' => 'John smith',
        ]);
    }

    /**
     * Feature test delete.
     */
    public function testDelete()
    {
        $customer = Customer::factory()->create();
        $customer->delete();

        $this->assertDatabaseMissing('customers', [
            'id' => $customer->id
        ]);
    }
}
