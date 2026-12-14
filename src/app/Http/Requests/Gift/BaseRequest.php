<?php
namespace App\Http\Requests\Gift;

use App\Constants\GiftConstants;
use Illuminate\Validation\Rule;
use Illuminate\Foundation\Http\FormRequest;

class BaseRequest extends FormRequest
{
    public function rules(): array
    {
        $unique = Rule::unique('gifts', 'url')->where('userId', $this->user()->id);
        if ($gift = $this->route('gift')) {
            $unique->ignore($gift);
        }

        return [
            'url' => ['bail', 'required', 'string', 'max:255', 'regex:'.GiftConstants::ITEM_URL, $unique],
            'priority' => ['required', 'integer', Rule::in(array_keys(GiftConstants::PRIORITY))],
            'memo' => ['nullable', 'string', 'max:2000'],
        ];
    }

    /**
     * エラーメッセージの返却
     *
     * @return array
     */
    public function messages()
    {
        return [
            'url.string' => ':attributeはURLにしてください。',
            'url.unique' => '既に登録されている商品のようです',
            'url.regex' => ':attributeの形式が間違っています。',
        ];
    }
}
