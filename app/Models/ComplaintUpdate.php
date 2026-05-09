<?php

namespace App\Models;

// app/Models/ComplaintUpdate.php

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ComplaintUpdate extends Model
{
    use HasFactory;

    protected $connection = 'complaints';
    protected $table = 'complaint_updates';

    protected $fillable = [
        'complaint_id',
        'updated_by_name',
        'updated_by_role',
        'status_from',
        'status_to',
        'comment',
    ];

    public function complaint()
    {
        return $this->belongsTo(Complaint::class, 'complaint_id');
    }
}
