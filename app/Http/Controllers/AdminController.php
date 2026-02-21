<?php

namespace App\Http\Controllers;

use App\Models\options;
use App\Models\Questions;
use App\Models\Quiz;
use App\Models\User;
// Pastikan ini di-import
use Illuminate\Http\Request;

class AdminController extends Controller
{
    public function dashboard(Request $request)
    {
        $users = User::where('role', 'user')
            ->withCount('takenQuizzes as taken_quizzes_count') // Sesuaikan di sini
            ->when($request->search, function ($q, $search) {
                $q->where('username', 'like', "%$search%")
                    ->orWhere('email', 'like', "%$search%")
                    ->orWhere('name', 'like', "%$search%");
            })
            ->orderBy('created_at', 'desc')
            ->get();

        $quizzes = Quiz::withCount('questions')
            ->when($request->search, function ($q, $search) {
                $q->where('name', 'like', "%$search%")
                    ->orWhere('category', 'like', "%$search%");
            })
            ->orderBy('created_at', 'desc')
            ->get();

        return view('admin.dashboard', compact('users', 'quizzes'));
    }

    public function storeQuiz(Request $request)
    {
        Quiz::create($request->all());

        return back()->with('success', 'Kuis berhasil dibuat');
    }

    public function updateQuiz(Request $request, $id)
    {
        $quiz = Quiz::findOrFail($id);
        $quiz->update($request->all());

        return back()->with('success', 'Kuis berhasil diperbarui');
    }

    public function deleteQuiz($id)
    {
        Quiz::findOrFail($id)->delete();

        return back()->with('success', 'Kuis berhasil dihapus');
    }

    public function showQuiz($id)
    {
        $quiz = Quiz::with('questions.options')->findOrFail($id);

        return view('admin.quiz_detail', compact('quiz'));
    }

    public function storeQuestion(Request $request, $id)
    {
        $question = Questions::create([
            'quiz_id' => $id,
            'question_text' => $request->question_text,
        ]);

        foreach ($request->options as $index => $text) {
            options::create([
                'question_id' => $question->id,
                'option_text' => $text,
                'is_correct' => $request->correct_index == $index,
            ]);
        }

        return back()->with('success', 'Soal berhasil ditambahkan');
    }

    public function updateQuestion(Request $request, $id)
    {
        $question = Questions::findOrFail($id);
        $question->update(['question_text' => $request->question_text]);

        foreach ($request->options as $index => $optionText) {
            $optionId = $request->option_ids[$index];
            options::where('id', $optionId)->update([
                'option_text' => $optionText,
                'is_correct' => ($request->correct_index == $index),
            ]);
        }

        return back()->with('success', 'Soal berhasil diperbarui');
    }

    public function deleteQuestion($id)
    {
        Questions::findOrFail($id)->delete();

        return back()->with('success', 'Soal berhasil dihapus');
    }

    public function deleteUser($id)
    {
        User::findOrFail($id)->delete();

        return back()->with('success', 'User berhasil dihapus');
    }

    public function userResults($id)
    {
        $user = User::findOrFail($id);
        $results = $user->takenQuizzes()->with('quiz')->get();

        return view('admin.user_results', compact('user', 'results'));
    }
}
