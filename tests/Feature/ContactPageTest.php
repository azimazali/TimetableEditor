<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ContactPageTest extends TestCase
{
    /**
     * A basic test to check if the contact page is accessible.
     *
     * @return void
     */
    public function test_contact_page_is_accessible()
    {
        $response = $this->get('/contact');

        $response->assertStatus(200);
    }

    /**
     * A test to check if the owner's name is visible on the contact page.
     *
     * @return void
     */
    public function test_owner_name_is_visible_on_contact_page()
    {
        $response = $this->get('/contact');

        $response->assertSee('Azim Azali');
    }
}
