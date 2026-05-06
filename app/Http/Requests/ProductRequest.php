<?php

namespace App\Http\Requests;

use Illuminate\http\Request;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class ProductRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array|string>
     */
    public function rules(): array
    {
        return [
            'category_id' => 'required',
            'name' => 'required',
            'price' => 'required',
            'image' => [
                Request::routeIs('admin.products.store') ? 'required' : '',
                'mimes:png,jpg,jpeg|max:1024'
            ],
            'is_active' => 'required'
        ];
    }
}
