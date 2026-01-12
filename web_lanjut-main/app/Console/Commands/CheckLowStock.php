<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Produk;
use Illuminate\Support\Facades\Log;

class CheckLowStock extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'produk:check-low-stock {--notify : Log/notify about low stock items}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Check produk stock against low_stock_threshold and report low-stock items.';

    /**
     * Execute the console command.
     *
     * @return int
     */
    public function handle()
    {
        $this->info('Scanning produk for low stock...');

        $low = Produk::whereColumn('stok', '<=', 'low_stock_threshold')
            ->orderBy('stok', 'asc')
            ->get();

        if ($low->isEmpty()) {
            $this->info('No low-stock products found.');
            return 0;
        }

        $count = $low->count();
        $this->warn("Found {$count} low-stock product(s):");

        foreach ($low as $p) {
            $line = "[ID: {$p->id}] {$p->nama_produk} — stok: {$p->stok} (threshold: {$p->low_stock_threshold})";
            $this->line($line);

            // Basic logging (could be expanded to mailing/notifications)
            Log::warning('Low stock detected: ' . $line);
        }

        if ($this->option('notify')) {
            // Future: send mail/Slack/webhook. For now just info and log.
            $this->info('Notifications option is enabled — implement mail/webhook as needed.');
        }

        return 0;
    }
}
