<?php

namespace App\Filters;

use Essa\APIToolKit\Filters\QueryFilters;

class BusinessUnitFilters extends QueryFilters
{
    protected array $allowedFilters = [];

    protected array $columnSearch = [];

    // public function status($status)
    // {
    //     $this->builder->when($status === "active", function ($query) {
    //         $query->whereHas("company");
    //     });
    // }
}
