<?php

namespace App\Http\Requests;

use App\Enums\ApplicationPackage;
use App\Enums\ContactMethod;
use App\Support\Site;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Validator;

class StoreScholarshipApplicationRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /**
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        $isForm = $this->input('contact_method') === ContactMethod::Form->value;

        return [
            'package' => ['required', Rule::enum(ApplicationPackage::class)],
            'contact_method' => ['required', Rule::enum(ContactMethod::class)],
            'name' => [$isForm ? 'required' : 'nullable', 'string', 'max:120'],
            'email' => [$isForm ? 'required' : 'nullable', 'email', 'max:180'],
            'phone' => [$isForm ? 'required' : 'nullable', 'string', 'max:30', 'regex:/^[0-9+\s()-]{8,30}$/'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'package.required' => 'يرجى اختيار الباقة المناسبة.',
            'package.enum' => 'الباقة المختارة غير صحيحة.',
            'contact_method.required' => 'يرجى اختيار طريقة التواصل.',
            'contact_method.enum' => 'طريقة التواصل غير صحيحة.',
            'name.required' => 'الاسم مطلوب.',
            'email.required' => 'البريد الإلكتروني مطلوب.',
            'email.email' => 'صيغة البريد الإلكتروني غير صحيحة.',
            'phone.required' => 'رقم الهاتف مطلوب.',
            'phone.regex' => 'رقم الهاتف غير صحيح.',
        ];
    }

    /**
     * @return array<int, callable>
     */
    public function after(): array
    {
        return [
            function (Validator $validator): void {
                if ($this->input('contact_method') !== ContactMethod::Whatsapp->value) {
                    return;
                }

                if (Site::whatsappNumber() === null) {
                    $validator->errors()->add('contact_method', 'رقم واتساب المنصة غير مفعّل حالياً. أرسل طلبك عبر النموذج وسنتواصل معك.');
                }
            },
        ];
    }
}
