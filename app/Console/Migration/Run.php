<?php

declare(strict_types=1);

namespace App\Console\Migration;

use Simpledynamic\Integrations\Eloquent\MigrationRepository;
use Simpledynamic\Services\CLI\Command;

/**
 * Команда накатывающая новые миграции
 * migrate:run
 */
class Run extends Command
{
    #[\Override]
    protected static string $description = 'Накатывает новые миграции.';

    public function handle(MigrationRepository $repository): void
    {
        $repository->run();
    }
}
