<?php

namespace App\Http\Controllers;

use App\Models\Question;
use App\Models\Quiz;
use Illuminate\Http\Request;

class QuestionController extends Controller
{
    // 1. Store (Save new Question)
    public function store(Request $request)
    {
        $question = new Question();
        $question->body = $request->input('body');
        $question->quiz_id = $request->input('quiz_id');
        
        $question->save();
        
        return redirect()->route('questions.showall')->with('success', 'Question created successfully.');
    }

    // 2. Show Create Form
    public function show()
    {
        // We need quizzes for the dropdown
        $listofQuizzes = Quiz::all(); 
        
        return view('questioncreate', compact('listofQuizzes'));
    }

    // 3. List all Questions
    public function showallquestions()
    {
        // Eager load 'quiz' for performance
        $listofQuestions = Question::with('quiz')->paginate(10);
        
        return view('question', compact('listofQuestions'));
    }

    // 4. Show Edit Form (Route: /question/edit/{id})
    public function edit($id)
    {
        $question = Question::findOrFail($id);
        $listofQuizzes = Quiz::all();
        
        return view('questioncreate', compact('question', 'listofQuizzes'));
    }

    // 5. Update Question
    public function update(Request $request, $id)
    {
        $request->validate([
            'body' => 'required',
            'quiz_id' => 'required'
        ]);

        $question = Question::findOrFail($id);
        $question->body = $request->input('body');
        $question->quiz_id = $request->input('quiz_id');
        
        $question->save();

        return redirect()->route('questions.showall')->with('success', 'Question updated successfully.');
    }

    // 6. Delete Question
    public function destroy($id)
    {
        $question = Question::findOrFail($id);
        $question->delete();
        
        return redirect()->route('questions.showall')->with('success', 'Question deleted successfully.');
    }
}