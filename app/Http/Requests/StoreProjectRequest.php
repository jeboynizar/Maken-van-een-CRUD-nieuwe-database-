<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use SebastianBergmann\Type\TrueType;

class StoreProjectRequest extends FormRequest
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
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
   public function rules()
{
    return [
        'project_code' => 'required|unique:projects,project_code|max:255',
        'name' => 'required|max:255',
        'status' => 'required|in:planned,active,on_hold,completed,cancelled',
        'start_date' => 'required|date',
    ];
}

public function messages()
{
    return [
        'project_code.required' => 'Het project code veld is verplicht.',
        'project_code.unique' => 'Deze project code bestaat al.',
        'name.required' => 'De naam van het project is verplicht.',
        'status.in' => 'Status moet één van: planned, active, on_hold, completed, cancelled zijn.',
        'start_date.date' => 'Startdatum moet een geldige datum zijn.',
    ];
}

}
