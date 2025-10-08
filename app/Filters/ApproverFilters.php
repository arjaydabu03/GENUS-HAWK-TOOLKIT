<?php

namespace App\Filters;

use Essa\APIToolKit\Filters\QueryFilters;

class ApproverFilters extends QueryFilters
{
    protected array $allowedFilters = [];

    protected array $columnSearch = [];

    public function status($status)
    {
        $user_id = Auth()->user()->id;
        $this->builder
            ->when($status === "pending", function ($query) use ($user_id) {
                $query->whereNull("date_approved")->where("status", "PENDING");
            })
            ->when($status === "approved", function ($query) use ($user_id) {
                $query
                    ->whereNotNull("date_approved")
                    ->where("approver_id", $user_id);
            })
            ->when($status === "return", function ($query) {
                $query->where("status", "RETURN")->whereNull("date_approved");
            })
            ->when($status === "cancelled", function ($query) {
                $query
                    ->where("status", "CANCELLED")
                    ->whereNull("date_approved")
                    ->withTrashed();
            })
            ->when($status === "reject", function ($query) {
                $query->where("status", "REJECT")->whereNull("date_approved");
            });
        // ->when($status === "all", function ($query) {
        //     $query->withTrashed();
        // });
    }
}
