<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreTaskRequest;
use App\Http\Requests\UpdateTaskRequest;
use App\Models\Task;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class TaskController extends Controller
{
    function store(StoreTaskRequest $request)
    {
        $validateRequest = $request->validated();
        $validateRequest['user_id'] = Auth::user()->id;
        $task = Task::create($validateRequest);
        return response()->json($task, 201);
    }

    function index()
    {
        $user = Auth::user();
        $tasks = $user->tasks;
        return response()->json($tasks, 200);
    }

    function update(UpdateTaskRequest $request, $id)
    {
        $user_id = Auth::user()->id;
        $task = Task::findOrFail($id);
        if ($task->user_id != $user_id)
            return response()->json(['message' => 'unauthurized'], 403);

        $task->update($request->validated());
        return response()->json($task, 200);
    }

    function show($id)
    {
        $user_id = Auth::user()->id;
        $task = Task::FindOrfail($id);
        if ($task->user_id != $user_id)
            return response()->json(['message' => 'unauthurized'], 403);

        return response()->json($task, 200);
    }

    function destroy($id)
    {
        $user_id = Auth::user()->id;
        $task = Task::FindOrFail($id);
        if ($task->user_id != $user_id)
            return response()->json(['message' => 'unauthurized'], 403);
        $task->delete();
        return response()->json('successful', 204);
    }

    
    function getTaskUser($id)
    {
        $user = Task::findOrFail($id)->user;
        return response()->json($user, 200);
    }

    function getforadmin()
    {
        $tasks=Task::all();
         return response()->json($tasks, 200);
    }

    function addCategoriesToTask(Request $request, $taskid)
    {
        $task = Task::findOrFail($taskid);
        $task->categories()->attach($request->category_id);
        return response()->json('successful', 200);
    }
    function getTaskCtegories($id)
    {
        $task = Task::findOrFail($id);
        $cate = $task->categories;
        return response()->json($cate, 200);
    }
}
        // طريقة ثانية لانشاء مهمة 
    // $task=new Task;
    // $task->title=$request->title;
    // $task->description=$request->description;
    // $task->priority=$request->priority;
    // $task->save();

     //    $task->update($request->all());