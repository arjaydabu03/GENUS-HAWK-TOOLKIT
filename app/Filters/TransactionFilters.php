<?php

namespace App\Filters;

use Carbon\Carbon;
use Essa\APIToolKit\Filters\QueryFilters;

class TransactionFilters extends QueryFilters
{
    protected array $allowedFilters = ["date_needed"];

    protected array $columnSearch = [
        "date_ordered",
        "date_needed",
        "date_approved",
        "date_served",
        "charging_id",
        "charging_code",
        "charging_name",
        "requestor_id",
        "requestor_name",
        "approver_id",
        "approver_name",
    ];

    public function status($status)
    {
        $date_today = Carbon::now()
            ->timeZone("Asia/Manila")
            ->format("Y-m-d H:i");
        $user_id = Auth()->user()->id;

        $this->builder
            ->when($status === "pending", function ($query) use ($user_id) {
                $query
                    ->whereNull("date_approved")
                    ->where("requestor_id", $user_id)
                    ->where("status", "PENDING");
            })
            ->when($status === "approved", function ($query) use ($user_id) {
                $query
                    ->whereNotNull("date_approved")
                    ->where("requestor_id", $user_id);
            })
            ->when($status === "reject", function ($query) use ($user_id) {
                $query
                    ->where("requestor_id", $user_id)
                    ->where("status", "REJECT");
            })
            ->when($status === "return", function ($query) use ($user_id) {
                $query
                    ->where("requestor_id", $user_id)
                    ->where("status", "RETURN");
            })
            ->when($status === "all", function ($query) use ($user_id) {
                $query->where("requestor_id", $user_id)->withTrashed();
            })
            ->when($status === "today", function ($query) use (
                $date_today,
                $user_id
            ) {
                $query->whereDate("date_needed", $date_today);
            });
    }

    public function date_from($date_from)
    {
        $this->builder->whereDate("date_needed", ">=", $date_from);
    }

    public function date_to($date_to)
    {
        $this->builder->whereDate("date_needed", "<=", $date_to);
    }
}
