<?php

namespace App\Http\Controllers;

use App\Models\Question;
use App\Models\Quiz;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class QuestionController extends Controller
{
    public function create(Quiz $quiz)
    {
        if (! $quiz->canBeManagedBy(auth()->user())) abort(403);
        return view('questions.create', compact('quiz'));
    }

    public function store(Request $request, Quiz $quiz)
    {
        if (! $quiz->canBeManagedBy(auth()->user())) abort(403);

        $validated = $this->validateQuestion($request);

        // Upload image si presente
        if ($request->hasFile('image')) {
            $validated['image_path'] = $request->file('image')
                ->store('questions', 'public');
        }

        $quiz->questions()->create($validated);

        if ($request->input('add_another') == '1') {
            return redirect()->route('questions.create', $quiz)
                ->with('success', 'Question ajoutee. Ajoutez la suivante.');
        }

        return redirect()->route('quizzes.questions', $quiz)
            ->with('success', 'Question ajoutee avec succes.');
    }

    public function edit(Quiz $quiz, Question $question)
    {
        if (! $quiz->canBeManagedBy(auth()->user())) abort(403);
        if ($question->quiz_id !== $quiz->id) abort(404);
        return view('questions.edit', compact('quiz', 'question'));
    }

    public function update(Request $request, Quiz $quiz, Question $question)
    {
        if (! $quiz->canBeManagedBy(auth()->user())) abort(403);
        if ($question->quiz_id !== $quiz->id) abort(404);

        $validated = $this->validateQuestion($request);

        // Supprimer l'ancienne image si remplacement demande
        if ($request->hasFile('image')) {
            if ($question->image_path) {
                Storage::disk('public')->delete($question->image_path);
            }
            $validated['image_path'] = $request->file('image')
                ->store('questions', 'public');
        }

        // Supprimer l'image si la case "supprimer" est cochee
        if ($request->boolean('remove_image') && $question->image_path) {
            Storage::disk('public')->delete($question->image_path);
            $validated['image_path'] = null;
        }

        $question->update($validated);

        return redirect()->route('quizzes.questions', $quiz)
            ->with('success', 'Question mise a jour avec succes.');
    }

    public function destroy(Quiz $quiz, Question $question)
    {
        if (! $quiz->canBeManagedBy(auth()->user())) abort(403);
        if ($question->quiz_id !== $quiz->id) abort(404);

        // Supprimer l'image associee
        if ($question->image_path) {
            Storage::disk('public')->delete($question->image_path);
        }

        $question->delete();

        return redirect()->route('quizzes.questions', $quiz)
            ->with('success', 'Question supprimee avec succes.');
    }

    private function validateQuestion(Request $request): array
    {
        $rules = [
            'question_text' => 'required|string|min:3',
            'type'          => 'required|in:multiple_choice,multiple_answer,text,file',
            'points'        => 'required|integer|min:1|max:100',
            'image'         => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:5120',
        ];

        $data = $request->validate($rules);

        switch ($data['type']) {
            case 'multiple_choice':
                $data['options']        = $request->input('options', []);
                $data['correct_answer'] = (int) $request->input('correct_answer');
                break;
            case 'multiple_answer':
                $data['options']        = $request->input('options', []);
                $data['correct_answer'] = $request->input('correct_answers', []);
                break;
            case 'text':
                $data['options']        = null;
                $data['correct_answer'] = ['text' => $request->input('correct_answer_text', '')];
                break;
            case 'file':
                $data['options']        = null;
                $data['correct_answer'] = null;
                break;
        }

        return $data;
    }
}
