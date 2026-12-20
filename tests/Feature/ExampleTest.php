<?php

namespace Tests\Feature;

use Tests\TestCase;

class ExampleTest extends TestCase
{
    public function test_home_redirects_visitors_to_the_catalog(): void
    {
        $this->get('/')->assertRedirect(route('books.index'));
    }
}
