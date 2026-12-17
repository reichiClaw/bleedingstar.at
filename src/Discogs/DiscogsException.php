<?php

declare(strict_types=1);

namespace App\Discogs;

final class DiscogsException extends \RuntimeException
{
    public function __construct(string $message, private int $status, private bool $quota)
    {
        parent::__construct($message);
    }

    public function isQuota(): bool
    {
        return $this->quota;
    }

    /** True when Discogs refused the credentials; further requests in this run would fail the same way. */
    public function isAuth(): bool
    {
        return $this->status === 401 || $this->status === 403;
    }

    /** True when the run should stop instead of trying the next item. */
    public function stopsRun(): bool
    {
        return $this->quota || $this->isAuth();
    }

    public function status(): int
    {
        return $this->status;
    }
}
