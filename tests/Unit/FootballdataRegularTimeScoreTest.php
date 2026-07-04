<?php

namespace Tests\Unit;

use App\Services\FootballdataService;
use PHPUnit\Framework\Attributes\DataProvider;
use ReflectionMethod;
use Tests\TestCase;

class FootballdataRegularTimeScoreTest extends TestCase
{
    #[DataProvider('regularTimeGoalProvider')]
    public function test_is_regular_time_goal(int $minute, ?int $extra, bool $expected): void
    {
        $service = new FootballdataService;
        $method = new ReflectionMethod(FootballdataService::class, 'isRegularTimeGoal');
        $method->setAccessible(true);

        $event = ['minute' => $minute];
        if ($extra !== null) {
            $event['extra_minute'] = $extra;
        }

        $this->assertSame($expected, $method->invoke($service, $event));
    }

    public static function regularTimeGoalProvider(): array
    {
        return [
            'gol no 1º tempo' => [29, null, true],
            'gol no 2º tempo' => [59, null, true],
            'acréscimo do 2º tempo' => [90, 3, true],
            'prorrogação' => [93, null, false],
            'prorrogação 2' => [111, null, false],
        ];
    }

    public function test_own_goal_event_is_detected(): void
    {
        $service = new FootballdataService;
        $method = new ReflectionMethod(FootballdataService::class, 'isOwnGoalEvent');
        $method->setAccessible(true);

        $this->assertTrue($method->invoke($service, ['detail' => 'Own Goal']));
        $this->assertFalse($method->invoke($service, ['detail' => 'Header']));
    }
}
