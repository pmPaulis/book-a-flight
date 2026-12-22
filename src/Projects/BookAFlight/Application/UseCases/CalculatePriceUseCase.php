<?php

declare(strict_types=1);

namespace ProcessMaker\Package\BookAFlight\Projects\BookAFlight\Application\UseCases;

/**
 * Calculates total booking price (base fare x passengers + taxes + service fee).
 */
final class CalculatePriceUseCase
{
    private const TAX_RATE = 0.12;

    private const SERVICE_FEE_PER_PASSENGER = 15.0;

    /**
     * @param array<string, mixed> $data
     *
     * @return array<string, mixed>
     */
    public function execute(array $data): array
    {
        $selectedFlight = is_array($data['selectedFlight'] ?? null) ? $data['selectedFlight'] : [];
        $passengers = is_array($data['passengers'] ?? null) ? $data['passengers'] : [];
        $passengerCount = count($passengers) > 0
            ? count($passengers)
            : max(1, (int) ($data['passengerCount'] ?? 1));

        $baseFare = round((float) ($selectedFlight['baseFare'] ?? 0.0), 2);
        $currency = (string) ($selectedFlight['currency'] ?? 'USD');

        $subtotal = round($baseFare * $passengerCount, 2);
        $taxes = round($subtotal * self::TAX_RATE, 2);
        $serviceFee = round(self::SERVICE_FEE_PER_PASSENGER * $passengerCount, 2);
        $total = round($subtotal + $taxes + $serviceFee, 2);

        $data['pricing'] = [
            'baseFarePerPassenger' => $baseFare,
            'passengerCount' => $passengerCount,
            'subtotal' => $subtotal,
            'taxes' => $taxes,
            'serviceFee' => $serviceFee,
            'total' => $total,
            'currency' => $currency,
        ];

        return $data;
    }
}
