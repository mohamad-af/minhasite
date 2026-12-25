<?php

namespace App\Http\Requests;

use App\Enums\ApplicationPackage;
use App\Models\Package;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdatePackagesRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->is_admin === true;
    }

    /**
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        $keys = array_map(
            fn (ApplicationPackage $package) => $package->value,
            ApplicationPackage::cases(),
        );

        $rules = [
            'featured_key' => ['required', 'string', Rule::in($keys)],
            'packages' => ['required', 'array'],
        ];

        foreach ($keys as $key) {
            $rules["packages.$key"] = ['required', 'array'];
            $rules["packages.$key.name"] = ['required', 'string', 'max:120'];
            $rules["packages.$key.kicker"] = ['nullable', 'string', 'max:120'];
            $rules["packages.$key.summary"] = ['required', 'string', 'max:255'];
            $rules["packages.$key.certificates"] = ['required', 'string', 'max:180'];
            $rules["packages.$key.features"] = ['required', 'string', 'max:2000'];
            $rules["packages.$key.price"] = ['required', 'numeric', 'min:0', 'max:999999.99'];
            $rules["packages.$key.currency"] = ['required', 'string', Rule::in(array_keys(Package::CURRENCIES))];
        }

        return $rules;
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'featured_key.required' => 'يرجى اختيار الباقة المميزة.',
            'featured_key.in' => 'الباقة المميزة غير صحيحة.',
            'packages.required' => 'بيانات الباقات مطلوبة.',
            'packages.*.name.required' => 'اسم الباقة مطلوب.',
            'packages.*.summary.required' => 'وصف الباقة مطلوب.',
            'packages.*.certificates.required' => 'تفاصيل الشهادات مطلوبة.',
            'packages.*.features.required' => 'مميزات الباقة مطلوبة.',
            'packages.*.price.required' => 'سعر الباقة مطلوب.',
            'packages.*.price.numeric' => 'سعر الباقة يجب أن يكون رقماً.',
            'packages.*.price.min' => 'سعر الباقة لا يمكن أن يكون سالباً.',
            'packages.*.currency.required' => 'عملة الباقة مطلوبة.',
            'packages.*.currency.in' => 'عملة الباقة غير صحيحة.',
        ];
    }
}
