<?php

namespace Tests\Feature\Factory;

use App\Models\PreviousCustDetail;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;

class PreviousCustDetailTest extends TestCase
{
    /**
     * Feature test create.
     */
    public function testCreate()
    {
        $previousCustDetail = PreviousCustDetail::factory()->create();

        $this->assertDatabaseHas('previous_cust_details', [
            'id' => $previousCustDetail->id
        ]);
    }

    /**
     * Feature test update.
     */
    public function testUpdate()
    {
        $previousCustDetail = PreviousCustDetail::factory()->create();
        $previousCustDetail->update([
            'county' => 'london'
        ]);

        $this->assertDatabaseHas('previous_cust_details', [
            'id' => $previousCustDetail->id,
            'county' => 'london'
        ]);
    }

    /**
     * Feature test delete.
     */
    public function testDelete()
    {
        $previousCustDetail = PreviousCustDetail::factory()->create();
        $previousCustDetail->delete();

        $this->assertDatabaseMissing('previous_cust_details', [
            'id' => $previousCustDetail->id
        ]);
    }
}
