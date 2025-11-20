<?php

namespace App\Traits;

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Request;

trait ActivityLogTrait
{
    public function recordActivity(string $event, $changes = null)
    {
        DB::table('activity_logs')->insert([
            'user_id'     => Auth::id(),
            'action'      => $event,
            'model_type'  => get_class($this),
            'model_id'    => $this->id,
            'data'     => $changes ? json_encode($changes) : null,
            'ip_address'  => Request::ip(),
            'user_agent'  => Request::header('User-Agent'),
            'created_at'  => now(),
        ]);
    }
}
