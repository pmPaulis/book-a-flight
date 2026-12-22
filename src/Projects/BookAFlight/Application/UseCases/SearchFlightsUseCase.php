<?php

declare(strict_types=1);

namespace ProcessMaker\Package\BookAFlight\Projects\BookAFlight\Application\UseCases;

use ProcessMaker\Package\BookAFlight\Projects\BookAFlight\Domain\Ports\FlightInventoryPort;

/**
 * Searches one-way flight inventory and updates process data for the Flights Found gateway.
 */
final class SearchFlightsUseCase
{
    public function __construct(private readonly FlightInventoryPort $inventory)
    {
    }

    /**
     * @param array<string, mixed> $data
     *
     * @return array<string, mixed>
     */
    public function execute(array $data): array
    {
        $origin = strtoupper(trim((string) ($data['origin'] ?? '')));
        $destination = strtoupper(trim((string) ($data['destination'] ?? '')));
        $departureDate = trim((string) ($data['departureDate'] ?? ''));
        $cabinClass = strtolower(trim((string) ($data['cabinClass'] ?? 'economy')));
        $passengerCount = max(1, (int) ($data['passengerCount'] ?? 1));

        $results = $this->inventory->searchFlights(
            $origin,
            $destination,
            $departureDate,
            $cabinClass,
            $passengerCount
        );

        $data['origin'] = $origin;
        $data['destination'] = $destination;
        $data['departureDate'] = $departureDate;
        $data['cabinClass'] = $cabinClass;
        $data['passengerCount'] = $passengerCount;
        $data['searchResults'] = $results;
        $data['hasResults'] = count($results) > 0;
        $data['searchAttempted'] = true;

        return $data;
    }
}
