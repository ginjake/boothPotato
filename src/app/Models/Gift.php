<?php

namespace App\Models;

use App\Constants\GiftConstants;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Gift extends Model
{
    use SoftDeletes;
    use HasFactory;
    protected $fillable = [
        'userId',
        'url',
        'priority',
        'memo',
        'completed',
    ];

    public function boothItemUrl(): ?string
    {
        // 古い登録データの HTTP リンクも HTTPS で開く。
        $url = preg_replace('~^http://~i', 'https://', $this->url);

        return preg_match(GiftConstants::ITEM_URL, $url, $matches)
            ? 'https://booth.pm/ja/items/'.$matches[1]
            : null;
    }

    /**
     * キャッシュ
     */
    public function giftCache()
    {
        return $this->hasOne(GiftCache::class, 'url', 'url');
    }
}
