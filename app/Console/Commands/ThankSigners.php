<?php

namespace App\Console\Commands;

use App\Jobs\ThankSigner;
use App\Models\Entry;
use Illuminate\Console\Attributes\Description;
use Illuminate\Console\Attributes\Signature;
use Illuminate\Console\Command;

#[Signature('guestbook:thank')]
#[Description('Queue a thank-you for every entry not thanked yet')]
class ThankSigners extends Command
{
    /**
     * Dispatch a ThankSigner job for each unthanked entry.
     */
    public function handle(): int
    {
        $entries = Entry::query()->whereNull('thanked_at')->get();

        $entries->each(fn (Entry $entry) => ThankSigner::dispatch($entry));

        $this->line("Queued {$entries->count()} thank-you jobs.");

        return self::SUCCESS;
    }
}
