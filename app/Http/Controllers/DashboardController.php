<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Inertia\Inertia;
use App\Models\WorkSession;
use App\Models\Task;


class DashboardController extends Controller
{
    public function index(Request $request)
    {
        $week = (int) $request->query('week', 0);
        $date = now()->addWeeks($week);

        return Inertia::render('Dashboard', [
            'activeWorkSession' => WorkSession::where('user_id', $request->user()->id)
                ->whereBetween('sessionStart', [now()->startOfDay(), now()->endOfDay()])
                ->whereNull('sessionEnd')
                ->first(),
            'week' => $week,
            'weekWorkSessions' => WorkSession::where('user_id', $request->user()->id)
                ->whereBetween('sessionStart', [$date->copy()->startOfWeek(), $date->copy()->endOfWeek()])
                ->orderBy('sessionStart')
                ->get(),
            'tasks'=> Task::where('user_id', $request->user()->id)
                ->whereBetween('created_at', [now()->startOfDay(), now()->endOfDay()])
                ->orderBy('created_at')
                ->get(),
        ]);
    }

    public function work(Request $request)
    {
        $work = WorkSession::where('user_id', $request->user()->id)
            ->whereBetween('sessionStart', [now()->startOfDay(), now()->endOfDay()])
            ->whereNull('sessionEnd')
            ->first();

        if($work){
            $work->sessionEnd = now();
            $work->save();
        } else {
            WorkSession::create([
                'user_id'=> $request->user()->id,
                'sessionStart' => now(),
                'sessionType' => $request->sessionType
            ]);
        }
    }

    public function addTask(Request $request)
    {
        $request->validate([
            'description' => ['required', 'string', 'min:5', 'max:255'],
            'minutes' => ['required', 'integer', 'min:1', 'max:750'],
        ]);

        Task::create([
            'user_id' => $request->user()->id,
            'description' => $request->description,
            'minutes' => $request->minutes    
        ]);

        return redirect()->back();
    }

    public function deleteTask(Request $request, $id)
    {
        Task::destroy($id);
        return redirect()->back();
    }
}
