<?php

namespace Tests\Unit;

use App\Weather;
use Illuminate\Cache\Repository;
use Illuminate\Support\Facades\Cache;
use PHPUnit\Framework\TestCase;

class ExampleTest extends TestCase
{
    /**
     * Pour eviter que les mock passe de test de test
     * @return void
     */
    public function tearDown(): void
    {
        parent::tearDown();
        Cache::clearResolvedInstances();
    }

    /**
     * A basic test example.
     */
    public function test_that_true_is_true(): void
    {
        $mock = \Mockery::mock(Repository::class);
        $mock->shouldReceive('get')
            ->with('weather')
            ->once()
            ->andReturn(null);

        // Cache::shouldReceive('get') -- shouldReceive - Permet de mocker une facade, vérifie s'il n'a pas été crée et crée le mock
        //    ->with('weather') -- Avec le params weather
        //    ->once() -- Une fois
        //    ->andReturn(null); -- Je retourne

        $weather = new Weather('demo', $mock);
        // $this->assertFalse(); -- Attend false
        $this->assertTrue($weather->isSunnyTomorrow());
    }

    public function test_that_true_is_false(): void
    {
        $mock = \Mockery::mock(Repository::class);
        $mock->shouldReceive('get')
            ->with('weather')
            ->once()
            ->andReturn(null);

        $weather = new Weather('demo', $mock);
        // $this->assertFalse(); -- Attend false
        $this->assertFalse($weather->isSunnyTomorrow());
    }
}
