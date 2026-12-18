<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class PageController extends Controller
{
    public function feedbackForm()
    {
        return view('feedback', ['title' => 'Обратная связь']);
    }

    public function feedbackSend(Request $request)
    {
        $data = $request->validate([
            'name' => ['nullable', 'string', 'max:100'],
            'message' => ['required', 'string', 'max:1000'],
        ]);

        $name = $data['name'] ?? 'Аноним';

        return redirect()
            ->route('feedback.form')
            ->with('status', "Спасибо, {$name}! Сообщение получено: {$data['message']}");
    }
}
