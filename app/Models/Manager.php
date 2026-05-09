<?php

namespace App\Models;

// app/Models/Manager.php

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class Manager extends Authenticatable
{
    use HasFactory, Notifiable;

    // Uses 'mysql' (cms_auth) connection
    protected $connection = 'mysql';
    protected $table = 'managers';

    protected $fillable = [
        'name',
        'email',
        'phone',
        'department',
        'password',
        'role',
        'status',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected $casts = [
        'password' => 'hashed',
    ];

    public function isManager(): bool
    {
        return $this->role === 'manager';
    }

    public function isCoManager(): bool
    {
        return $this->role === 'co_manager';
    }

    /**
     * Get complaints assigned to this manager (cross-DB query).
     */
    public function assignedComplaints()
    {
        return Complaint::on('complaints')->where('assigned_manager_id', $this->id);
    }
}
