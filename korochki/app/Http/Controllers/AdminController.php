<?php

namespace App\Http\Controllers;

use App\Models\Application;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AdminController extends Controller
{
    public function __construct()
    {
        $this->middleware(function ($request, $next) {
            if (!Auth::check() || !Auth::user()->isAdmin()) {
                abort(403, 'Доступ запрещен');
            }
            return $next($request);
        });
    }

    public function dashboard(Request $request)
    {
        $query = Application::with(['user', 'course'])
            ->latest();

        if ($request->has('status') && $request->status !== 'all') {
            $query->where('status', $request->status);
        }

        $applications = $query->paginate(10);
        $statuses = ['all' => 'Все', 'new' => 'Новые', 'in_progress' => 'В процессе', 'completed' => 'Завершенные'];

        return view('admin.dashboard', compact('applications', 'statuses'));
    }

    public function updateStatus(Request $request, Application $application)
    {
        $request->validate([
            'status' => 'required|in:new,in_progress,completed',
        ]);

        $application->update(['status' => $request->status]);

        return back()->with('success', 'Статус заявки обновлен!');
    }
}
