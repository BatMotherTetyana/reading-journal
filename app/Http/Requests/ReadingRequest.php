<?php

namespace App\Http\Requests;

use App\Rules\BookTitle;
use Illuminate\Foundation\Http\FormRequest;

class ReadingRequest extends FormRequest
{
    public function rules(): array
    {
        // під час відкриття сторінки форму ще не надіслано
        if (! $this->isMethod('post')) {
            return [];
        }

        return [
            // правило bail зупиняє перевірку поля після першої помилки
            'title' => ['bail', 'required', 'string', 'max:120', new BookTitle],
            'pages' => ['bail', 'required', 'integer', 'between:1,5000'],
            // мінімум одна хвилина, щоб уникнути ділення на нуль
            'minutes' => ['bail', 'required', 'integer', 'between:1,1440'],
        ];
    }

    // задаємо тексти помилок, а зірочка охоплює всі правила поля
    public function messages(): array
    {
        return [
            'title.required' => 'Вкажіть назву книги.',
            'title.string' => 'Назва книги має бути текстом.',
            'title.max' => 'Назва книги має містити не більше 120 символів.',
            'pages.*' => 'Вкажіть ціле число сторінок від 1 до 5000.',
            'minutes.*' => 'Вкажіть цілу кількість хвилин від 1 до 1440.',
        ];
    }
}
