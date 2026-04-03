<?php

namespace BBSLab\JqlBuilder\Facades;

use BBSLab\JqlBuilder\Keyword;
use BBSLab\JqlBuilder\Operator;
use Closure;
use Illuminate\Support\Facades\Facade;

/**
 * @method static \BBSLab\JqlBuilder\Jql where(Closure|string $column, mixed $operator = Operator::EQUALS, mixed $value = null, string $boolean = Keyword::AND)
 * @method static \BBSLab\JqlBuilder\Jql orWhere(Closure|string $column, mixed $operator = Operator::EQUALS, mixed $value = null)
 * @method static \BBSLab\JqlBuilder\Jql when(mixed $value, callable $callback)
 * @method static \BBSLab\JqlBuilder\Jql whenNot(mixed $value, callable $callback)
 * @method static \BBSLab\JqlBuilder\Jql orderBy(string $column, string $direction)
 * @method static \BBSLab\JqlBuilder\Jql rawQuery(string $query)
 * @method static string getQuery()
 *
 * @see \BBSLab\JqlBuilder\Jql
 */
final class Jql extends Facade
{
    protected static function getFacadeAccessor(): string
    {
        return \BBSLab\JqlBuilder\Jql::class;
    }
}
