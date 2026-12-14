<?php

declare(strict_types=1);

namespace App\Dominio\Financeiro\DTOS;

final readonly class VisaoFinanceira
{
    /**
     * @param  list<array{id: string, label: string}>  $meses
     * @param  list<array{id: string, label: string, amount: float, variationPercent: int, tone: string}>  $indicadores
     * @param  list<array{month: int, revenue: float, expense: float}>  $barras
     * @param  array{revenue: float, expense: float, balance: float}  $resumo
     * @param  list<array{id: string, studentName: string, initials: string, dueDate: string, amount: float, method: string, methodLabel: string, status: string, statusLabel: string}>  $mensalidades
     */
    public function __construct(
        public string $monthId,
        public array $months,
        public array $kpis,
        public array $bars,
        public array $summary,
        public array $tuitions,
    ) {}

    /** @return array<string, mixed> */
    public function toArray(): array
    {
        return [
            'monthId' => $this->monthId,
            'months' => $this->months,
            'kpis' => $this->kpis,
            'bars' => $this->bars,
            'summary' => $this->summary,
            'tuitions' => $this->tuitions,
        ];
    }
}
