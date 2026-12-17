<?php

namespace App\Http\Controllers;

use App\Http\Requests\ReadingRequest;
use App\Services\ReadingService;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class ReadingController
{
    // фреймворк викликає __invoke і передає перевірений запит та сервіс
    public function __invoke(ReadingRequest $request, ReadingService $service): View|RedirectResponse
    {
        if ($request->isMethod('post')) {
            // передаємо сервісу лише поля, що пройшли перевірку
            $entry = $service->save($request->validated());

            // зберігаємо результат у сесії на один запит і повертаємося до GET
            return redirect()->route('reading')->with('result', $entry);
        }

        // передаємо останні записи в шаблон як $entries
        return view('reading', ['entries' => $service->latest()]);
    }
}
