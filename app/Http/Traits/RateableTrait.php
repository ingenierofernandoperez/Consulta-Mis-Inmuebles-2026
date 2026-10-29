<?php

namespace App\Http\Traits;
use App\Models\User;
use Illuminate\Support\Facades\Validator;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Collection;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;

trait RateableTrait
{
    public function index() {
        $users = User::all();
        return view('home')->with(compact('employee'));
    }
}
