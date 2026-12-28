<?php

namespace Tests\Feature;

use Illuminate\Support\Facades\Validator;
use Tests\TestCase;

class PortugueseValidationTest extends TestCase
{
    public function test_trip_departure_validation_is_in_portuguese(): void
    {
        app()->setLocale('pt_BR');

        $validator = Validator::make(
            ['departure_at' => '2020-01-01 10:00'],
            ['departure_at' => ['after_or_equal:2026-01-01 00:00']]
        );

        $this->assertSame(
            'O campo data e horário de saída deve ser igual ou posterior a 2026-01-01 00:00.',
            $validator->errors()->first('departure_at')
        );
    }
}
