<?php

declare(strict_types=1);
use BladeUI\Icons\Exceptions\SvgNotFound;

it('renders a lucide icon through the blade icons factory', function (): void {
    $html = svg('lucide-settings')->toHtml();

    expect($html)->toContain('<svg');
});

it('renders an unknown icon as an exception instead of empty output', function (): void {
    svg('lucide-this-icon-does-not-exist')->toHtml();
})->throws(SvgNotFound::class);
