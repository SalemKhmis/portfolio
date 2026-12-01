<?php

namespace Tests\Feature;

use Tests\TestCase;

class ExampleTest extends TestCase
{
    public function test_the_root_url_redirects_to_default_locale_home(): void
    {
        $response = $this->get('/');

        $response->assertRedirect('/en');
    }
}
