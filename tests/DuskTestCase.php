<?php

namespace Tests;

use Facebook\WebDriver\Chrome\ChromeOptions;
use Facebook\WebDriver\Remote\DesiredCapabilities;
use Facebook\WebDriver\Remote\RemoteWebDriver;
use Illuminate\Support\Collection;
use Laravel\Dusk\TestCase as BaseTestCase;
use PHPUnit\Framework\Attributes\BeforeClass;

abstract class DuskTestCase extends BaseTestCase
{
    /**
     * Prepare for Dusk test execution.
     */
    #[BeforeClass]
    public static function prepare(): void
    {
        if (! static::runningInSail()) {
            static::ensureChromeDriverRunning();
        }
    }

    protected static function ensureChromeDriverRunning(): void
    {
        if (! static::isChromeDriverListening()) {
            static::startChromeDriver(['--port=9515']);

            $deadline = microtime(true) + 15.0;
            while (microtime(true) < $deadline) {
                if (static::isChromeDriverListening()) {
                    return;
                }
                usleep(100_000);
            }
        }
    }

    protected static function isChromeDriverListening(): bool
    {
        $conn = @fsockopen('127.0.0.1', 9515, $errno, $errstr, 0.2);
        if (is_resource($conn)) {
            fclose($conn);

            return true;
        }

        return false;
    }

    /**
     * Resolve base URL using 127.0.0.1 to avoid Windows IPv6 localhost mismatch with php artisan serve.
     */
    protected function baseUrl(): string
    {
        return str_replace('://localhost:', '://127.0.0.1:', parent::baseUrl());
    }

    /**
     * Create the RemoteWebDriver instance.
     */
    protected function driver(): RemoteWebDriver
    {
        if (! static::runningInSail()) {
            static::ensureChromeDriverRunning();
        }

        $options = (new ChromeOptions)->addArguments(collect([
            $this->shouldStartMaximized() ? '--start-maximized' : '--window-size=1920,1080',
            '--disable-search-engine-choice-screen',
            '--disable-smooth-scrolling',
        ])->unless($this->hasHeadlessDisabled(), function (Collection $items) {
            return $items->merge([
                '--disable-gpu',
                '--headless=new',
            ]);
        })->all());

        return RemoteWebDriver::create(
            $_ENV['DUSK_DRIVER_URL'] ?? env('DUSK_DRIVER_URL') ?? 'http://127.0.0.1:9515',
            DesiredCapabilities::chrome()->setCapability(
                ChromeOptions::CAPABILITY, $options
            )
        );
    }
}
