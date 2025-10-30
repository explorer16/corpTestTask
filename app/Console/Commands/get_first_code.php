<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;

class get_first_code extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'app:get_first_code';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Sending request to endpoint';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $response = Http::post(env('ENDPOINT_CODE'), [
            'msg' => env('ENDPOINT_MESSAGE'),
            'url' => env('APP_URL') . '/endpoint'
        ])->json();
logger($response);
        Cache::put('first_part_of_code', $response['part1']);
        $this->info('Первая часть кода получена ' . $response['part1']);
    }
}
