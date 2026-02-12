<?php

declare(strict_types=1);

namespace Laravel\Dusk\Select2\Tests\Browser;

use InvalidArgumentException;
use Laravel\Dusk\Browser;
use Laravel\Dusk\Select2\Tests\DuskTestCase;

class Select2Test extends DuskTestCase
{
    public function testShouldBeSelect2SelectableAutomatically()
    {
        $this->browse(function (Browser $browser) {
            $browser
                ->visit('/')
                ->select2('.js-example-basic-single', 'Calif')
                ->assertSeeIn('.js-example-basic-single + .select2', 'California')
                ->select2('.js-example-basic-hide-search', 'Nev')
                ->assertSeeIn('.js-example-basic-hide-search + .select2', 'Nevada')
                ->click('h3:first-child') // close the previous select
                ->select2('.js-example-basic-multiple', 'Wy')
                ->waitFor('.select2-selection__choice')
                ->click('h3:first-child') // close the previous select
                ->select2('.js-data-example-ajax', 'laravel')
                ->waitForText('laravel')
            ;
        });
    }

    public function testShouldSupportSelect2v3()
    {
        $this->browse(function (Browser $browser) {
            $browser
                ->visit('/index_v3.html')
                ->select2('.js-example-basic-single', 'Calif')
                ->assertSeeIn('.js-example-basic-single', 'California')
                ->select2('.js-example-basic-hide-search', 'Nev')
                ->assertSeeIn('.js-example-basic-hide-search', 'Nevada')
                ->click('h3:first-child') // close the previous select
                ->select2('.js-example-basic-multiple', 'Wy')
                ->waitFor('.select2-selection__choice')
                ->click('h3:first-child') // close the previous select
                ->select2('.js-data-example-ajax', 'laravel')
                ->waitForText('laravel')
            ;
        });
    }

    public function testSelect2ThrowsWhenSelectorMissing()
    {
        $this->expectException(InvalidArgumentException::class);
        $this->expectExceptionMessage('Selector [.does-not-exist + .select2] not found.');

        $this->browse(function (Browser $browser) {
            $browser
                ->visit('/')
                ->select2('.does-not-exist', 'Calif');
        });
    }

    public function testSelect2ThrowsWhenSelectorNotDisplayed()
    {
        $this->expectException(InvalidArgumentException::class);
        $this->expectExceptionMessage('Selector [.js-example-hidden + .select2] not displayed.');

        $this->browse(function (Browser $browser) {
            $browser
                ->visit('/')
                ->select2('.js-example-hidden', 'Alab');
        });
    }
}
