<?php

namespace Scandiweb;

interface Website
{
    public function getDefaultRoute(): string;
    public function getController(string $controllerName): ?object;
    public function getLayoutVariables(): array;
}
