<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;

class send_full_code extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'app:send_full_code';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Sending full code to endpoint';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $first_part = Cache::get('first_part_of_code');
        $second_part = Cache::get('second_part_of_code');

        if (!$second_part)
        {
            $this->info('Отсутствует вторая половина кода');
            return;
        }

        $code = $first_part . $second_part;

        $response = Http::get(env('ENDPOINT_CODE') . '?code=' . $code);
        $this->info($response->json()['msg']);
    }
}
