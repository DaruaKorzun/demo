<?php

namespace App\Http\Controllers;

use App\Models\Application;
use App\Models\Course;
use App\Models\Review;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;

class ApplicationController extends Controller
{
    public function index()
    {
        $applications = Auth::user()->applications()
            ->with('course')
            ->latest()
            ->paginate(10);

        return view('applications.index', compact('applications'));
    }

    public function create()
    {
        $courses = Course::all();
        return view('applications.create', compact('courses'));
    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'course_id' => 'required|exists:courses,id',
            'start_date' => 'required|date_format:d.m.Y',
            'payment_method' => 'required|in:cash,phone_transfer',
        ], [
            'start_date.date_format' => 'Дата должна быть в формате ДД.ММ.ГГГГ',
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        Application::create([
            'user_id' => Auth::id(),
            'course_id' => $request->course_id,
            'start_date' => \Carbon\Carbon::createFromFormat('d.m.Y', $request->start_date),
            'payment_method' => $request->payment_method,
            'status' => 'new',
        ]);

        return redirect()->route('applications.index')
            ->with('success', 'Заявка успешно отправлена на рассмотрение!');
    }

    public function storeReview(Request $request, Application $application)
    {
        if (!$application->canAddReview()) {
            return back()->with('error', 'Невозможно оставить отзыв для этой заявки.');
        }

        $validator = Validator::make($request->all(), [
            'rating' => 'required|integer|min:1|max:5',
            'comment' => 'required|string|min:10|max:500',
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        Review::create([
            'application_id' => $application->id,
            'rating' => $request->rating,
            'comment' => $request->comment,
        ]);

        return redirect()->route('applications.index')
            ->with('success', 'Отзыв успешно добавлен!');
    }
}
