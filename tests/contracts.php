<?php

declare(strict_types=1);

/**
 * Freezes the published shape of the contracts.
 *
 * Namespaces, method names, parameter names, types and defaults are part of
 * the public API: a class implements the interface, and PHP 8 callers may use
 * named arguments. Adding a method or renaming a parameter is a breaking
 * change, so it must fail here before it ships.
 */

require __DIR__ . '/../vendor/autoload.php';

use Kaly\Money\MoneyInterface;
use Kaly\Task\ScheduledTaskDispatcher;
use Kaly\Task\TaskDispatcher;
use Kaly\Time\CivilDateInterface;
use Kaly\Time\CivilDateTimeInterface;
use Kaly\Time\CivilTimeOfDayInterface;
use Kaly\Time\ParsableCivilDateInterface;
use Kaly\Time\ParsableCivilDateTimeInterface;
use Kaly\Time\ParsableCivilTimeOfDayInterface;
use Kaly\View\RendererInterface;
use Kaly\View\TemplateLocatorInterface;
use Kaly\View\TemplatePathRegistryInterface;

final class ContractCheck
{
    /** @var list<string> */
    public static array $failures = [];

    /**
     * @param \Closure(): void $assertion
     */
    public static function that(string $label, \Closure $assertion): void
    {
        try {
            $assertion();
        } catch (\Throwable $exception) {
            self::$failures[] = $label . ': ' . $exception->getMessage();
        }
    }
}

function expect(bool $condition, string $message): void
{
    if (!$condition) {
        throw new \RuntimeException($message);
    }
}

/**
 * @return array{
 *     name: string,
 *     params: list<array{name: string, type: ?string, hasDefault: bool, default: mixed}>,
 *     return: ?string
 * }
 */
function describe(\ReflectionMethod $method): array
{
    $params = [];
    foreach ($method->getParameters() as $parameter) {
        $params[] = [
            'name' => $parameter->getName(),
            'type' => $parameter->hasType() ? (string) $parameter->getType() : null,
            'hasDefault' => $parameter->isDefaultValueAvailable(),
            'default' => $parameter->isDefaultValueAvailable() ? $parameter->getDefaultValue() : null,
        ];
    }

    return [
        'name' => $method->getName(),
        'params' => $params,
        'return' => $method->hasReturnType() ? (string) $method->getReturnType() : null,
    ];
}

/**
 * @param array<string, mixed> $expected
 */
function expectSignature(string $interface, string $method, array $expected): void
{
    ContractCheck::that($interface . '::' . $method, static function () use ($interface, $method, $expected): void {
        $actual = describe(new \ReflectionMethod($interface, $method));

        expect($actual === $expected, 'signature changed: ' . json_encode($actual, JSON_THROW_ON_ERROR));
    });
}

/** A contract with a single method, declared by the interface itself. */
function expectSingleMethod(string $interface): void
{
    ContractCheck::that($interface, static function () use ($interface): void {
        $methods = (new \ReflectionClass($interface))->getMethods();
        expect(count($methods) === 1, 'exactly one method is expected, found ' . count($methods));
        expect($methods[0]->getDeclaringClass()->getName() === $interface, 'the method must be declared here');
        expect($methods[0]->isPublic(), 'the method must be public');
        expect($methods[0]->isAbstract(), 'the method must be abstract');
    });
}

$readable = [
    TaskDispatcher::class,
    ScheduledTaskDispatcher::class,
    RendererInterface::class,
    TemplateLocatorInterface::class,
    TemplatePathRegistryInterface::class,
    CivilDateInterface::class,
    CivilTimeOfDayInterface::class,
    CivilDateTimeInterface::class,
];

/** Parsable contract => the reading contract it extends. */
$parsables = [
    ParsableCivilDateInterface::class => CivilDateInterface::class,
    ParsableCivilTimeOfDayInterface::class => CivilTimeOfDayInterface::class,
    ParsableCivilDateTimeInterface::class => CivilDateTimeInterface::class,
];

$interfaces = [...$readable, ...array_keys($parsables), MoneyInterface::class];

foreach ($interfaces as $interface) {
    ContractCheck::that($interface, static function () use ($interface): void {
        expect(interface_exists($interface), 'interface does not exist');
        expect((new \ReflectionClass($interface))->isInterface(), 'not an interface');
    });
}

