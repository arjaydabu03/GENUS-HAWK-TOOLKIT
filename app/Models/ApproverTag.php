<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class ApproverTag extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = "approver_tag_setup";

    protected $fillable = [
        "set_up_id",
        "approver_id",
        "approver_name",
        "charging_id",
        "charging_code",
        "charging_name",
    ];

    // protected $hidden = ["charging_id", "charging_code", "charging_name"];
}
