<?php

//the place of the project insinde of the controller
namespace App\Http\Controllers;

//note is the table of the model in data base
use App\Models\Note;

//to get the requestes from the form in the view
use Illuminate\Http\Request;

//the control name is NoteController and it ywreth from the main controller
class NoteController extends Controller
{
    //get all the data from the satabase and save it in var named notes
    public function index()
    {
        $notes = Note::all();
        //return the view and send the data to it
        return view('index', compact('notes'));
    }

    public function store(Request $request)
    {
        //to validate the data 
        $cntt = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
        ]);

        Note::create($cntt);
        return redirect('/');
    }
}
