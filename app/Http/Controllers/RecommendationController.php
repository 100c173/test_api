<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Services\UserVectorService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class RecommendationController extends Controller
{
    public function recommend(Request $req, UserVectorService $uvs)
    {
        $user = $req->user();
        $userVector = $uvs->computeForUser($user->id, 10);
        if (!$userVector) return response()->json(['recommended' => []]);

        $rows = DB::table('embeddings')->where('type', 'product')->get();
        $scores = [];
        foreach ($rows as $r) {
            $vec = json_decode($r->vector, true);
            $score = self::cosineSimilarity($userVector, $vec);
            $scores[] = ['ref_id' => $r->ref_id, 'score' => $score];
        }
        usort($scores, fn($a, $b) => $b['score'] <=> $a['score']);
        $top = array_slice($scores, 0, 10);
        $productIds = array_map(fn($s) => $s['ref_id'], $top);
        $products = Product::whereIn('id', $productIds)->get()->keyBy('id');
        $orderedProducts = array_map(fn($t) => $products[$t['ref_id']] ?? null, $top);
        return response()->json(['recommended' => array_values($orderedProducts)]);
    }

    private function cosineSimilarity(array $a, array $b): float
    {
        $dot = 0.0;
        $na = 0.0;
        $nb = 0.0;
        $len = min(count($a), count($b));
        for ($i = 0; $i < $len; $i++) {
            $dot += $a[$i] * $b[$i];
            $na += $a[$i] * $a[$i];
            $nb += $b[$i] * $b[$i];
        }
        if ($na == 0 || $nb == 0) return 0.0;
        return $dot / (sqrt($na) * sqrt($nb));
    }
}
