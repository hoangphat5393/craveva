<?php

declare(strict_types=1);

namespace App\Support;

use Illuminate\Support\Facades\DB;

/**
 * Dual-driver SQL expression helpers that keep queries compatible across
 * MySQL/MariaDB, PostgreSQL 16, and SQLite (tests).
 */
class SqlCompat
{
    public static function driver(?string $connection = null): string
    {
        return DB::connection($connection)->getDriverName();
    }

    public static function isPostgres(?string $driver = null): bool
    {
        return ($driver ?? self::driver()) === 'pgsql';
    }

    public static function isSqlite(?string $driver = null): bool
    {
        return ($driver ?? self::driver()) === 'sqlite';
    }

    /**
     * Format a date/timestamp column using a MySQL-style format string (e.g. '%Y-%m-%d', '%m-%d', '%m-%Y', '%d-%M-%y', '%Y-%m-%d %H:%i').
     */
    public static function dateFormat(
        string $column,
        string $mysqlFormat,
        ?string $alias = null,
        ?string $driver = null
    ): string {
        $resolvedDriver = $driver ?? self::driver();
        $cleanColumn = str_replace('`', '', trim($column));

        if ($resolvedDriver === 'pgsql') {
            $pgFormat = self::mysqlToPostgresDateFormat($mysqlFormat);
            $expr = "TO_CHAR({$cleanColumn}, '{$pgFormat}')";
        } elseif ($resolvedDriver === 'sqlite') {
            $sqliteFormat = self::mysqlToSqliteDateFormat($mysqlFormat);
            $expr = "strftime('{$sqliteFormat}', {$cleanColumn})";
        } else {
            $expr = "DATE_FORMAT({$cleanColumn}, '{$mysqlFormat}')";
        }

        return $alias !== null && $alias !== '' ? "{$expr} as {$alias}" : $expr;
    }

    /**
     * Aggregate row values into a delimited string (MySQL GROUP_CONCAT <-> PostgreSQL STRING_AGG).
     */
    public static function groupConcat(
        string $column,
        string $separator = ',',
        ?string $alias = null,
        ?string $driver = null
    ): string {
        $resolvedDriver = $driver ?? self::driver();
        $cleanColumn = str_replace('`', '', trim($column));
        $escapedSep = str_replace("'", "''", $separator);

        if ($resolvedDriver === 'pgsql') {
            $expr = "STRING_AGG(CAST({$cleanColumn} AS TEXT), '{$escapedSep}')";
        } elseif ($resolvedDriver === 'sqlite') {
            $expr = $separator === ','
                ? "GROUP_CONCAT({$cleanColumn})"
                : "GROUP_CONCAT({$cleanColumn}, '{$escapedSep}')";
        } else {
            $expr = $separator === ','
                ? "GROUP_CONCAT({$cleanColumn})"
                : "GROUP_CONCAT({$cleanColumn} SEPARATOR '{$escapedSep}')";
        }

        return $alias !== null && $alias !== '' ? "{$expr} as {$alias}" : $expr;
    }

    public static function year(string $column, ?string $driver = null): string
    {
        $resolvedDriver = $driver ?? self::driver();
        $cleanColumn = str_replace('`', '', trim($column));

        return match ($resolvedDriver) {
            'pgsql' => "EXTRACT(YEAR FROM {$cleanColumn})::int",
            'sqlite' => "CAST(strftime('%Y', {$cleanColumn}) AS INTEGER)",
            default => "YEAR({$cleanColumn})",
        };
    }

    public static function month(string $column, ?string $driver = null): string
    {
        $resolvedDriver = $driver ?? self::driver();
        $cleanColumn = str_replace('`', '', trim($column));

        return match ($resolvedDriver) {
            'pgsql' => "EXTRACT(MONTH FROM {$cleanColumn})::int",
            'sqlite' => "CAST(strftime('%m', {$cleanColumn}) AS INTEGER)",
            default => "MONTH({$cleanColumn})",
        };
    }

    public static function monthName(string $column, ?string $driver = null): string
    {
        $resolvedDriver = $driver ?? self::driver();
        $cleanColumn = str_replace('`', '', trim($column));

        return match ($resolvedDriver) {
            'pgsql' => "TO_CHAR({$cleanColumn}, 'FMMonth')",
            'sqlite' => "strftime('%m', {$cleanColumn})",
            default => "MONTHNAME({$cleanColumn})",
        };
    }

    public static function day(string $column, ?string $driver = null): string
    {
        $resolvedDriver = $driver ?? self::driver();
        $cleanColumn = str_replace('`', '', trim($column));

        return match ($resolvedDriver) {
            'pgsql' => "EXTRACT(DAY FROM {$cleanColumn})::int",
            'sqlite' => "CAST(strftime('%d', {$cleanColumn}) AS INTEGER)",
            default => "DAY({$cleanColumn})",
        };
    }

    /**
     * 1 = Sunday .. 7 = Saturday (matches MySQL DAYOFWEEK).
     */
    public static function dayOfWeek(string $column, ?string $driver = null): string
    {
        $resolvedDriver = $driver ?? self::driver();
        $cleanColumn = str_replace('`', '', trim($column));

        return match ($resolvedDriver) {
            'pgsql' => "(EXTRACT(DOW FROM {$cleanColumn})::int + 1)",
            'sqlite' => "(CAST(strftime('%w', {$cleanColumn}) AS INTEGER) + 1)",
            default => "DAYOFWEEK({$cleanColumn})",
        };
    }

    public static function likeOperator(?string $driver = null): string
    {
        return self::isPostgres($driver) ? 'ILIKE' : 'LIKE';
    }

    private static function mysqlToPostgresDateFormat(string $mysqlFormat): string
    {
        return strtr($mysqlFormat, [
            '%Y' => 'YYYY',
            '%y' => 'YY',
            '%m' => 'MM',
            '%M' => 'FMMonth',
            '%b' => 'Mon',
            '%d' => 'DD',
            '%H' => 'HH24',
            '%i' => 'MI',
            '%s' => 'SS',
        ]);
    }

    private static function mysqlToSqliteDateFormat(string $mysqlFormat): string
    {
        return strtr($mysqlFormat, [
            '%y' => '%Y',
            '%M' => '%m',
            '%b' => '%m',
            '%i' => '%M',
            '%s' => '%S',
        ]);
    }
}