foreach ($readable as $interface) {
    expectSingleMethod($interface);
}

foreach ($parsables as $parsable => $readableInterface) {
    ContractCheck::that($parsable . ' hierarchy', static function () use ($parsable, $readableInterface): void {
        expect(
            is_subclass_of($parsable, $readableInterface),
            $parsable . ' must extend ' . $readableInterface,
        );

        $methods = (new \ReflectionClass($parsable))->getMethods();
        expect(count($methods) === 2, 'a reading method and parse() are expected, found ' . count($methods));

        $parse = new \ReflectionMethod($parsable, 'parse');
        expect($parse->getDeclaringClass()->getName() === $parsable, 'parse() must be declared here');
        expect($parse->isStatic(), 'parse() must be static');
        expect($parse->isPublic(), 'parse() must be public');
    });
}

ContractCheck::that(MoneyInterface::class, static function (): void {
    $methods = (new \ReflectionClass(MoneyInterface::class))->getMethods();
    expect(count($methods) === 2, 'amount() and currency() are expected, found ' . count($methods));
    foreach ($methods as $method) {
        expect($method->isPublic(), $method->getName() . ' must be public');
        expect($method->isAbstract(), $method->getName() . ' must be abstract');
    }
});

ContractCheck::that('ScheduledTaskDispatcher hierarchy', static function (): void {
    expect(
        is_subclass_of(ScheduledTaskDispatcher::class, TaskDispatcher::class),
        'ScheduledTaskDispatcher must extend TaskDispatcher',
    );
});

expectSignature(TaskDispatcher::class, 'dispatch', [
    'name' => 'dispatch',
    'params' => [
        ['name' => 'task', 'type' => 'object', 'hasDefault' => false, 'default' => null],
    ],
    'return' => 'void',
]);

expectSignature(ScheduledTaskDispatcher::class, 'dispatch', [
    'name' => 'dispatch',
    'params' => [
        ['name' => 'task', 'type' => 'object', 'hasDefault' => false, 'default' => null],
        ['name' => 'notBefore', 'type' => '?DateTimeImmutable', 'hasDefault' => true, 'default' => null],
    ],
    'return' => 'void',
]);

expectSignature(RendererInterface::class, 'render', [
    'name' => 'render',
    'params' => [
        ['name' => 'template', 'type' => 'string', 'hasDefault' => false, 'default' => null],
        ['name' => 'data', 'type' => 'array', 'hasDefault' => true, 'default' => []],
        ['name' => 'shared', 'type' => 'array', 'hasDefault' => true, 'default' => []],
    ],
    'return' => 'string',
]);

expectSignature(TemplateLocatorInterface::class, 'has', [
    'name' => 'has',
    'params' => [
        ['name' => 'template', 'type' => 'string', 'hasDefault' => false, 'default' => null],
    ],
    'return' => 'bool',
]);

expectSignature(TemplatePathRegistryInterface::class, 'setPath', [
    'name' => 'setPath',
    'params' => [
        ['name' => 'namespace', 'type' => 'string', 'hasDefault' => false, 'default' => null],
        ['name' => 'path', 'type' => 'string', 'hasDefault' => false, 'default' => null],
    ],
    'return' => 'void',
]);

foreach ([CivilDateInterface::class, CivilTimeOfDayInterface::class, CivilDateTimeInterface::class] as $interface) {
    expectSignature($interface, 'toString', [
        'name' => 'toString',
        'params' => [],
        'return' => 'string',
    ]);
}

foreach (array_keys($parsables) as $parsable) {
    expectSignature($parsable, 'parse', [
        'name' => 'parse',
        'params' => [
            ['name' => 'value', 'type' => 'string', 'hasDefault' => false, 'default' => null],
        ],
        'return' => '?static',
    ]);
}

expectSignature(MoneyInterface::class, 'amount', [
    'name' => 'amount',
    'params' => [],
    'return' => 'string',
]);

expectSignature(MoneyInterface::class, 'currency', [
    'name' => 'currency',
    'params' => [],
    'return' => 'string',
]);

if (ContractCheck::$failures !== []) {
    fwrite(STDERR, "contracts failed:\n- " . implode("\n- ", ContractCheck::$failures) . "\n");
    exit(1);
}

echo "contracts ok\n";
