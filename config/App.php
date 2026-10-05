<?php

declare(strict_types=1);

namespace Config;

use Simpledynamic\Services\Configuration\Config;

/**
 * Конфигурация приложения
 */
class App extends Config
{
    /**
     * @var array<string, array<array-key, mixed>|scalar|null>
     */
    #[\Override]
    protected static array $local = [
        'locale' => 'en',
        'commands' => [
            'migrate:create-db' => \App\Console\Migration\CreateDatabase::class,
            'migrate:run' => \App\Console\Migration\Run::class,
            'migrate:rollback' => \App\Console\Migration\Rollback::class,
        ],
        'providers' => [
            \Framework\Providers\AppServiceProvider::class,
        ],
        'twig_extensions' => [],
        'twig_path' => __DIR__ . '/../public/twig',
    ];

    #[\Override]
    protected static string $filename = '';
}
