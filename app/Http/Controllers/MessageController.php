<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Message;

class MessageController extends Controller
{
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'email' => 'required|email',
            'message' => 'required',
        ]);

        Message::create([
            'name' => $request->name,
            'email' => $request->email,
            'message' => $request->message,
        ]);

        return back()->with('success', 'Message envoyé avec succès');
    }

    public function index()
    {
        $messages = Message::all();
        return view('messages.index', compact('messages'));
    }
    public function destroy($id)
{
    $message = Message::findOrFail($id);
    $message->delete();

    return back()->with('success', 'Message supprimé avec succès');
}
}