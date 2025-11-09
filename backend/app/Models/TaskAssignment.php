<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Task;
use App\Models\User;

class TaskAssignment extends Model
{
    protected $fillable = [
        'task_id',
        'worker_id',
        'assigned_at'
    ];

    public function task()
    {
        return $this->belongsTo(Task::class);
    }

    public function worker()
    {
        return $this->belongsTo(User::class, 'worker_id');
    }
}
