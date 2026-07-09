<?php

namespace App\Http\Resources\Api;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class MahasiswaResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'nim' => $this->nim,
            'no_hp' => $this->no_hp,
            'kampus' => $this->kampus,
        ];
    }
}
