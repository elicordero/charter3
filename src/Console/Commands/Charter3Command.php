<?php

declare(strict_types=1);

namespace Charter3\Charter3\Console\Commands;

use Illuminate\Console\Command;

class Charter3Command extends Command
{
    /**
     * The command signature.
     */
    protected $signature = 'charter3:placeholder';

    /**
     * The command description.
     */
    protected $description = 'Placeholder Artisan command shipped by the package charter3.';

    /**
     * Execute the console command.
     */
    public function handle(): int
    {
        $this->line('Charter3 placeholder command executed.');

        return self::SUCCESS;
    }
}
