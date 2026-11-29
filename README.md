# Kaly Contracts

Small, stable, framework-independent PHP contracts for concepts not covered by
native PHP types or existing PSR standards.

Originally extracted from the [Kaly](https://github.com/lekoala/kaly) ecosystem,
these contracts are designed to be useful in any PHP application, regardless of
its framework. They provide a shared vocabulary for interoperability without
prescribing implementations, infrastructure or application architecture.

Use them with Kaly, Symfony, Laravel, standalone PHP applications or your own
libraries.

## Design principles

- **Complement existing standards.** Prefer native PHP types and PSR interfaces
  wherever they already express the required contract.
- **Framework independence.** No dependency on Kaly or any other framework.
- **Contracts, not implementations.** Applications and libraries remain free to
  choose their own implementations.
- **Minimal semantic surface.** Each interface describes only what independent
  consumers need to know.
- **Demand-driven additions.** New contracts must address demonstrated
  interoperability needs, not hypothetical use cases.
- **Long-term stability.** Public signatures and documented semantics are
  treated as compatibility guarantees.

The package depends only on PHP.

Kaly Contracts is not a PHP-FIG standard. It provides independently maintained
conventions intended to complement the existing PHP interoperability ecosystem.

## Domains

Each domain owns its source directory and namespace:

```
src/
  Task/   -> Kaly\Task     task dispatching
  View/   -> Kaly\View     template rendering
  Time/   -> Kaly\Time     civil dates, times and date-times
  Money/  -> Kaly\Money    exact monetary amounts
```

| Domain | Interfaces |
|---|---|
| `Kaly\Task` | `TaskDispatcher`, `ScheduledTaskDispatcher` |
| `Kaly\View` | `RendererInterface`, `TemplateLocatorInterface`, `TemplatePathRegistryInterface` |
| `Kaly\Time` | `CivilDateInterface`, `CivilTimeOfDayInterface`, `CivilDateTimeInterface`, and their parsable variants |
| `Kaly\Money` | `MoneyInterface` |

## Tasks

| Interface | Role |
|---|---|
| `Kaly\Task\TaskDispatcher` | Submits an invocable task under the guarantees of the implementation |
| `Kaly\Task\ScheduledTaskDispatcher` | Adds an absolute lower bound on execution (`?DateTimeImmutable $notBefore`) |

## Views

| Interface | Role |
|---|---|
| `Kaly\View\RendererInterface` | Renders a template with the page's data and the render's shared capabilities |
| `Kaly\View\TemplateLocatorInterface` | Optional capability: tells whether a template exists, with the same resolution as `render()` |
| `Kaly\View\TemplatePathRegistryInterface` | Optional capability: registers a template path per namespace |

`RendererInterface::render()` receives the page's data and the render's shared
capabilities as two separate arrays. `$shared` is scoped to one render: it is
never retained for the next one, and at the entry of the render a name present
in both arrays resolves to the shared value. Kaly's dispatcher rejects such a
collision before calling; the renderer applies the rule for direct calls. What
a composed template scope (layout, partial, component) receives stays the
engine's own scoping rule.

The contract standardizes the call Kaly makes, not the engine behind it:
configuration, template name resolution, composed-scope rules and rendering
failures stay the engine's own. It is therefore usable with engines that expose
a two-argument renderer (the Schranz Templating prototype and the PSR template
renderer proposal), and with engines whose data lives on a view object
(Tempest) or whose common parameters follow another precedence (Yii); each
needs a small bridge, none needs a change here.

The third argument is the deliberate difference: page data and the render's
shared capabilities travel separately, so a capability is never silently
replaced by page data. `has()` and `setPath()` are optional because not every
engine can answer them faithfully. Rendering exceptions stay engine-specific:
this package publishes no exception contract.

This package ships no adapter: a bridge belongs to the integration that needs
it. It conflicts with `lekoala/kaly` below 0.9, which still ships the task and
view interfaces itself.

## Time

Native PHP cannot express "a day" or "a wall-clock time": `DateTimeImmutable`
always carries an instant and, implicitly, a timezone. These contracts do.

| Interface | Canonical `toString()` |
|---|---|
| `Kaly\Time\CivilDateInterface` | `YYYY-MM-DD` |
| `Kaly\Time\CivilTimeOfDayInterface` | `HH:MM:SS[.f]`, 1 to 9 fraction digits |
| `Kaly\Time\CivilDateTimeInterface` | `YYYY-MM-DDTHH:MM:SS[.f]` |

Common semantics: years `0001`-`9999`, ASCII digits only, no offset, no
timezone and no leap second. `toString()` always includes seconds and drops
trailing fraction zeros. A value is a wall-clock reading, never an instant.

Each interface has an optional parsable variant, so a consumer can build the
value from its HTTP representation without knowing the implementation:

| Interface | Accepted by `parse()` |
|---|---|
| `ParsableCivilDateInterface` | `YYYY-MM-DD` |
| `ParsableCivilTimeOfDayInterface` | `HH:MM`, `HH:MM:SS`, `HH:MM:SS.f{1,9}` |
| `ParsableCivilDateTimeInterface` | `<date>T` + one of the time forms |

`parse()` returns `null` for every invalid value, including `0000-01-01`, an
impossible calendar day, an offset, a space separator or surrounding
whitespace. It never throws for a received value. Implementations declare
`?static`, not `?self`: PHP 8.3 and 8.4 reject the narrower return type even on
a final class.

Parsing is a separate capability because a formatter or a template only needs
to read a value, while an input mapper needs to build one.

## Money

`Kaly\Money\MoneyInterface` describes an exact amount in a currency:

| Method | Contract |
|---|---|
| `amount(): string` | Canonical decimal in major currency units |
| `currency(): string` | Three uppercase letters matching ISO 4217 syntax |

The canonical amount is an optional `-`, then `0` or a non-zero digit followed
by digits, then optionally `.` and at least one digit whose last digit is not
zero: `"0"`, `"150"`, `"12.99"`, `"-150.25"`, `"1.234"`. There is no leading
zero, no trailing fraction zero, no `+`, exponent, grouping separator or
currency symbol; `"-0"` is invalid. The scale is free and negative amounts are
allowed.

The contract does not verify that the currency code exists in the ISO 4217
registry, and defines no arithmetic, rounding, scale or currency conversion.
`Money` values remain implementation-owned: this package ships no concrete
class and depends on no monetary library.

## Adding a contract

An interface earns its place here only when all of the following hold:

- the concept is not already correctly covered by a native PHP type or a PSR;
- a real interoperability need exists between independent components;
- the contract is understandable and usable without Kaly;
- it carries no application-specific policy;
- it is small and precise enough to stay stable;
- the package keeps no implementation, adapter or runtime dependency beyond PHP.

A generic class is not enough. The interface must let two independent
consumers agree on a value or a capability they would otherwise duplicate.

## Stability

The task interfaces are frozen since 1.0, the view interfaces since 1.1 and the
time and money interfaces since 1.2. Adding a method to an interface would break
every implementation: a new capability comes as a separate interface, or in a
major version. The published signatures, including parameter names, are frozen
by `tests/contracts.php`.

## License

MIT
