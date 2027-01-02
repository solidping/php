<?php

// Generated from openapi.yaml. Do not edit by hand: run "make generate".

declare(strict_types=1);

namespace SolidPing\Generated\Model;

use SolidPing\Model;

/**
 * The times a heartbeat expects its job (since v0.82).
 */
final class CheckSchedule extends Model
{
    /**
     * A cron expression of five fields, or a macro (`@hourly`, `@daily`, `@weekly`, `@monthly`,
     * `@yearly`). At most 256 bytes.
     *
     * @var string|null
     */
    public ?string $cron = null;

    /**
     * IANA timezone the expression is read in. `UTC` when absent.
     *
     * @var string|null
     */
    public ?string $timezone = null;

    public static function fromArray(array $data): static
    {
        $m = new self();
        $extra = $data;

        $v = $data['cron'] ?? null;
        if (\is_string($v)) {
            $m->cron = $v;
            unset($extra['cron']);
        }

        $v = $data['timezone'] ?? null;
        if (\is_string($v)) {
            $m->timezone = $v;
            unset($extra['timezone']);
        }

        $m->unknownFields = $extra;

        return $m;
    }

    public function toArray(): array
    {
        $out = [];

        if ($this->cron !== null) {
            $out['cron'] = $this->cron;
        }
        if ($this->timezone !== null) {
            $out['timezone'] = $this->timezone;
        }

        return array_merge($out, $this->unknownFields);
    }
}
