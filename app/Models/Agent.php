<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Agent extends Model
{
    use HasFactory;

    // 👇 Table name (if not the default 'agents')
    protected $table = 'agents';

    // 👇 Primary key (if not 'id')
    protected $primaryKey = 'id_agent';

    // 👇 Allow mass assignment for these columns
    protected $fillable = [
        'id_login',           // agent's login ID
        'name',               // full name
        'email',              // contact email
        'phone',              // phone number
        'performance_score',  // ranking or performance metric
        'total_sales',        // optional, if tracking sales
    ];

    // 👇 If you don’t use timestamps (created_at/updated_at), set false
    public $timestamps = true;

    // 👇 Example of computed property (optional)
    public function performanceLabel()
    {
        if ($this->performance_score >= 90) {
            return '⭐ Top Performer';
        } elseif ($this->performance_score >= 75) {
            return '🔥 Excellent';
        } elseif ($this->performance_score >= 60) {
            return '👍 Good';
        } else {
            return '📈 Improving';
        }
    }
    public function user()
{
    return $this->belongsTo(User::class, 'user_id', 'id');
}

}
