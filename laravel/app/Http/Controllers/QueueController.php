<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Queue;

class QueueController extends Controller
{
    public function next()
    {
        $current = Queue::where('status', 'calling')->first();
        if ($current) {
            $current->update(['status' => 'done']);
        }

        $next = Queue::where('status', 'waiting')->orderBy('number')->first();
        if ($next) {
            $next->update(['status' => 'calling']);
        }
        return redirect('/admin');
    }

    public function prev()
    {
        $current = Queue::where('status', 'calling')->first();

        if ($current) {
            $prev = Queue::where('number', '<', $current->number)
                         ->orderBy('number', 'desc')
                         ->first();

            if ($prev) {
                $current->update(['status' => 'waiting']);

                $prev->update(['status' => 'calling']);
            }
        }

        return redirect('/admin');
    }
}
