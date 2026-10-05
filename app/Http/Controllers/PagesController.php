<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use Simpledynamic\Base\Controller\ControllerInterface;
use Simpledynamic\Integrations\Twig\TwigView;

/**
 * Контроллер раздела страниц
 */
class PagesController implements ControllerInterface
{
    /**
     * Поприветствовать
     *
     * Роут с путём '/' группы: на него выполняется перенаправление с базового пути.
     * Экшену не нужны внешние параметры, поэтому request не объявляется.
     *
     * @throws \ReflectionException
     */
    public function welcome(): void
    {
        echo new TwigView(template: 'welcome.php.twig')->render();
    }
}
