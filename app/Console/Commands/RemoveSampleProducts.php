<?php

namespace App\Console\Commands;

use App\Models\Item;
use Database\Seeders\SampleProductsSeeder;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

class RemoveSampleProducts extends Command
{
    protected $signature = 'shop:remove-samples {--force : Skip the confirmation prompt}';

    protected $description = 'Remove the demo perfumes added by SampleProductsSeeder (items with orders are kept)';

    public function handle(): int
    {
        $samples = collect(SampleProductsSeeder::products());

        $items = Item::query()
            ->where(function ($query) use ($samples) {
                foreach ($samples as $sample) {
                    $query->orWhere(fn ($q) => $q->where('item', $sample['item'])->where('brand', $sample['brand']));
                }
            })
            ->get();

        if ($items->isEmpty()) {
            $this->info('No sample products found.');

            return self::SUCCESS;
        }

        $ordered = DB::table('customer_orders')->whereIn('item_id', $items->pluck('id'))->distinct()->pluck('item_id');
        $removable = $items->reject(fn ($item) => $ordered->contains($item->id));

        if ($ordered->isNotEmpty()) {
            $this->warn($ordered->count() . ' sample product(s) appear in customer orders and will be kept:');
            $items->whereIn('id', $ordered)->each(fn ($item) => $this->line('  - #' . $item->id . ' ' . $item->brand . ' ' . $item->item));
        }

        if ($removable->isEmpty()) {
            $this->info('Nothing to remove.');

            return self::SUCCESS;
        }

        if (!$this->option('force') && !$this->confirm('Delete ' . $removable->count() . ' sample product(s)?', true)) {
            return self::SUCCESS;
        }

        Item::whereIn('id', $removable->pluck('id'))->delete();

        $this->info('Removed ' . $removable->count() . ' sample product(s). Image files in public/assets/image were left in place.');

        return self::SUCCESS;
    }
}
