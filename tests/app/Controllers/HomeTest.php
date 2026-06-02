<?php

namespace Tests\App\Controllers;

use CodeIgniter\Test\CIUnitTestCase;
use CodeIgniter\Test\FeatureTestTrait;

/**
 * File Name: HomeTest.php
 * Directory: tests/app/Controllers/HomeTest.php
 */
class HomeTest extends CIUnitTestCase
{
    use FeatureTestTrait;

    // Step 2 from your Activity Image: Create the test method
    public function testHomePage()
    {
        // Step 3 from your Activity Image: Add assertion
        $result = $this->get('/');
        
        $result->assertStatus(200);
    }
}