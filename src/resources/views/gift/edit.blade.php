@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">
            @include('components.validation')
            <form method="POST" action="{{ route('gift.update', $gift) }}">
                @csrf
                <div class="card">
                    <div class="card-header">{{ __('欲しいモノ登録') }}</div>

                    <div class="card-body">
                        @include('gift.components.form')
                        <button type="submit" class="btn btn-primary mt-2 form-control">変更</button>
                    </div>
                </div>
            </form>
            <form method="POST" action="{{ route('gift.destroy', $gift) }}">
                @csrf
                @method('DELETE')
                <button type="submit" class="btn btn-danger mt-2 form-control">削除</button>
            </form>
        </div>
    </div>
</div>
@endsection
