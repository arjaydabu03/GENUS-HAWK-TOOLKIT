<?php

namespace App\Filters;

use Essa\APIToolKit\Filters\QueryFilters;

class ApproverSetupFilters extends QueryFilters
{
    protected array $allowedFilters = [];

    protected array $columnSearch = [
        "charging_code",
        "charging_name",
        "company_code",
        "company_name",
        "business_unit_code",
        "business_unit_name",
        "department_code",
        "department_name",
        "department_unit_code",
        "department_unit_name",
        "sub_unit_code",
        "sub_unit_name",
        "location_code",
        "location_name",
    ];
}
