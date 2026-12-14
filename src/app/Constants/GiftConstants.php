<?php
namespace App\Constants;

class GiftConstants
{
    public const ITEM_URL = '~\Ahttps://(?:[a-z0-9][a-z0-9-]{0,62}\.)?booth\.pm/(?:[a-z]{2}(?:-[a-z]{2})?/)?items/([0-9]{1,20})/?\z~i';

    public const PRIORITY = [
        0 => 'すごく欲しい',
        1 => '欲しい',
        2 => '気になる',
        3 => '面白そう',
        4 => '着て欲しいなら',
    ];
}
