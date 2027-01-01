<?php

namespace Tests\Unit;

use App\Support\Format;
use Illuminate\Support\Carbon;
use PHPUnit\Framework\TestCase;

class FormatTest extends TestCase
{
    public function test_dates_use_the_bolivian_format(): void
    {
        $date = Carbon::create(2027, 4, 5, 14, 30);

        $this->assertSame('05/04/2027', Format::date($date));
        $this->assertSame('05/04/2027 14:30', Format::dateTime($date));
        $this->assertNull(Format::date(null));
    }

    public function test_money_uses_bolivianos(): void
    {
        $this->assertSame("Bs\u{00A0}450,00", Format::money(450));
        $this->assertSame("Bs\u{00A0}1.234,50", Format::money('1234.5'));
    }
}
