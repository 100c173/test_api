<?php

namespace App\Console\Commands;

use App\Models\Product;
use App\Services\EmbeddingService;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

class GenerateProductEmbeddings extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'app:generate-product-embeddings';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Generate embeddings for products';

    /**
     * Execute the console command.
     */
    public function handle(EmbeddingService $embed)
    {
        Product::chunk(100, function ($products) use ($embed) {
            foreach ($products as $p) {
                $text = $p->name . ' | ' . ($p->description ?? '');
                $vector = $embed->embedText($text);

                if ($vector) {
                    DB::table('embeddings')->updateOrInsert(
                        ['type' => 'product', 'ref_id' => $p->id],
                        [
                            'vector' => json_encode($vector),
                            'metadata' => json_encode([
                                'name' => $p->name,
                                'product_id' => $p->id,
                                'price' => $p->price
                            ]),
                            'updated_at' => now()
                        ]
                    );
                    $this->info("Embedding generated for product: {$p->id}");
                }
                 else {
                    $this->error("Failed to generate embedding for product: {$p->id}");
                }
            }
        });
        $this->info('Process completed');
    }
}
