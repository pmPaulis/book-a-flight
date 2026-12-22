<?php

declare(strict_types=1);

namespace ProcessMaker\Package\BookAFlight\Projects\BookAFlight\Domain\Ports;

/**
 * Outbound port for querying one-way flight inventory.
 */
interface FlightInventoryPort
{
    /**
     * @return array<int, array<string, mixed>>
     */
    public function searchFlights(
        string $origin,
        string $destination,
        string $departureDate,
        string $cabinClass,
        int $passengerCount
    ): array;
}
