<?php

// Generated from openapi.yaml. Do not edit by hand: run "make generate".

declare(strict_types=1);

namespace SolidPing\Generated\Model;

use SolidPing\Model;

/**
 * Where a check promoted from a listing comes from, and how it stands with its source. On the
 * single-check route, and on the list with `with=discovery`. Absent on a check no live discovered
 * row points to.
 */
final class CheckDiscovery extends Model
{
    public const string RELATION_AUTONOMOUS = 'autonomous';
    public const string RELATION_DEPENDS = 'depends';
    public const string RELATION_THROUGH = 'through';

    /**
     * Set once the thing missed `discovery.goneAfter` listings in a row: the check is gone from its
     * source. A check a listing created (`discovery.autoCreate`) is then paused, and resumed when the
     * thing is listed again; any other one keeps running. Cleared when the thing is listed again.
     *
     * @var string|null
     */
    public ?string $goneAt = null;

    /**
     * The owned fields (`name`, `config.<key>`) a person changed on the check: discovery leaves them
     * alone.
     *
     * @var list<string>|null
     */
    public ?array $handEdited = null;

    /**
     * The last listing that held the thing.
     *
     * @var string|null
     */
    public ?string $lastSeenAt = null;

    /**
     * The first complete listing that did not hold it.
     *
     * @var string|null
     */
    public ?string $missingSince = null;

    /**
     * Why discovery could not update the check: the validation message of the refused update, or
     * "managed" for a check under config-as-code.
     *
     * @var string|null
     */
    public ?string $reconcileError = null;

    /**
     * What promotion applied towards the source check. Known values: through, depends, autonomous.
     *
     * @var string|null
     */
    public ?string $relation = null;

    /**
     * The check whose listing found the thing.
     *
     * @var string|null
     */
    public ?string $sourceCheckUid = null;

    /**
     * The region of the listing, empty for the server.
     *
     * @var string|null
     */
    public ?string $sourceRegion = null;

    public static function fromArray(array $data): static
    {
        $m = new self();
        $extra = $data;

        $v = $data['goneAt'] ?? null;
        if (\is_string($v)) {
            $m->goneAt = $v;
            unset($extra['goneAt']);
        }

        $v = $data['handEdited'] ?? null;
        if (self::isListOf($v, 'is_string')) {
            /** @var list<string> $v */
            $m->handEdited = $v;
            unset($extra['handEdited']);
        }

        $v = $data['lastSeenAt'] ?? null;
        if (\is_string($v)) {
            $m->lastSeenAt = $v;
            unset($extra['lastSeenAt']);
        }

        $v = $data['missingSince'] ?? null;
        if (\is_string($v)) {
            $m->missingSince = $v;
            unset($extra['missingSince']);
        }

        $v = $data['reconcileError'] ?? null;
        if (\is_string($v)) {
            $m->reconcileError = $v;
            unset($extra['reconcileError']);
        }

        $v = $data['relation'] ?? null;
        if (\is_string($v)) {
            $m->relation = $v;
            unset($extra['relation']);
        }

        $v = $data['sourceCheckUid'] ?? null;
        if (\is_string($v)) {
            $m->sourceCheckUid = $v;
            unset($extra['sourceCheckUid']);
        }

        $v = $data['sourceRegion'] ?? null;
        if (\is_string($v)) {
            $m->sourceRegion = $v;
            unset($extra['sourceRegion']);
        }

        $m->unknownFields = $extra;

        return $m;
    }

    public function toArray(): array
    {
        $out = [];

        if ($this->goneAt !== null) {
            $out['goneAt'] = $this->goneAt;
        }
        if ($this->handEdited !== null) {
            $out['handEdited'] = $this->handEdited;
        }
        if ($this->lastSeenAt !== null) {
            $out['lastSeenAt'] = $this->lastSeenAt;
        }
        if ($this->missingSince !== null) {
            $out['missingSince'] = $this->missingSince;
        }
        if ($this->reconcileError !== null) {
            $out['reconcileError'] = $this->reconcileError;
        }
        if ($this->relation !== null) {
            $out['relation'] = $this->relation;
        }
        if ($this->sourceCheckUid !== null) {
            $out['sourceCheckUid'] = $this->sourceCheckUid;
        }
        if ($this->sourceRegion !== null) {
            $out['sourceRegion'] = $this->sourceRegion;
        }

        return array_merge($out, $this->unknownFields);
    }
}
