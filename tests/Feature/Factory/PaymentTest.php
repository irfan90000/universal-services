<?php

namespace Tests\Feature\Factory;

use App\Models\Payment;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;

class PaymentTest extends TestCase
{
    /**
     * Feature test Create.
     */
    public function testCreate()
    {
        $payment = Payment::factory()->create();

        $this->assertDatabaseHas('payments', [
            'id' => $payment->id,
        ]);
    }

    /**
     * Feature test update.
     */
    public function testUpdate()
    {
        $payment = Payment::factory()->create();
        $payment->update([
            'amount' => '120'
        ]);

        $this->assertDatabaseHas('payments', [
            'id' => $payment->id,
            'amount' => '120'
        ]);
    }

    /**
     * Feature test delete.
     */
    public function testDelete()
    {
        $payment = Payment::factory()->create();
        $payment->delete();

        $this->assertDatabaseMissing('payments', [
            'id' => $payment->id
        ]);
    }
}
