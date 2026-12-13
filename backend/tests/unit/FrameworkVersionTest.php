<?php

use CodeIgniter\CodeIgniter;
use Config\WorkerMode;
use PHPUnit\Framework\TestCase;

/**
 * Guards the CodeIgniter 4.7.7 security floor (GHSA-fwrw-3m6c-cwjh, GHSA-844g-vp44-q5q7,
 * GHSA-r6ww-xrh2-fhv4, GHSA-c588-m3r4-fr4j, GHSA-xvgh-pg9q-6xg7, GHSA-9mvf-vfhw-368r):
 * a lock-file downgrade must fail the suite.
 *
 * @internal
 */
final class FrameworkVersionTest extends TestCase
{
    public function testFrameworkIsAtLeast477(): void
    {
        $this->assertTrue(
            version_compare(CodeIgniter::CI_VERSION, '4.7.7', '>='),
            'CodeIgniter ' . CodeIgniter::CI_VERSION . ' is below the 4.7.7 security floor.'
        );
    }

    public function testWorkerModeDoesNotPersistRoutes(): void
    {
        if (! class_exists(WorkerMode::class)) {
            $this->markTestSkipped('No Config\WorkerMode in this app.');
        }

        $this->assertNotContains('routes', (new WorkerMode())->persistentServices);
    }
}
