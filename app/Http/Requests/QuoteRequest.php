<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class QuoteRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     *
     * @return bool
     */
    public function authorize()
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, mixed>
     */
    public function rules()
    {
        //if create and if update
        if ($this->isMethod('post')) {
            return [
                'text' => 'required|string|max:100|unique:quotes',
                'author' => 'required|string|max:100',
            ];
        }
        if ($this->isMethod('put') || $this->isMethod('patch')) {
            return [
                'text' => 'required|string|max:100|'.Rule::unique('quotes')->ignore($this->quote->id),
                'author' => 'required|string|max:100',
            ];
        }

        // return [
        //     'text' => 'required|string|max:10|unique:quotes',
        //     'author' => 'required|string|max:10',
        // ];
    }
}
