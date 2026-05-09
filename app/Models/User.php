<?php

namespace App\Models;

// app/Models/User.php

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    // Uses the default 'mysql' (cms_auth) connection
    protected $connection = 'mysql';
    protected $table = 'users';

    protected $fillable = [
        'name',
        'email',
        'phone',
        'address',
        'password',
        'status',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected $casts = [
        'email_verified_at' => 'datetime',
        'password' => 'hashed',
    ];

    /**
     * Get complaints submitted by this user.
     * NOTE: Cross-DB relationship — loads from complaints DB using user_id.
     */
    public function complaints()
    {
        return Complaint::on('complaints')->where('user_id', $this->id);
    }
}
