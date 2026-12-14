<?php
namespace App\Http\Services;

use App\Models\Category;
use App\Models\Gift;
use App\Models\GiftCache;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Illuminate\Http\Client\ConnectionException;

class BoothContentCacheService
{
    public function updateAndGetCache(Gift $gift)
    {
        if ($this->checkCache($gift->giftCache)) {
            $itemUrl = $gift->boothItemUrl();
            if (!$itemUrl || !Cache::add('booth:refresh:'.sha1($gift->url), true, 60)) {
                return $gift->giftCache;
            }

            $saveData = $this->reloadCache($gift->url, $itemUrl);
            if (isset($saveData)) {
                $gift->setRelation('giftCache', GiftCache::updateOrCreate(['url' => $gift->url], $saveData));
            }
        }
        return $gift->giftCache;
    }

    /**
     * キャッシュが有効か確認
     *
     * @param  ?GiftCache  $giftCache
     *
     * @return bool
     */
    public function checkCache(?GiftCache $giftCache) :bool
    {
        return !$giftCache || $giftCache->updated_at->lt(now()->subDays(3));
    }

    private function reloadCache(string $url, string $combinedUrl): ?array
    {
        try {
            $response = Http::withoutRedirecting()->connectTimeout(2)->timeout(5)->get($combinedUrl.'.json');
        } catch (ConnectionException) {
            return null;
        }

        if ($response->ok()) {
            $content = $response->object();
            if (!isset($content->category->id, $content->category->name, $content->category->url,
                $content->name, $content->images[0]->original)) {
                return null;
            }

            try {
                Category::firstOrCreate(
                    [
                        'id' => $content->category->id
                    ],
                    [
                        'id' => $content->category->id,
                        'name' => $content->category->name,
                        'url' => $content->category->url
                    ],
                );
            } catch (\Exception $e) {
                return null;
            }

            return [
                'categoryId' => $content->category->id,
                'url' => $url,
                'boothUrl' => $combinedUrl,
                'title' => $content->name,
                'price' => $content->variations[0]->price ?? null,
                'image' => $content->images[0]->original,
                'description' => $content->description ?? '',
            ];
        } else {
            return null;
        }
    }
}
