<?php
declare(strict_types=1);
namespace Rudcoin\Repository;
interface StudentRepositoryInterface { public function findByEmail(string $email): ?array; public function all(): array; public function withoutRegistrations(): array; public function topWalletBalances(int $limit=5): array; }
