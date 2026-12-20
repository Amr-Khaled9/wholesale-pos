<?php

namespace App\Http\Requests;

use App\Models\Category;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class SaveCategoryRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user() !== null;
    }

    protected function prepareForValidation(): void
    {
        $name = $this->input('name');

        if (is_string($name)) {
            $this->merge(['name' => trim($name)]);
        }
    }

    public function rules(): array
    {
        $uniqueName = Rule::unique('categories', 'name');
        $category = $this->route('category');

        if ($category instanceof Category) {
            $uniqueName->ignore($category);
        }

        return [
            'name' => ['required', 'string', 'max:100', $uniqueName],
        ];
    }

    public function messages(): array
    {
        return [
            'name.required' => 'اسم الفئة مطلوب.',
            'name.string' => 'اسم الفئة يجب أن يكون نصًا.',
            'name.max' => 'اسم الفئة يجب ألا يتجاوز 100 حرف.',
            'name.unique' => 'اسم الفئة مستخدم بالفعل.',
        ];
    }
}
