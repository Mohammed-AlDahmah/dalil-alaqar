<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class N8nReplyRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $rules = [
            'conversation_id' => ['required', 'integer'],
            'message_type' => ['sometimes', 'string', 'in:text,interactive'],
        ];

        $messageType = $this->input('message_type');

        if ($messageType === 'interactive') {
            // Body must be an array when message_type is interactive
            $rules['body'] = ['required', 'array'];
            $rules['body.type'] = ['required', 'string', 'in:button,list,quick_reply'];
            $rules['body.text'] = ['required', 'string'];

            $bodyType = $this->input('body.type');

            // Button type validation
            if ($bodyType === 'button') {
                $rules['body.buttons'] = ['required', 'array', 'min:1', 'max:3'];
                $rules['body.buttons.*.id'] = ['required', 'string'];
                $rules['body.buttons.*.title'] = ['required', 'string'];
            }

            // List type validation
            if ($bodyType === 'list') {
                $rules['body.button_text'] = ['required', 'string'];
                $rules['body.sections'] = ['required', 'array', 'min:1'];
                $rules['body.sections.*.title'] = ['required', 'string'];
                $rules['body.sections.*.rows'] = ['required', 'array', 'min:1'];
            }

            // Quick reply type validation
            if ($bodyType === 'quick_reply') {
                $rules['body.options'] = ['required', 'array', 'min:1', 'max:10'];
                $rules['body.options.*.id'] = ['required', 'string'];
                $rules['body.options.*.title'] = ['required', 'string'];
            }
        } else {
            // Backward compatibility: when message_type is absent or "text", body is a plain string
            $rules['body'] = ['required', 'string', 'min:1', 'max:5000'];
        }

        return $rules;
    }

    public function messages(): array
    {
        return [
            'conversation_id.required' => 'معرف المحادثة مطلوب',
            'conversation_id.integer' => 'معرف المحادثة يجب أن يكون رقماً صحيحاً',
            'message_type.string' => 'نوع الرسالة يجب أن يكون نصاً',
            'message_type.in' => 'نوع الرسالة يجب أن يكون أحد القيم التالية: text, interactive',
            'body.required' => 'نص الرد مطلوب',
            'body.string' => 'نص الرد يجب أن يكون نصاً',
            'body.max' => 'نص الرد يجب ألا يتجاوز 5000 حرف',
            'body.array' => 'محتوى الرسالة التفاعلية يجب أن يكون كائناً',
            'body.type.required' => 'نوع الرسالة التفاعلية مطلوب',
            'body.type.string' => 'نوع الرسالة التفاعلية يجب أن يكون نصاً',
            'body.type.in' => 'نوع الرسالة التفاعلية يجب أن يكون أحد القيم التالية: button, list, quick_reply',
            'body.text.required' => 'نص الرسالة التفاعلية مطلوب',
            'body.text.string' => 'نص الرسالة التفاعلية يجب أن يكون نصاً',
            // Button type messages
            'body.buttons.required' => 'الأزرار مطلوبة لرسائل الأزرار التفاعلية',
            'body.buttons.array' => 'الأزرار يجب أن تكون مصفوفة',
            'body.buttons.min' => 'يجب أن تحتوي الرسالة على زر واحد على الأقل',
            'body.buttons.max' => 'يجب ألا تتجاوز الأزرار 3 أزرار',
            'body.buttons.*.id.required' => 'معرف الزر مطلوب',
            'body.buttons.*.id.string' => 'معرف الزر يجب أن يكون نصاً',
            'body.buttons.*.title.required' => 'عنوان الزر مطلوب',
            'body.buttons.*.title.string' => 'عنوان الزر يجب أن يكون نصاً',
            // List type messages
            'body.button_text.required' => 'نص زر القائمة مطلوب',
            'body.button_text.string' => 'نص زر القائمة يجب أن يكون نصاً',
            'body.sections.required' => 'الأقسام مطلوبة لرسائل القوائم التفاعلية',
            'body.sections.array' => 'الأقسام يجب أن تكون مصفوفة',
            'body.sections.min' => 'يجب أن تحتوي الرسالة على قسم واحد على الأقل',
            'body.sections.*.title.required' => 'عنوان القسم مطلوب',
            'body.sections.*.title.string' => 'عنوان القسم يجب أن يكون نصاً',
            'body.sections.*.rows.required' => 'صفوف القسم مطلوبة',
            'body.sections.*.rows.array' => 'صفوف القسم يجب أن تكون مصفوفة',
            'body.sections.*.rows.min' => 'يجب أن يحتوي القسم على صف واحد على الأقل',
            // Quick reply type messages
            'body.options.required' => 'الخيارات مطلوبة لرسائل الرد السريع',
            'body.options.array' => 'الخيارات يجب أن تكون مصفوفة',
            'body.options.min' => 'يجب أن تحتوي الرسالة على خيار واحد على الأقل',
            'body.options.max' => 'يجب ألا تتجاوز الخيارات 10 خيارات',
            'body.options.*.id.required' => 'معرف الخيار مطلوب',
            'body.options.*.id.string' => 'معرف الخيار يجب أن يكون نصاً',
            'body.options.*.title.required' => 'عنوان الخيار مطلوب',
            'body.options.*.title.string' => 'عنوان الخيار يجب أن يكون نصاً',
        ];
    }
}
