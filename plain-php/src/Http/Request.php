<?php
declare(strict_types=1);
namespace Rudcoin\Http;
final readonly class Request {
    public function __construct(public string $method, public string $path, public array $query) {}
    public static function fromGlobals(): self { $uri=parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/'; return new self(strtoupper($_SERVER['REQUEST_METHOD'] ?? 'GET'),$uri,$_GET); }
}
