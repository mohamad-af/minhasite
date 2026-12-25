<?php

namespace App\Http\Requests;

use App\Support\Site;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Validator;

class UpdateContactLinksRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->is_admin === true;
    }

    protected function prepareForValidation(): void
    {
        $this->merge([
            'telegram' => $this->filledRows('telegram'),
            'whatsapp_groups' => $this->filledRows('whatsapp_groups'),
        ]);
    }

    /**
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'whatsapp' => ['nullable', 'string', 'max:180'],
            'telegram' => ['array', 'max:20'],
            'telegram.*.title' => ['required', 'string', 'max:80'],
            'telegram.*.url' => ['required', 'url', 'starts_with:https://', 'max:500'],
            'whatsapp_groups' => ['array', 'max:20'],
            'whatsapp_groups.*.title' => ['required', 'string', 'max:80'],
            'whatsapp_groups.*.url' => ['required', 'url', 'starts_with:https://', 'max:500'],
        ];
    }

    /**
     * @return array<int, callable>
     */
    public function after(): array
    {
        return [
            function (Validator $validator): void {
                $value = trim((string) $this->input('whatsapp'));

                if ($value === '' || Site::normalizeWhatsappUrl($value) !== null) {
                    return;
                }

                $validator->errors()->add('whatsapp', 'أدخل رقم واتساب مع رمز الدولة أو رابط https://wa.me/.');
            },
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'whatsapp.max' => 'رابط واتساب طويل جداً.',
            'telegram.max' => 'يمكن إضافة 20 مجموعة تيليجرام كحد أقصى.',
            'whatsapp_groups.max' => 'يمكن إضافة 20 مجموعة واتساب كحد أقصى.',
            'telegram.*.title.required' => 'اسم مجموعة تيليجرام مطلوب.',
            'telegram.*.url.required' => 'رابط مجموعة تيليجرام مطلوب.',
            'telegram.*.url.url' => 'رابط مجموعة تيليجرام غير صحيح.',
            'telegram.*.url.starts_with' => 'رابط مجموعة تيليجرام يجب أن يبدأ بـ https://',
            'whatsapp_groups.*.title.required' => 'اسم مجموعة واتساب مطلوب.',
            'whatsapp_groups.*.url.required' => 'رابط مجموعة واتساب مطلوب.',
            'whatsapp_groups.*.url.url' => 'رابط مجموعة واتساب غير صحيح.',
            'whatsapp_groups.*.url.starts_with' => 'رابط مجموعة واتساب يجب أن يبدأ بـ https://',
        ];
    }

    /**
     * @return list<array{title: string, url: string}>
     */
    private function filledRows(string $key): array
    {
        $rows = $this->input($key, []);

        if (! is_array($rows)) {
            return [];
        }

        return array_values(array_filter($rows, function (mixed $row): bool {
            if (! is_array($row)) {
                return false;
            }

            return filled($row['title'] ?? null) || filled($row['url'] ?? null);
        }));
    }
}
