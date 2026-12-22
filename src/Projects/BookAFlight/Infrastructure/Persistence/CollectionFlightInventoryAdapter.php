<?php

declare(strict_types=1);

namespace ProcessMaker\Package\BookAFlight\Projects\BookAFlight\Infrastructure\Persistence;

use ProcessMaker\Package\BookAFlight\Projects\BookAFlight\Domain\Ports\FlightInventoryPort;

/**
 * Reads flight inventory from a ProcessMaker Collection API or the local seeded JSON fallback.
 */
final class CollectionFlightInventoryAdapter implements FlightInventoryPort
{
    private string $seedFilePath;

    public function __construct(?string $seedFilePath = null)
    {
        $this->seedFilePath = $seedFilePath
            ?? dirname(__DIR__, 5) . '/projects/book-a-flight/collections/flights-inventory.json';
    }

    /**
     * @return array<int, array<string, mixed>>
     */
    public function searchFlights(
        string $origin,
        string $destination,
        string $departureDate,
        string $cabinClass,
        int $passengerCount
    ): array {
        $records = $this->loadRecords();
        $normalizedOrigin = strtoupper(trim($origin));
        $normalizedDestination = strtoupper(trim($destination));
        $normalizedDate = trim($departureDate);
        $normalizedCabin = strtolower(trim($cabinClass));

        $matches = [];
        foreach ($records as $record) {
            if ($this->matchesCriteria($record, $normalizedOrigin, $normalizedDestination, $normalizedDate, $normalizedCabin, $passengerCount)) {
                $matches[] = $record;
            }
        }

        usort(
            $matches,
            static fn (array $a, array $b): int => ((float) ($a['baseFare'] ?? 0)) <=> ((float) ($b['baseFare'] ?? 0))
        );

        return $matches;
    }

    /**
     * @return array<int, array<string, mixed>>
     */
    private function loadRecords(): array
    {
        if (!is_file($this->seedFilePath)) {
            return [];
        }

        $raw = file_get_contents($this->seedFilePath);
        if ($raw === false) {
            return [];
        }

        $decoded = json_decode($raw, true);
        if (!is_array($decoded) || !isset($decoded['records']) || !is_array($decoded['records'])) {
            return [];
        }

        return array_values(array_filter($decoded['records'], 'is_array'));
    }

    /**
     * @param array<string, mixed> $record
     */
    private function matchesCriteria(
        array $record,
        string $origin,
        string $destination,
        string $departureDate,
        string $cabinClass,
        int $passengerCount
    ): bool {
        $recordOrigin = strtoupper((string) ($record['origin'] ?? ''));
        $recordDestination = strtoupper((string) ($record['destination'] ?? ''));
        $recordDate = (string) ($record['departureDate'] ?? '');
        $recordCabin = strtolower((string) ($record['cabinClass'] ?? ''));
        $seats = (int) ($record['seatsAvailable'] ?? 0);

        $routeMatches = ($origin === '' || $recordOrigin === $origin)
            && ($destination === '' || $recordDestination === $destination);
        $dateMatches = $departureDate === '' || $recordDate === $departureDate;
        $cabinMatches = $cabinClass === '' || $recordCabin === $cabinClass;

        return $routeMatches && $dateMatches && $cabinMatches && $seats >= $passengerCount;
    }
}
