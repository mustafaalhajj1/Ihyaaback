<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class FairEditionPublisherResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id'             => $this->id,
            'status'         => $this->status,
            'booth_number'   => $this->booth_number,
            'contract_date'  => $this->contractBooking_date,
            'attachments'    => $this->attachments,
            'publisher'      => [
                'id'   => $this->publisher_id,
                'name' => $this->publisher ? $this->publisher->name : 'N/A',
            ],
            'fair_edition'   => [
                'id'   => $this->edition_id,
                'year' => $this->fairEdition ? $this->fairEdition->year : 'N/A',
            ],
        ];
    }
}