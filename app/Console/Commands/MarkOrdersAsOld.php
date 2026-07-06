<?php

namespace App\Console\Commands;

use App\Models\Order;
use Carbon\Carbon;
use Illuminate\Console\Command;

class MarkOrdersAsOld extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'app:mark-orders-as-old';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Command description';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        Order::where('status', '!=', 'old')
            ->where(
                'created_at',
                '<=',
                Carbon::now()->subDays(10)
            )
            ->update(['status' => 'old']);

        $this->info('Old orders updated successfully.');
    }
}
