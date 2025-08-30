<?php

namespace Tests\Feature\Factory;

use App\Models\Pin;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;

class PinTest extends TestCase
{
    /**
     * Feature test create.
     */
    public function testCreate()
    {
        $pin = Pin::factory()->create();

        $this->assertDatabaseHas('pins', [
            'id' => $pin->id
        ]);
    }

    /**
     * Feature test update.
     */
    public function testUpdate()
    {
        $pin = Pin::factory()->create();
        $pin->update([
            'pin' => 'test pin'
        ]);

        $this->assertDatabaseHas('pins', [
            'id' => $pin->id,
            'pin' => 'test pin'
        ]);
    }

    /**
     * Feature test delete.
     */
    public function testDelete()
    {
        $pin = Pin::factory()->create();
        $pin->delete();

        $this->assertDatabaseMissing('pins', [
            'id' => $pin->id
        ]);
    }
}
