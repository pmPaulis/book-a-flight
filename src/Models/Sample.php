<?php

namespace ProcessMaker\Package\BookAFlight\Models;

use ProcessMaker\Models\ProcessMakerModel;

class Sample extends ProcessMakerModel
{
    protected $table = 'sample_book_a_flight';

    protected $fillable = [
        'id', 'name', 'status',
    ];
}
