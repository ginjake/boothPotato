<div>
    {{ __('商品URL') }}
    <input class="form-control" name="url" placeholder="boothの商品URL" value="{{ old('url', $gift->url ?? '') }}" type="url" maxlength="255" required>
</div>
<div class="mt-2">
    {{ __('メモ') }}
    <input class="form-control" name="memo" placeholder="衣装がアバター毎に分かれている場合などはここに記入" value="{{ old('memo', $gift->memo ?? '') }}" maxlength="2000">
</div>
<div class="mt-2">
    {{ __('欲しさ') }}
    <select name="priority" class="form-select">
        @foreach(GiftConstants::PRIORITY as $key => $label)
            <option value="{{ $key }}" @selected(old('priority', $gift->priority ?? 0) == $key)>{{ $label }}</option>
        @endforeach
    </select>
</div>
