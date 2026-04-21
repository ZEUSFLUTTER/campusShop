<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;

class ArchiveOldListings extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'app:archive-old-listings';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Archive listings older than 30 days';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $count = \App\Models\Listing::where('status', \App\Enums\ListingStatus::PUBLIE)
            ->where('created_at', '<', now()->subDays(30))
            ->update(['status' => \App\Enums\ListingStatus::ARCHIVE]);

        $this->info("{$count} listings have been archived.");
    }
}
