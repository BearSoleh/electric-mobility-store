<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;

#[Fillable(['showroom', 'first', 'last', 'email', 'subject', 'message'])]
class Enquiry extends Model
{
    public const STATUSES = ['new', 'read', 'resolved'];
}
