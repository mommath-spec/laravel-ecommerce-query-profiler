# GitHub Issues Backlog (EN / PL)

## 1) feat: add database storage driver for profiler logs

**EN**: Add first-class `database` storage driver with migration and configurable connection/table.

**PL**: Dodać pełny driver `database` do zapisu logów z migracją i konfigurowalnym połączeniem/tabelą.

## 2) feat: add before/after compare endpoint and UI

**EN**: Add `/query-profiler/compare/requests?before={id}&after={id}` endpoint with a clear delta report.

**PL**: Dodać endpoint `/query-profiler/compare/requests?before={id}&after={id}` z czytelnym raportem różnic.

## 3) test: add regression tests for compare and database storage

**EN**: Add feature tests for compare endpoint and integration tests for DB storage append/read.

**PL**: Dodać testy feature dla endpointu compare i testy integracyjne zapisu/odczytu w storage DB.

## 4) refactor: extract query normalization into dedicated class

**EN**: Move SQL parsing and table extraction to a dedicated analyzer to simplify `QueryAggregator`.

**PL**: Przenieść parsowanie SQL i ekstrakcję tabel do osobnej klasy analitycznej dla uproszczenia `QueryAggregator`.

## 5) perf: cap payload size and redact sensitive bindings

**EN**: Add payload truncation and optional sanitization for sensitive query binding values.

**PL**: Dodać limit wielkości payloadu i opcjonalną anonimizację wrażliwych wartości bindów.

## 6) docs: add ecommerce audit playbook

**EN**: Document a step-by-step optimization workflow for product index and order list pages.

**PL**: Opisać krok po kroku workflow optymalizacyjny dla listy produktów i listy zamówień.

## 7) chore: add GitHub Actions CI (tests + lint + static analysis)

**EN**: Add CI workflow running PHPUnit, Pint, and PHPStan on pull requests.

**PL**: Dodać workflow CI uruchamiający PHPUnit, Pint i PHPStan na pull requestach.
