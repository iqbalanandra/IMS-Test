<?php

namespace Tests\Feature;

use Tests\TestCase;

class InstallmentCalculatorTest extends TestCase
{
    public function test_calculator_page_renders(): void
    {
        $response = $this->get('/');

        $response->assertStatus(200);
        $response->assertSee('Kalkulator Angsuran Kredit');
    }

    public function test_pak_sugus_case_study_calculation_in_percent(): void
    {
        $response = $this->followingRedirects()->post('/calculate', [
            'otr' => 240000000,
            'dp_type' => 'percent',
            'dp_value' => 20,
            'tenor' => 18,
        ]);

        $response->assertStatus(200);
        $response->assertSee('Rincian Angsuran Kredit');
        $response->assertSee('Rp 12.160.000');
        $response->assertSee('Rp 48.000.000');
        $response->assertSee('Rp 192.000.000');
        $response->assertSee('14%');
    }

    public function test_nominal_dp_mode_calculates_correctly(): void
    {
        $response = $this->post('/calculate', [
            'otr' => 240000000,
            'dp_type' => 'nominal',
            'dp_value' => 48000000,
            'tenor' => 18,
        ]);

        $response->assertRedirect('/');
        $response->assertSessionHas('result', function (array $result): bool {
            return (int) $result['pokok_utang'] === 192000000
                && (int) $result['angsuran_per_bulan'] === 12160000;
        });
    }

    public function test_interest_brackets_for_12_months_and_above_24_months(): void
    {
        $shortTenor = $this->post('/calculate', [
            'otr' => 120000000,
            'dp_type' => 'nominal',
            'dp_value' => 20000000,
            'tenor' => 12,
        ]);

        $shortTenor->assertSessionHasNoErrors();
        $shortTenor->assertSessionHas('result', function (array $result): bool {
            // Pokok utang = 100.000.000, bunga 12% = 12.000.000, total = 112.000.000 / 12
            return (float) $result['bunga_percent'] === 12.0
                && abs($result['angsuran_per_bulan'] - (112000000 / 12)) < 0.01;
        });

        $longTenor = $this->post('/calculate', [
            'otr' => 120000000,
            'dp_type' => 'nominal',
            'dp_value' => 20000000,
            'tenor' => 36,
        ]);

        $longTenor->assertSessionHas('result', function (array $result): bool {
            // Pokok utang = 100.000.000, bunga 16.5% = 16.500.000, total = 116.500.000 / 36
            return $result['bunga_percent'] === 16.5
                && abs($result['angsuran_per_bulan'] - (116500000 / 36)) < 0.01;
        });
    }

    public function test_validation_rejects_invalid_dp_and_tenor(): void
    {
        $response = $this->post('/calculate', [
            'otr' => 240000000,
            'dp_type' => 'percent',
            'dp_value' => 100,
            'tenor' => 0,
        ]);

        $response->assertSessionHasErrors(['dp_value', 'tenor']);
    }
}
