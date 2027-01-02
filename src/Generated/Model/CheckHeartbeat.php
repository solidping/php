<?php

// Generated from openapi.yaml. Do not edit by hand: run "make generate".

declare(strict_types=1);

namespace SolidPing\Generated\Model;

use SolidPing\Model;

/**
 * What a heartbeat received and what it waits for. Absent for every other type.
 */
final class CheckHeartbeat extends Model
{
    /**
     * When the absence of the signal opens an incident, or when the run in progress has lasted too
     * long. Absent for a heartbeat without a schedule or a grace time and with no run in progress.
     *
     * @var string|null
     */
    public ?string $deadlineAt = null;

    /**
     * When the next signal is expected. Absent while the check is disabled, and for a heartbeat at a
     * regular interval that received nothing yet.
     *
     * @var string|null
     */
    public ?string $expectedAt = null;

    /**
     * Time of the last signal.
     *
     * @var string|null
     */
    public ?string $lastBeatAt = null;

    /**
     * Set while a run is in progress.
     *
     * @var string|null
     */
    public ?string $runStartedAt = null;

    public static function fromArray(array $data): static
    {
        $m = new self();
        $extra = $data;

        $v = $data['deadlineAt'] ?? null;
        if (\is_string($v)) {
            $m->deadlineAt = $v;
            unset($extra['deadlineAt']);
        }

        $v = $data['expectedAt'] ?? null;
        if (\is_string($v)) {
            $m->expectedAt = $v;
            unset($extra['expectedAt']);
        }

        $v = $data['lastBeatAt'] ?? null;
        if (\is_string($v)) {
            $m->lastBeatAt = $v;
            unset($extra['lastBeatAt']);
        }

        $v = $data['runStartedAt'] ?? null;
        if (\is_string($v)) {
            $m->runStartedAt = $v;
            unset($extra['runStartedAt']);
        }

        $m->unknownFields = $extra;

        return $m;
    }

    public function toArray(): array
    {
        $out = [];

        if ($this->deadlineAt !== null) {
            $out['deadlineAt'] = $this->deadlineAt;
        }
        if ($this->expectedAt !== null) {
            $out['expectedAt'] = $this->expectedAt;
        }
        if ($this->lastBeatAt !== null) {
            $out['lastBeatAt'] = $this->lastBeatAt;
        }
        if ($this->runStartedAt !== null) {
            $out['runStartedAt'] = $this->runStartedAt;
        }

        return array_merge($out, $this->unknownFields);
    }
}
