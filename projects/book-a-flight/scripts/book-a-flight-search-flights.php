<?php

declare(strict_types=1);

use ProcessMaker\Package\BookAFlight\Projects\BookAFlight\Application\UseCases\SearchFlightsUseCase;
use ProcessMaker\Package\BookAFlight\Projects\BookAFlight\Infrastructure\Persistence\CollectionFlightInventoryAdapter;

$inventory = isset($flightInventoryPort)
    ? $flightInventoryPort
    : new CollectionFlightInventoryAdapter();

$useCase = new SearchFlightsUseCase($inventory);

return $useCase->execute(is_array($data ?? null) ? $data : []);
