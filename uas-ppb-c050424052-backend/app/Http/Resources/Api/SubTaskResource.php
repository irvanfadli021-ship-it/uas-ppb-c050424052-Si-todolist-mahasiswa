<?php

namespace App\Http\Resources\Api;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class SubTaskResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'judul_subtask' => $this->judul_subtask,
            'urutan' => $this->urutan,
            'is_selesai' => (bool) $this->is_selesai,
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
        ];
    }
}
