<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Gate;
use App\Models\Gift;
use App\Http\Requests\Gift\GiftUpdateRequest;
use App\Http\Requests\Gift\GiftStoreRequest;

class GiftController extends Controller
{
    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        $this->middleware('auth');
    }


    public function create()
    {
        return view('gift.create');
    }

    public function edit(Gift $gift)
    {
        if (! Gate::allows('update-gift', $gift)) {
            abort(403);
        }
        return view('gift.edit', ['gift' => $gift]);
    }

    public function update(GiftUpdateRequest $request, Gift $gift)
    {
        $gift->update($request->validated());
        return redirect()->route('home');
    }

    public function store(GiftStoreRequest $request)
    {
        $value = $request->validated();
        $value['userId'] = Auth::user()->id;
        Gift::create($value);
        return redirect()->route('home');
    }

    public function destroy(Gift $gift)
    {
        if (! Gate::allows('update-gift', $gift)) {
            abort(403);
        }
        $gift->delete();
        return redirect()->route('home');
    }
}
