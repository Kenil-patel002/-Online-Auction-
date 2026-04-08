<?php

namespace App\Console\Commands;
use App\Models\Auctions;
use Illuminate\Console\Command;
use Carbon\Carbon;

class UpdateAuctionStatus extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'app:update-auction-status';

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
        $now = Carbon::now();

    // Active auctions
    Auctions::where('start_time', '<=', $now)
        ->where('end_time', '>', $now)
        ->update(['status' => 'active']);

    // Completed auctions
    Auctions::where('end_time', '<=', $now)
        ->update(['status' => 'completed']);

    // Upcoming auctions
    Auctions::where('start_time', '>', $now)
        ->update(['status' => 'upcoming']);

    $this->info('Auction status updated successfully!');
    }
}
