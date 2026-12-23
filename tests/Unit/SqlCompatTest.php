<?php

namespace Tests\Unit;

use App\Support\SqlCompat;
use Tests\TestCase;

class SqlCompatTest extends TestCase
{
    public function test_date_format_generates_driver_specific_expressions(): void
    {
        $this->assertSame(
            "DATE_FORMAT(date_of_birth, '%m-%d')",
            SqlCompat::dateFormat('`date_of_birth`', '%m-%d', null, 'mysql')
        );
        $this->assertSame(
            "TO_CHAR(date_of_birth, 'MM-DD')",
            SqlCompat::dateFormat('`date_of_birth`', '%m-%d', null, 'pgsql')
        );
        $this->assertSame(
            "strftime('%m-%d', date_of_birth)",
            SqlCompat::dateFormat('`date_of_birth`', '%m-%d', null, 'sqlite')
        );

        $this->assertSame(
            "TO_CHAR(paid_on, 'DD-FMMonth-YY') as date",
            SqlCompat::dateFormat('paid_on', '%d-%M-%y', 'date', 'pgsql')
        );
        $this->assertSame(
            "TO_CHAR(next_follow_up_date, 'YYYY-MM-DD HH24:MI')",
            SqlCompat::dateFormat('next_follow_up_date', '%Y-%m-%d %H:%i', null, 'pgsql')
        );
    }

    public function test_group_concat_generates_driver_specific_expressions(): void
    {
        $this->assertSame(
            'GROUP_CONCAT(project_time_logs.id) as ids',
            SqlCompat::groupConcat('project_time_logs.id', ',', 'ids', 'mysql')
        );
        $this->assertSame(
            "STRING_AGG(CAST(project_time_logs.id AS TEXT), ',') as ids",
            SqlCompat::groupConcat('project_time_logs.id', ',', 'ids', 'pgsql')
        );
        $this->assertSame(
            'GROUP_CONCAT(project_time_logs.id) as ids',
            SqlCompat::groupConcat('project_time_logs.id', ',', 'ids', 'sqlite')
        );
    }

    public function test_extract_and_like_helpers_support_mysql_and_pgsql(): void
    {
        $this->assertSame('YEAR(created_at)', SqlCompat::year('`created_at`', 'mysql'));
        $this->assertSame('EXTRACT(YEAR FROM created_at)::int', SqlCompat::year('`created_at`', 'pgsql'));

        $this->assertSame('MONTH(created_at)', SqlCompat::month('created_at', 'mysql'));
        $this->assertSame('EXTRACT(MONTH FROM created_at)::int', SqlCompat::month('created_at', 'pgsql'));

        $this->assertSame('MONTHNAME(created_at)', SqlCompat::monthName('created_at', 'mysql'));
        $this->assertSame("TO_CHAR(created_at, 'FMMonth')", SqlCompat::monthName('created_at', 'pgsql'));

        $this->assertSame('DAY(created_at)', SqlCompat::day('created_at', 'mysql'));
        $this->assertSame('EXTRACT(DAY FROM created_at)::int', SqlCompat::day('created_at', 'pgsql'));

        $this->assertSame('DAYOFWEEK(created_at)', SqlCompat::dayOfWeek('created_at', 'mysql'));
        $this->assertSame('(EXTRACT(DOW FROM created_at)::int + 1)', SqlCompat::dayOfWeek('created_at', 'pgsql'));

        $this->assertSame('LIKE', SqlCompat::likeOperator('mysql'));
        $this->assertSame('ILIKE', SqlCompat::likeOperator('pgsql'));
    }
}
