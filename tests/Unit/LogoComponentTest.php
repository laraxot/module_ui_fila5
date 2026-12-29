<?php

declare(strict_types=1);

namespace Modules\UI\Tests\Unit;

use Modules\UI\Tests\TestCase;
use Modules\Xot\Datas\MetatagData;
use PHPUnit\Framework\Assert;

uses(TestCase::class);

it('mostra il logo del marchio configurato, non un file fisso che non esiste', function (): void {
    $html = (string) $this->blade('<x-ui.logo />');
    $expected = MetatagData::make()->getBrandLogo();

    Assert::assertNotSame('', $expected);
    Assert::assertStringNotContainsString('images/logo.svg', $html);
    Assert::assertStringContainsString('src="'.e($expected).'"', $html);
    Assert::assertStringContainsString('class="h-10 w-auto"', $html);
});

it('usa le classi del chiamante al posto di quelle di serie', function (): void {
    $html = (string) $this->blade('<x-ui.logo class="h-7 fill-current" />');

    Assert::assertStringContainsString('class="h-7 fill-current"', $html);
    Assert::assertStringNotContainsString('h-10', $html);
});
