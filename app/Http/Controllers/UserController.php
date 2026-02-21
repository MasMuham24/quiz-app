<?php

namespace App\Http\Controllers;

use App\Models\Quiz;
use Illuminate\Http\Request;

class UserController extends Controller
{
    public function index()
    {
        $quizzes = Quiz::whereDate('schedule', '>=', now()->toDateString())
            ->withCount('questions')
            ->get();

        $takenQuizIds = auth()->user()->takenQuizzes()->pluck('quiz_id')->toArray();

        return view('user.dashboard', compact('quizzes', 'takenQuizIds'));
    }

    public function joinQuiz(Request $request, $id)
    {
        $alreadyTaken = auth()->user()->takenQuizzes()->where('quiz_id', $id)->exists();
        if ($alreadyTaken) {
            return redirect()->route('user.dashboard')->with('error', 'Anda sudah mengerjakan kuis ini.');
        }

        $quiz = Quiz::with('questions.options')->findOrFail($id);

        if ($request->password !== $quiz->password) {
            return back()->with('error', 'Token kuis tidak valid!');
        }

        $duration = $quiz->duration ?? 30;

        return view('user.quiz_play', compact('quiz', 'duration'));
    }

    public function submitQuiz(Request $request, $id)
    {
        $alreadyTaken = auth()->user()->takenQuizzes()->where('quiz_id', $id)->exists();
        if ($alreadyTaken) {
            return redirect()->route('user.dashboard')->with('error', 'Akses ditolak.');
        }

        $quiz = Quiz::with('questions.options')->findOrFail($id);
        $userAnswers = $request->input('answers', []);
        $correctCount = 0;
        $totalQuestions = $quiz->questions->count();

        foreach ($quiz->questions as $question) {
            $userOptionId = $userAnswers[$question->id] ?? null;
            $correctOption = $question->options->where('is_correct', 1)->first();

            if ($correctOption && $userOptionId == $correctOption->id) {
                $correctCount++;
            }
        }

        $score = ($totalQuestions > 0) ? ($correctCount / $totalQuestions) * 100 : 0;

        auth()->user()->takenQuizzes()->create([
            'quiz_id' => $quiz->id,
            'score' => round($score),
            'status' => 'FINISHED',
        ]);

        return redirect()->route('user.dashboard')->with('success', 'Kuis selesai! Skor: '.round($score));
    }
}
