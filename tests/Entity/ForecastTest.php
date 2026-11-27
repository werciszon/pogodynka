<?php

namespace App\Tests\Entity;

use App\Entity\Forecast;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

class ForecastTest extends TestCase
{
    public static function dataGetFahrenheit(): array
    {
        return [
            ['0', '32'],
            ['-100', '-148'],
            ['100', '212'],
            ['1', '33.8'],
            ['14', '57.2'],
            ['-16', '3.2'],
            ['25', '77'],
            ['31', '87.8'],
            ['93', '199.4'],
            ['18', '64.4']
        ];
    }

    #[DataProvider('dataGetFahrenheit')]
    public function testGetFahrenheit(string $celsius, string $expectedFahrenheit): void
    {
        $forecast = new Forecast();
        $forecast->setTemperature($celsius);
        $this->assertEqualsWithDelta($expectedFahrenheit, $forecast->getFahrenheit(), 0.0001);
    }
}
