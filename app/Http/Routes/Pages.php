<?php

declare(strict_types=1);

namespace App\Http\Routes;

use App\Http\Controllers\PagesController;

/**
 * Группа роутов раздела страниц
 *
 * Ключи роутов хранят путь без ключа группы: группа 'pages' сопоставляется с
 * префиксом пути '/pages', который задаётся ключом группы в конфигурации роутов.
 */
class Pages
{
    /**
     * Получить роуты
     *
     * Порядок важен: маршрут с PATH-параметром объявлен последним, чтобы не
     * перехватывать более конкретные пути.
     *
     * @return array<string, array{method: string, action: array<string, string>}>
     */
    public static function getRoutes(): array
    {
        return [
            '/' => [
                'method' => 'GET',
                'action' => [
                    'class' => PagesController::class,
                    'method' => 'welcome',
                ],
            ],
        ];
    }
}
