<?php

namespace App\Filters;

use Essa\APIToolKit\Filters\QueryFilters;

class KeywordFilters extends QueryFilters
{
    protected array $allowedFilters = [];

    protected array $columnSearch = ["code", "name"];
}
