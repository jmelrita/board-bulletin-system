<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdatePostRequest extends FormRequest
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
    public function rules(): array
    {
        return [
            'name' => 'required|string|max:255',
            'subject' => 'required|string|max:255',
            'message' => 'required|string|max:10000',
            'file' => 'nullable|file|max:10240|mimes:pdf,doc,docx,txt,jpg,jpeg,png,gif,zip,rar,mp4,mp3,xlsx,xls,ppt,pptx',
        ];
    }

    /**
     * Get custom error messages for validation rules.
     */
    public function messages(): array
    {
        return [
            'name.required' => 'Writer name is required.',
            'subject.required' => 'Subject is required.',
            'message.required' => 'Message content is required.',
            'message.max' => 'Message cannot exceed 10,000 characters.',
            'file.max' => 'File size cannot exceed 10MB.',
            'file.mimes' => 'File type not supported. Allowed types: PDF, DOC, DOCX, TXT, JPG, JPEG, PNG, GIF, ZIP, RAR, MP4, MP3, XLSX, XLS, PPT, PPTX.',
        ];
    }
}
