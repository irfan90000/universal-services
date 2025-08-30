<?php

namespace Tests\Feature\Factory;

use App\Models\MoneyTransfer;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;

class MoneyTransferTest extends TestCase
{
    /**
     * Feature test create.
     */
    public function testCreate()
    {
        $moneyTransfer = MoneyTransfer::factory()->create();

        $this->assertDatabaseHas('money_transfers', [
            'id' => $moneyTransfer->id,
        ]);
    }

    /**
     * Feature test update.
     */
    public function testUpdate()
    {
        $moneyTransfer = MoneyTransfer::factory()->create();
        $moneyTransfer->update([
            'first_name' => 'John smith'
        ]);

        $this->assertDatabaseHas('money_transfers', [
            'id' => $moneyTransfer->id,
            'first_name' => 'John smith'
        ]);
    }

    /**
     * Feature test delete.
     */
    public function testDelete()
    {
        $moneyTransfer = MoneyTransfer::factory()->create();
        $moneyTransfer->delete();

        $this->assertDatabaseMissing('money_transfers', [
            'id' => $moneyTransfer->id
        ]);
    }
}
