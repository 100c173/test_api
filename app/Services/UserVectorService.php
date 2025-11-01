<?php

namespace App\Services;

use App\Models\Interaction;
use Illuminate\Support\Facades\DB;

class UserVectorService
{
    public function computeForUser($userId, $limit = 10)
    {
        $productIds = Interaction::where('user_id', $userId)
            ->whereNotNull('product_id')
            ->whereIn('action', ['view', 'order'])
            ->orderByDesc('created_at')->limit($limit)->pluck('product_id')->unique()->toArray();

        if (empty($productIds)) return null;

        $rows = DB::table('embeddings')->where('type', 'product')->whereIn('ref_id', $productIds)->get();
        $vectors = [];
        foreach ($rows as $r) $vectors[] = json_decode($r->vector, true);
        if (empty($vectors)) return null;
        return self::averageVectors($vectors);
    }

    private function averageVectors(array $vectors): array
    {
        $count = count($vectors);
        if ($count === 0) return [];
        $len = count($vectors[0]);
        $sum = array_fill(0, $len, 0.0);
        foreach ($vectors as $v) {
            for ($i = 0; $i < $len; $i++) $sum[$i] += $v[$i];
        }
        for ($i = 0; $i < $len; $i++) $sum[$i] /= $count;
        return $sum;
    }
}
