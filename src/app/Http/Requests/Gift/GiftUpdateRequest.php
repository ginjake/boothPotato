<?php

namespace App\Http\Requests\Gift;

class GiftUpdateRequest extends BaseRequest
{
    public function authorize(): bool
    {
        return $this->user()->can('update-gift', $this->route('gift'));
    }
}
