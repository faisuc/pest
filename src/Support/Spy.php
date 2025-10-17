<?php

declare(strict_types=1);

namespace Pest\Support;

final class Spy
{
    /**
     * @var list<array{args: array<int, mixed>, return: mixed}>
     */
    private array $calls = [];

    /**
     * @param callable $callable The underlying callable to wrap.
     */
    public function __construct(private $callable) {}

    /**
     * Invoke the spy with the provided arguments.
     */
    public function __invoke(mixed ...$args): mixed
    {
        $result = ($this->callable)(...$args);

        $this->calls[] = [
            'args' => $args,
            'return' => $result,
        ];

        return $result;
    }

    /**
     * Returns the total number of recorded calls.
     */
    public function callCount(): int
    {
        return count($this->calls);
    }

    /**
     * Returns the recorded calls.
     *
     * @return list<array{args: array<int, mixed>, return: mixed}>
     */
    public function calls(): array
    {
        return $this->calls;
    }
}


