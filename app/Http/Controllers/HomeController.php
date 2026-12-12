<?php

namespace App\Http\Controllers;

use App\Enums\QuestionnaireStatus;
use App\Models\Category;
use App\Models\Questionnaire;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function __invoke(): RedirectResponse|View
    {
        if (auth()->check()) {
            return redirect()->route(auth()->user()->role === 'admin' ? 'admin.dashboard' : 'dashboard');
        }

        return view('welcome', [
            'activeQuestionnaireCount' => Questionnaire::query()->where('status', QuestionnaireStatus::Active)->where('deadline_at', '>', now())->count(),
            'studentCount' => User::query()->where('role', 'student')->count(),
            'activeCategoryCount' => Category::query()->where('is_active', true)->count(),
        ]);
    }
}
