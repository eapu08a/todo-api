<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class TaskRequest extends FormRequest
{
    public function authorize()
    {
        return true;
    }

    public function rules()
    {
        return [
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'status' => 'sometimes|in:pending,in_progress,completed'
        ];
    }

    public function messages()
    {
        return [
            'title.required' => 'Поле title обязательно для заполнения',
            'title.max' => 'Title не должен превышать 255 символов',
            'status.in' => 'Статус должен быть: pending, in_progress или completed'
        ];
    }
}
