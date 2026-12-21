<?php

namespace Tests;

use Illuminate\Foundation\Testing\TestCase as BaseTestCase;

abstract class TestCase extends BaseTestCase
{
    /**
     * Browser pengetes memakai Bahasa Indonesia, sehingga tes tetap konsisten
     * dengan bahasa bawaan aplikasi. Tes yang menguji bahasa lain mengatur header sendiri.
     */
    protected function setUp(): void
    {
        parent::setUp();

        $this->withHeaders(['Accept-Language' => 'id-ID,id;q=0.9']);
    }
}
