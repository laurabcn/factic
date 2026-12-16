<?php

declare(strict_types=1);

use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;

final class RepartirTest extends TestCase
{
    #[Test]
    public function reparteix_exactament_quan_no_sobra_res(): void
    {
        $this->assertSame(
            ['A' => 5, 'B' => 3, 'C' => 2],
            repartir(10, ['A' => 0.5, 'B' => 0.3, 'C' => 0.2])
        );
    }

    #[Test]
    public function un_sol_client_s_ho_queda_tot(): void
    {
        $this->assertSame(['A' => 10], repartir(10, ['A' => 0.5]));
    }

    #[Test]
    public function la_unitat_que_sobra_va_al_primer_en_cas_d_empat(): void
    {
        // la trampa de l'entrevista: 3 + 3 + 3 = 9, en sobra 1
        $this->assertSame(
            ['A' => 4, 'B' => 3, 'C' => 3],
            repartir(10, ['A' => 0.33, 'B' => 0.33, 'C' => 0.33])
        );
    }

    #[Test]
    public function la_sobra_va_al_client_amb_la_part_decimal_mes_gran(): void
    {
        // A = 7*0.15 = 1.05, B = 7*0.55 = 3.85, C = 7*0.30 = 2.10
        // 1 + 3 + 2 = 6, sobra 1 -> va a B, que té el decimal més gran (0.85)
        $this->assertSame(
            ['A' => 1, 'B' => 4, 'C' => 2],
            repartir(7, ['A' => 0.15, 'B' => 0.55, 'C' => 0.30])
        );
    }

    #[Test]
    public function normalitza_els_pesos_que_no_sumen_1(): void
    {
        // pesos 2 i 1 equivalen a 0.666 i 0.333
        $this->assertSame(['A' => 6, 'B' => 3], repartir(9, ['A' => 2, 'B' => 1]));
    }

    #[Test]
    public function total_zero_dona_zero_a_tothom(): void
    {
        $this->assertSame(['A' => 0, 'B' => 0], repartir(0, ['A' => 0.5, 'B' => 0.5]));
    }

    #[Test]
    public function sense_clients_retorna_array_buit(): void
    {
        $this->assertSame([], repartir(10, []));
    }

    #[Test]
    public function un_client_amb_pes_zero_no_rep_res(): void
    {
        $this->assertSame(['A' => 10, 'B' => 0], repartir(10, ['A' => 1.0, 'B' => 0.0]));
    }

    #[Test]
    public function pesos_que_sumen_zero_llancen_excepcio(): void
    {
        $this->expectException(InvalidArgumentException::class);

        repartir(10, ['A' => 0.0, 'B' => 0.0, 'C' => 0.0]);
    }

    /** La suma sempre ha de quadrar amb el total, sigui quin sigui el cas. */
    #[Test]
    #[DataProvider('casos')]
    public function la_suma_sempre_quadra(int $total, array $pesos): void
    {
        $resultat = repartir($total, $pesos);

        $this->assertSame($total, array_sum($resultat));
        $this->assertSame(array_keys($pesos), array_keys($resultat));
        foreach ($resultat as $unitats) {
            $this->assertGreaterThanOrEqual(0, $unitats);
        }
    }

    public static function casos(): array
    {
        return [
            'tres iguals'           => [10, ['A' => 0.33, 'B' => 0.33, 'C' => 0.33]],
            'un client amb pes zero' => [10, ['A' => 1.0, 'B' => 0.0]],
            'set clients'           => [100, array_fill_keys(range('A', 'G'), 1 / 7)],
            'total petit'           => [1, ['A' => 0.4, 'B' => 0.35, 'C' => 0.25]],
            'molts productes'       => [30000, ['A' => 0.123, 'B' => 0.456, 'C' => 0.421]],
            'pesos molt desiguals'  => [3, ['A' => 0.98, 'B' => 0.01, 'C' => 0.01]],
        ];
    }
}
