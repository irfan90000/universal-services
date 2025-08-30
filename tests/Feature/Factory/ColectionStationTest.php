<?php

namespace Tests\Feature\Factory;

use App\Models\CollectionStation;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;

class ColectionStationTest extends TestCase
{
    /**
     * Feature test create.
     */
    public function testCreate()
    {
        $collectionStation = CollectionStation::factory()->create();

        $this->assertDatabaseHas('collection_stations', [
            'id' => $collectionStation->id
        ]);
    }

    /**
     * Feature test update.
     */
    public function testUpdate()
    {
        $collectionStation = CollectionStation::factory()->create();
        $collectionStation->update([
            'station' => 'New york'
        ]);

        $this->assertDatabaseHas('collection_stations', [
            'id' => $collectionStation->id,
            'station' => 'New york'
        ]);
    }

    /**
     * Feature test delete.
     */
    public function testDelete()
    {
        $collectionStation = CollectionStation::factory()->create();
        $collectionStation->delete();

        $this->assertDatabaseMissing('collection_stations', [
            'id' => $collectionStation->id,
        ]);
    }
}
