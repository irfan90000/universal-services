<?php

namespace Tests\Feature\Factory;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;

class UserTest extends TestCase
{
    /**
     * Feature test create.
     */
    public function testCreate()
    {
        $user = User::factory()->create();

        $this->assertDatabaseHas('users', [
            'id' => $user->id
        ]);
    }

    /**
     * Feature test update.
     */
    public function testUpdate()
    {
        $user = User::factory()->create();
        $user->update([
            'name' => 'John smaith'
        ]);

        $this->assertDatabaseHas('users', [
            'id' => $user->id,
            'name' => 'John smaith'
        ]);
    }

    /**
     * Feature test delete.
     */
    public function testDelete()
    {
        $user = User::factory()->create();
        $user->delete();

        $this->assertDatabaseMissing('users', [
            'id' => $user->id
        ]);
    }
}
