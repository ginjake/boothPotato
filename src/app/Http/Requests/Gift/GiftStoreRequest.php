<?php

namespace App\Http\Requests\Gift;

class GiftStoreRequest extends BaseRequest
{
    public function authorize(): bool
    {
        return $this->user() !== null;
    }
}
