<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Contracts\Cache\LockTimeoutException;
use Illuminate\Http\Request;
use Illuminate\Routing\Route;
use Illuminate\Session\Middleware\StartSession;
use RuntimeException;

/** Single-host session lock held until state is saved, including slow DB waits. */
class StartLockedSession extends StartSession
{
    protected function handleRequestWhileBlocking(Request $request, $session, Closure $next)
    {
        if (! $request->route() instanceof Route) {
            return;
        }

        $directory = config('session.lock_path');
        if (! is_dir($directory) && ! @mkdir($directory, 0700, true) && ! is_dir($directory)) {
            throw new RuntimeException('Cannot prepare the private session lock directory.');
        }
        $handle = @fopen($directory.'/'.hash('sha256', $session->getId()).'.lock', 'c');
        if ($handle === false) {
            throw new RuntimeException('Cannot open the private session lock.');
        }
        $wait = $request->route()->waitsFor() ?? $this->manager->defaultRouteBlockWaitSeconds();
        $deadline = hrtime(true) + (int) ($wait * 1_000_000_000);
        try {
            while (! flock($handle, LOCK_EX | LOCK_NB)) {
                if (hrtime(true) >= $deadline) {
                    throw new LockTimeoutException;
                }
                usleep(50_000);
            }

            return $this->handleStatefulRequest($request, $session, $next);
        } finally {
            flock($handle, LOCK_UN);
            fclose($handle);
            // Keep the stable inode: unlinking can let another process lock a new file.
        }
    }
}
