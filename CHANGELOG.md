# Changelog

## 1.2.0

- `Kaly\Time\CivilDateInterface`, `Kaly\Time\CivilTimeOfDayInterface` and
  `Kaly\Time\CivilDateTimeInterface` describe wall-clock values that native PHP
  cannot distinguish from instants. Canonical forms are `YYYY-MM-DD`,
  `HH:MM:SS[.f]` and `YYYY-MM-DDTHH:MM:SS[.f]`, with years `0001`-`9999`, no
  offset and no timezone.
- `Kaly\Time\ParsableCivilDateInterface`,
  `ParsableCivilTimeOfDayInterface` and
  `ParsableCivilDateTimeInterface` add `parse(string $value): ?static`. Parsing
  is a separate capability: a consumer that only reads a value does not need it.
  `parse()` returns `null` for every invalid value and never throws for it.
  Implementations declare `?static`, which PHP 8.3 and 8.4 require even on a
  final class.
- `Kaly\Money\MoneyInterface` describes an exact amount in major currency units
  as a canonical decimal string, plus a three-letter uppercase ISO 4217 code.
  It defines no arithmetic, rounding or conversion, ships no implementation and
  checks no currency registry.
- The package now positions itself as framework-independent contracts that
  complement native types and PSRs, with an explicit admission policy. The
  autoload adds `Kaly\Time` and `Kaly\Money`.

## 1.1.0

- `Kaly\View\RendererInterface`, `Kaly\View\TemplateLocatorInterface` and
  `Kaly\View\TemplatePathRegistryInterface`, extracted from `lekoala/kaly`.
  `render()` takes the page's data and the render's shared capabilities as two
  arrays (`render(string $template, array $data = [], array $shared = [])`).
  The environment object that carried the capabilities in Kaly 0.8 is not
  published here. Kaly 0.9 removes its own copies and requires this version.
- `$shared` is scoped to one render and is never retained for the next one. At
  the entry of the render, the shared value wins over a page value of the same
  name, whatever the engine's own precedence. Composed scopes (layouts,
  partials, components) keep the engine's scoping rule.
- `TemplateLocatorInterface::has()` uses the same resolution as `render()`
  (namespaces, fallbacks, extensions) and concerns the requested template only.
  A renderer that cannot answer faithfully does not implement it.
- `Kaly\Task\TaskDispatcher` and `Kaly\Task\ScheduledTaskDispatcher` now live
  under `src/Task/`, next to `src/View/`. Their namespaces do not change.
- No exception contract and no official adapter: rendering failures stay the
  engine's own. The published signatures, including parameter names, are frozen
  by `tests/contracts.php`.

## 1.0.0

- `Kaly\Task\TaskDispatcher` and `Kaly\Task\ScheduledTaskDispatcher`, extracted
  unchanged from `lekoala/kaly` 0.6.
