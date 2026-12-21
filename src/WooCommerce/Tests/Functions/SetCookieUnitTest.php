<?php

namespace WooCommerce\Tests\Functions;

use PHP_CodeSniffer\Tests\Standards\AbstractSniffUnitTest;

class SetCookieUnitTest extends AbstractSniffUnitTest
{
    public function getErrorList()
    {
        return array();
    }

    public function getWarningList()
    {
        return array(
            3 => 1,
            4 => 1,
            5 => 1,
            24 => 1,
            30 => 1,
        );
    }
}
