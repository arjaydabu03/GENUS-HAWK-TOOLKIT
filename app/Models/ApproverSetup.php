<?php

namespace App\Models;

use App\Filters\ApproverSetupFilters;
use Essa\APIToolKit\Filters\Filterable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class ApproverSetup extends Model
{
    use Filterable, HasFactory, SoftDeletes;

    protected string $default_filters = ApproverSetupFilters::class;

    protected $table = "approver_setup";

    protected $fillable = [
        "charging_id",
        "charging_code",
        "charging_name",

        "company_id",
        "company_code",
        "company_name",

        "business_unit_id",
        "business_unit_code",
        "business_unit_name",

        "department_id",
        "department_code",
        "department_name",

        "department_unit_id",
        "department_unit_code",
        "department_unit_name",

        "sub_unit_id",
        "sub_unit_code",
        "sub_unit_name",

        "location_id",
        "location_code",
        "location_name",
    ];

    public function approver()
    {
        return $this->hasMany(ApproverTag::class, "charging_id", "charging_id");
    }
}
