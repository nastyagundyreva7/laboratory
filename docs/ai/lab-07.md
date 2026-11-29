# AI log — лабораторная работа 7

**Фокус:** сервисы и Dependency Injection. `CoinAwardCalculator`, `WalletService`, `ProfitabilityService`, `CoinBonusPolicyResolver` и три стратегии бонуса (обычное, научно-образовательное, волонтёрское мероприятие) отделяют расчёты и операции кошелька от контроллеров; зависимости внедряются через конструктор и autowiring. Начисление/списание проверяет положительные значения и достаточность баланса; недопустимое действие вызывает domain exception.

**Проверка:** `debug:container`, `debug:container WalletService`, `lint:yaml config`, PHPUnit. Unit-тесты покрывают начисление, бонус и граничные значения. Запуск тестов в среде без vendor не выполнялся.
