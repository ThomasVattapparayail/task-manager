<?php

namespace App\Http\Controllers;

use App\Models\Project;
use App\Models\Task;
use Illuminate\Http\Request;

class TaskController extends Controller
{
    public function index()
    {
        $projects=Project::all();
       
        return view('welcome',compact('projects'));
    }

    public function taskList(Request $request)
    {
       $projectId=$request->id;
       $tasks=Task::where('project_id',$projectId)->orderBy('position')->get();
       return response()->json(['data'=>$tasks]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'pro_id'=>'required',
            'task'=>'required' 
        ]);
        
        Task::create([
            'project_id'=>$request->pro_id,
            'name'=>$request->task,
        ]);

        return response()->json('success');

    }

    public function reOrder(Request $request)
    {
        $orders=$request->order;
       
        foreach($orders as $order)
        {
           Task::where('id',$order['id'])->update([
            'position'=>$order['position']
           ]);
        }

        return response()->json('success');
    }

    public function update(Request $request)
    {
        $id=$request->id;
        $task=$request->task;

        Task::where('id',$id)->update([
            'name'=>$task
        ]);

        return response()->json('success');
    }

    public function destroy(Request $request)
    {
        Task::where('id',$request->id)->delete();

        return response()->json('success');
    }

}
