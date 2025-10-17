<?php

declare(strict_types=1);

test('toHaveBeenCalled passes when spy was invoked', function () {
    $fn = spy(fn () => null);

    $fn();

    expect($fn)->toHaveBeenCalled();
});

test('toHaveBeenCalledTimes matches exact count', function () {
    $fn = spy(fn () => null);

    $fn();
    $fn();

    expect($fn)->toHaveBeenCalledTimes(2);
});

test('toHaveBeenCalledWith matches any call args', function () {
    $fn = spy(fn (string $a, string $b) => $a.$b);

    $fn('x', 'y');
    $fn('arg1', 'arg2');

    expect($fn)->toHaveBeenCalledWith('arg1', 'arg2');
});

test('toHaveBeenLastCalledWith matches last call args', function () {
    $fn = spy(fn (string $a) => $a);

    $fn('first');
    $fn('lastArg');

    expect($fn)->toHaveBeenLastCalledWith('lastArg');
});

test('toHaveBeenNthCalledWith matches nth call args', function () {
    $fn = spy(fn (string $a) => $a);

    $fn('firstCall');
    $fn('secondCall');
    $fn('thirdCall');

    expect($fn)->toHaveBeenNthCalledWith(2, 'secondCall');
});

test('toHaveReturnedWith matches any return value', function () {
    $fn = spy(fn () => 'expectedReturn');

    $fn();

    expect($fn)->toHaveReturnedWith('expectedReturn');
});

test('toHaveReturnedTimes matches number of invocations', function () {
    $fn = spy(fn () => 123);

    $fn();
    $fn();

    expect($fn)->toHaveReturnedTimes(2);
});


