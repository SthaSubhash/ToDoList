<?php

namespace App\Http\Controllers;

use App\Models\ListItem;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class ToDoListController extends Controller
{
    public function index()
    {
        return view('welcome', ['listItems' => ListItem::all()]);
    }

    public function saveItem(Request $request)
    {
        $incomingFields = new ListItem();
        $incomingFields->name = $request->listItem;
        $incomingFields->isComplete = $request->status;
        $request->validate([
            'listItem' => ['required', 'string', 'max:255', Rule::unique('list_items', 'name')],
            'status' => 'required|boolean',
        ]);
        $incomingFields->save();

        return redirect()->back()->with('success', 'Task added successfully!');
    }

    public function updateStatus($id)
    {
        $item = ListItem::find($id);

        if ($item) {
            $item->isComplete = 1;
            $item->save();
            return redirect()->back()->with('success', 'Task marked as complete!');
        }

        return redirect()->back()->with('error', 'Task not found!');
    }

    public function deleteTask($id)
    {
        $item = ListItem::find($id);

        if ($item) {
            $item->delete();
            return redirect()->back()->with('success', 'Task removed successfully!');
        }

        return redirect()->back()->with('error', 'Failed to remove task!');
    }
}
