<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class ProposalKpFormResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     */
    public function toArray($request): array
    {
        return [
            'kpCase'                    => $this->resource['kpCase'],
            'proposal'                  => $this->resource['proposal'],
            'canUploadProposal'         => $this->resource['canUploadProposal'] ?? null,
            'uploadProposalBlockReason' => $this->resource['uploadProposalBlockReason'] ?? null,
            'dosenName'                 => $this->resource['dosenName'],
            'isProposalApproved'        => $this->resource['isProposalApproved'],
            'proposalStatus'            => $this->resource['proposalStatus'],
        ];
    }
}
