<?php

namespace RiderCore;

interface MiddlewareInterface
{
    public function handle(Request $request, Response $response, ?string $param = null): bool;
}
