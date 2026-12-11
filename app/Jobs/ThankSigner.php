<?php

namespace App\Jobs;

use App\Models\Entry;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Scalpels\Graft\Ported;

#[Ported(to: ['go', 'rust'], at: 'jobs/thank_signer.go')]
class ThankSigner implements ShouldQueue
{
    use Queueable;

    /**
     * Create a new job instance.
     */
    public function __construct(public Entry $entry) {}

    /**
     * Mark the entry as thanked.
     */
    public function handle(): void
    {
        $this->entry->forceFill(['thanked_at' => now(), 'thanked_by' => 'php'])->save();
    }
}
