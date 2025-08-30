<?php

namespace Tests\Feature\Factory;

use App\Models\Cheque;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;

class ChequeTest extends TestCase
{
    /**
     * Feature test cheque.
     */
    public function testCreate()
    {
        $cheque = Cheque::factory()->create();

        $this->assertDatabaseHas('cheques', [
            'id' => $cheque->id,
        ]);
    }

    /**
     * Feature test update.
     */
    public function testUpdate()
    {
        $cheque = Cheque::factory()->create();
        $cheque->update([
            'bank_name' => 'MCB',
        ]);

        $this->assertDatabaseHas('cheques', [
            'id' => $cheque->id,
            'bank_name' => 'MCB',
        ]);
    }

    /**
     * Feature test delete.
     */
    public function testDelete()
    {
        $cheque = Cheque::factory()->create();
        $cheque->delete();

        $this->assertDatabaseMissing('cheques', [
            'id' => $cheque->id
        ]);
    }
}
