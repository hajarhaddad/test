<?php

namespace App\Http\Controllers;

use App\Models\Quiz;
use App\Models\Module;
use App\Models\Group;
use App\Models\User;
use Illuminate\Http\Request;

class QuizController extends Controller
{
    // 1. Store (Save new Quiz)
    public function store(Request $request)
    {
        $quiz = new Quiz();
        $quiz->title = $request->input('title');
        $quiz->duration = $request->input('duration');
        
        // Foreign Keys
        $quiz->teacher_id = $request->input('teacher_id');
        $quiz->module_id = $request->input('module_id');
        $quiz->group_id = $request->input('group_id');
        
        $quiz->save();
        
        return redirect()->route('quizzes.showall')->with('success', 'Quiz created successfully.');
    }

    // 2. Show Create Form (GET)
    public function show()
    {
        // Fetch data for dropdowns
        $listofModules = Module::all();
        $listofGroups = Group::all();
        // Get only users who are teachers
        $listofTeachers = User::where('role', 'teacher')->get();

        return view('quizcreate', compact('listofModules', 'listofGroups', 'listofTeachers'));
    }

    // 3. List all Quizzes (Index)
    public function showallquizzes()
    {
        // Eager load relationships for performance
        // We can also load 'questions' to count them in the view if needed
        $listofQuizzes = Quiz::with(['teacher', 'module', 'group'])->paginate(10);
        
        return view('quiz', compact('listofQuizzes'));
    }

    // 4. Show Edit Form (GET)
    public function edit($id)
    {
        $quiz = Quiz::findOrFail($id);
        
        // Need lists again for dropdowns
        $listofModules = Module::all();
        $listofGroups = Group::all();
        $listofTeachers = User::where('role', 'teacher')->get();
        
        // Return view in "Edit" mode with the $quiz variable
        return view('quizcreate', compact('quiz', 'listofModules', 'listofGroups', 'listofTeachers'));
    }

    // 5. Update Quiz (PUT)
    public function update(Request $request, $id)
    {
        $request->validate([
            'title' => 'required',
            'duration' => 'required|numeric',
            'teacher_id' => 'required',
            'module_id' => 'required',
            'group_id' => 'required',
        ]);

        $quiz = Quiz::findOrFail($id);
        
        $quiz->title = $request->input('title');
        $quiz->duration = $request->input('duration');
        $quiz->teacher_id = $request->input('teacher_id');
        $quiz->module_id = $request->input('module_id');
        $quiz->group_id = $request->input('group_id');
        
        $quiz->save();

        return redirect()->route('quizzes.showall')->with('success', 'Quiz updated successfully.');
    }

    // 6. Delete Quiz (DELETE)
    public function destroy($id)
    {
        $quiz = Quiz::findOrFail($id);
        $quiz->delete();
        
        return redirect()->route('quizzes.showall')->with('success', 'Quiz deleted successfully.');
    }
}