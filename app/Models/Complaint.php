<?php

namespace App\Models;

// app/Models/Complaint.php

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Complaint extends Model
{
    use HasFactory, SoftDeletes;

    // Uses the 'complaints' (cms_complaints) connection
    protected $connection = 'complaints';
    protected $table = 'complaints';

    protected $fillable = [
        'complaint_number',
        'user_id',
        'user_name',
        'user_email',
        'user_phone',
        'title',
        'description',
        'category',
        'priority',
        'status',
        'assigned_manager_id',
        'assigned_manager_name',
        'assigned_at',
        'resolution_notes',
        'resolved_at',
        'attachments',
    ];

    protected $casts = [
        'attachments' => 'array',
        'assigned_at' => 'datetime',
        'resolved_at' => 'datetime',
    ];

    // ─── Relationships ───────────────────────────────────────────────────────

    public function updates()
    {
        return $this->hasMany(ComplaintUpdate::class, 'complaint_id');
    }

    // ─── Scopes ──────────────────────────────────────────────────────────────

    public function scopePending($query)
    {
        return $query->where('status', 'pending');
    }

    public function scopeResolved($query)
    {
        return $query->where('status', 'resolved');
    }

    public function scopeOpen($query)
    {
        return $query->where('status', 'open');
    }

    public function scopeInProgress($query)
    {
        return $query->where('status', 'in_progress');
    }

    public function scopeByPriority($query, $priority)
    {
        return $query->where('priority', $priority);
    }

    public function scopeForManager($query, $managerId)
    {
        return $query->where('assigned_manager_id', $managerId);
    }

    // ─── Helpers ─────────────────────────────────────────────────────────────

    public static function generateComplaintNumber(): string
    {
        $year = date('Y');
        $last = static::whereYear('created_at', $year)->count();
        return 'CMS-' . $year . '-' . str_pad($last + 1, 5, '0', STR_PAD_LEFT);
    }

    public function getStatusBadgeClass(): string
    {
        return match($this->status) {
            'pending'     => 'badge-warning',
            'open'        => 'badge-info',
            'in_progress' => 'badge-primary',
            'resolved'    => 'badge-success',
            'closed'      => 'badge-secondary',
            'rejected'    => 'badge-danger',
            default       => 'badge-secondary',
        };
    }

    public function getPriorityBadgeClass(): string
    {
        return match($this->priority) {
            'low'      => 'badge-success',
            'medium'   => 'badge-info',
            'high'     => 'badge-warning',
            'critical' => 'badge-danger',
            default    => 'badge-secondary',
        };
    }

    public function isResolved(): bool
    {
        return in_array($this->status, ['resolved', 'closed']);
    }
}
