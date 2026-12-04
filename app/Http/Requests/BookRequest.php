<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class BookRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $book = $this->route('books');

        return [
            'isbn' => [
                'required',
                'string',
                'max:20',
                Rule::unique('books', 'isbn')
                    ->ignore($book?->book_id, 'book_id'),
            ],

            'title' => [
                'required',
                'string',
                'max:150',
            ],

            'author' => [
                'required',
                'string',
                'max:100',
            ],

            'publisher' => [
                'nullable',
                'string',
                'max:100',
            ],

            'category' => [
                'required',
                'string',
                'max:50',
            ],

            'publication_year' => [
                'required',
                'integer',
                'between:1900,' . now()->year,
            ],

            'quantity' => [
                'required',
                'integer',
                'min:0',
            ],

            'shelf' => [
                'nullable',
                'string',
                'max:20',
            ],
        ];
    }
}
