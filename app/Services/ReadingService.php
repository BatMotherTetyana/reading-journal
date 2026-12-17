<?php

namespace App\Services;

use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

class ReadingService
{
    public function save(array $data): array
    {
        // обчислюємо кількість сторінок за годину й округлюємо до сотих
        $data['speed'] = round($data['pages'] * 60 / $data['minutes'], 2);
        // додаємо запис разом з обчисленою швидкістю
        DB::table('readings')->insert($data);

        return $data;
    }

    public function latest(): Collection
    {
        // беремо до 10 записів із найбільшими id, решта залишається в базі
        return DB::table('readings')->orderByDesc('id')->limit(10)->get();
    }
}
