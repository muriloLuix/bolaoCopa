<?php

namespace Tests\Unit;

use App\Services\FootballdataService;
use PHPUnit\Framework\Attributes\DataProvider;
use ReflectionMethod;
use Tests\TestCase;

class FootballdataTeamMatchingTest extends TestCase
{
    #[DataProvider('teamNamePairsProvider')]
    public function test_normalize_team_name_matches_bolao_and_api(string $bolaoName, string $apiName): void
    {
        $service = new FootballdataService;
        $normalize = new ReflectionMethod(FootballdataService::class, 'normalizeTeamName');
        $normalize->setAccessible(true);

        $this->assertSame(
            $normalize->invoke($service, $bolaoName),
            $normalize->invoke($service, $apiName),
            "Nomes do bolão ({$bolaoName}) e da API ({$apiName}) devem normalizar igual para o sync."
        );
    }

    public static function teamNamePairsProvider(): array
    {
        return [
            'cabo verde islands' => ['Cabo Verde', 'Cape Verde Islands'],
            'cape verde' => ['Cabo Verde', 'Cape Verde'],
            'colombia' => ['Colômbia', 'Colombia'],
            'gana' => ['Gana', 'Ghana'],
            'argentina' => ['Argentina', 'Argentina'],
        ];
    }
}
