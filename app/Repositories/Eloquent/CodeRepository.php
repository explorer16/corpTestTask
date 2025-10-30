<?php

namespace App\Repositories\Eloquent;

use App\Repositories\Interfaces\CodeRepositoryInterface;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;

class CodeRepository implements CodeRepositoryInterface
{
    public function saveSecondCode()
    {
        Cache::put('second_part_of_code', request('part2'));
    }
}
