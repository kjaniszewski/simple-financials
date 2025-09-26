
---

## Spis treści
- [Wymagania wstępne](#wymagania-wstępne)
- [Szybki start (bez Dockera)](#szybki-start-bez-dockera)
- [Szybki start (Docker/Docker Compose)](#szybki-start-dockerdocker-compose)
- [Migracje i dane startowe (fixtures)](#migracje-i-dane-startowe-fixtures)
- [Komenda: generowanie ostrzeżeń](#komenda-generowanie-ostrzeżeń)
- [Architektura i decyzje projektowe](#architektura-i-decyzje-projektowe)
- [Model domenowy i reguły](#model-domenowy-i-reguły)
- [Standardy kodu i analiza statyczna](#standardy-kodu-i-analiza-statyczna)
- [Testy](#testy)
- [Gałąź i PR/MR](#gałąź-i-prmr)
- [Założenia i uproszczenia](#założenia-i-uproszczenia)
- [Troubleshooting](#troubleshooting)

---

## Wymagania wstępne
- **PHP**: 8.2+
- **Composer**
- **Baza danych**: MySQL 8+ (lokalnie lub w Dockerze)
- **Doctrine ORM**: 2.16 (projekt używa **YAML** do mapowania encji)
- Aplikacja znajduje się w folderze **php** i w nim należy wykonywać wszystkie komendy composer i bin/console
---

## Szybki start (bez Dockera)

1) Sklonuj repo i zainstaluj zależności:
```bash
composer install
```

2) Skonfiguruj połączenie do bazy w `.env.local`:
```dotenv
DATABASE_URL="mysql://user:password@127.0.0.1:3306/simple_financials?serverVersion=8.0"
```

3) Wygeneruj schemat i załaduj dane startowe:
```bash
bin/console doctrine:database:create --if-not-exists
bin/console doctrine:migrations:migrate -n
bin/console doctrine:fixtures:load -n
```

---

## Szybki start (Docker/Docker Compose)

1) Uruchom kontener bazodanowy:
```bash
cd docker
docker compose up -d
```

2) Wejdź do katalogu PHP i zainstaluj wymagane pakiety:
```bash
cd ../php
composer install
```

3) Skonfiguruj połączenie do bazy w `.env.local`:
```dotenv
DATABASE_URL="mysql://symfony:symfony@127.0.0.1:3306/symfony?serverVersion=8.0"
```

Pamiętaj, aby połącznie posiadało takie same dane do bazy jak te zdefiniowane w docker/docker-compose.yml

4Migracje + fixtures:
```bash
bin/console doctrine:migrations:migrate -n
bin/console doctrine:fixtures:load -n
```

---

## Komenda: generowanie ostrzeżeń

Uruchom:
```bash
bin/console app:warnings:generate
```

---

## Architektura i decyzje projektowe

### Moduły i warstwy
- `Core` (ostrzeżenia, wspólne mechanizmy)
- `Finance` (kontrahenci, faktury, budżety)
- Warstwy:
  - **Domain** (agregaty, VO, interfejsy repozytoriów)
  - **Application** (use-case’y / generatory ostrzeżeń, raport)
  - **Infrastructure** (Doctrine: repozytoria, typy DBAL, mapowania YAML; CLI)

### Najważniejsze decyzje
- **VO ID** (np. `ContractorId`, `InvoiceId`, `BudgetId`, `WarningId`) – UUID v4
- **Money** przechowywany w groszach jako `BIGINT` (`money_minor`), co upraszcza arytmetykę i unika błędów binarnych.
- **Soft delete**: każde agregaty mają `deletedAt`; repozytoria filtrują `IS NULL`.
- **Transakcje**: port `TransactionalSession` z implementacją na Doctrine (`wrapInTransaction`), każdy generator działa w swojej transakcji.
- **Konfiguracja mapowań**: Aby zachować czystość domeny, mapowania zostały skonfigurowane w plikach **YAML** (`*.orm.yml`) w `config/packages/doctrine/`

---

## Standardy kodu i analiza statyczna

- **PSR-12** – formatowanie i style.
- **PHP-CS-Fixer** lub **PHP_CodeSniffer**:
  ```bash
  composer cs-check
  composer cs-fix
  ```
- **PHPStan**:
  ```bash
  composer analyse
  ```

---

## Założenia i uproszczenia

- **Waluta**: celowo ignorowana (wymóg zadania). Liczymy w minor units.
- **Brak API HTTP** – jedynie CLI do demonstracji use-case’ów.
- **Brak event store** – agregaty mają hook na eventy, ale nie używamy ich w tym zadaniu.
- **Brak testów** – uproszczenie intencjonalne spowodowane dość prostą domeną

---
