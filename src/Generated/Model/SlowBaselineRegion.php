<?php

// Generated from openapi.yaml. Do not edit by hand: run "make generate".

declare(strict_types=1);

namespace SolidPing\Generated\Model;

use SolidPing\Model;

/**
 * The usual response time of a check in one region.
 */
final class SlowBaselineRegion extends Model
{
    /**
     * A probe that takes longer than this counts as slow, in milliseconds.
     *
     * @var int|null
     */
    public ?int $limitMs = null;

    /**
     * The region, empty when the probes carry none.
     *
     * @var string|null
     */
    public ?string $region = null;

    /**
     * How many successful probes the median stands on.
     *
     * @var int|null
     */
    public ?int $samples = null;

    /**
     * Median response time over the last 24 hours, in milliseconds.
     *
     * @var int|null
     */
    public ?int $usualMs = null;

    public static function fromArray(array $data): static
    {
        $m = new self();
        $extra = $data;

        $v = $data['limitMs'] ?? null;
        if (\is_int($v)) {
            $m->limitMs = $v;
            unset($extra['limitMs']);
        }

        $v = $data['region'] ?? null;
        if (\is_string($v)) {
            $m->region = $v;
            unset($extra['region']);
        }

        $v = $data['samples'] ?? null;
        if (\is_int($v)) {
            $m->samples = $v;
            unset($extra['samples']);
        }

        $v = $data['usualMs'] ?? null;
        if (\is_int($v)) {
            $m->usualMs = $v;
            unset($extra['usualMs']);
        }

        $m->unknownFields = $extra;

        return $m;
    }

    public function toArray(): array
    {
        $out = [];

        if ($this->limitMs !== null) {
            $out['limitMs'] = $this->limitMs;
        }
        if ($this->region !== null) {
            $out['region'] = $this->region;
        }
        if ($this->samples !== null) {
            $out['samples'] = $this->samples;
        }
        if ($this->usualMs !== null) {
            $out['usualMs'] = $this->usualMs;
        }

        return array_merge($out, $this->unknownFields);
    }
}
