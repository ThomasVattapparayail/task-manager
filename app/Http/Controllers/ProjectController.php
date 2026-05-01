<?php

namespace App\Http\Controllers;

use App\Models\Project;
use Illuminate\Http\Request;

class ProjectController extends Controller
{
    public function store(Request $request)
    {
        $request->validate([
            'project'=>'required'
        ]);

        Project::create([
            'name'=>$request->project
        ]);

       return response()->json('success');
    }
}
