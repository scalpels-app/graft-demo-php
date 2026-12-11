<?php

namespace App\Console\Commands;

use App\Models\Entry;
use Illuminate\Console\Attributes\Description;
use Illuminate\Console\Attributes\Signature;
use Illuminate\Console\Command;
use Scalpels\Graft\Ported;

#[Signature('guestbook:stats')]
#[Description('Show how many people signed the guestbook')]
#[Ported(to: ['go', 'rust'], at: 'commands/guestbook_stats.go')]
class GuestbookStats extends Command
{
    /**
     * Print the number of entries, how many were thanked, and the latest signer.
     */
    public function handle(): int
    {
        $this->line('Entries: '.Entry::query()->count());
        $this->line('Thanked: '.Entry::query()->whereNotNull('thanked_at')->count());
        $this->line('Latest:  '.(Entry::query()->latest('id')->value('name') ?? 'none'));
        $this->line('Runtime: PHP '.PHP_VERSION);

        return self::SUCCESS;
    }
}
