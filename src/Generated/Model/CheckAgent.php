<?php

// Generated from openapi.yaml. Do not edit by hand: run "make generate".

declare(strict_types=1);

namespace SolidPing\Generated\Model;

use SolidPing\Model;

/**
 * The agent a check runs on, read-only.
 */
final class CheckAgent extends Model
{
    public const string STATUS_DELETED = 'deleted';
    public const string STATUS_OFFLINE = 'offline';
    public const string STATUS_ONLINE = 'online';
    public const string STATUS_REVOKED = 'revoked';

    /**
     * @var string|null
     */
    public ?string $name = null;

    /**
     * Known values: online, offline, revoked, deleted.
     *
     * @var string|null
     */
    public ?string $status = null;

    /**
     * @var string|null
     */
    public ?string $uid = null;

    public static function fromArray(array $data): static
    {
        $m = new self();
        $extra = $data;

        $v = $data['name'] ?? null;
        if (\is_string($v)) {
            $m->name = $v;
            unset($extra['name']);
        }

        $v = $data['status'] ?? null;
        if (\is_string($v)) {
            $m->status = $v;
            unset($extra['status']);
        }

        $v = $data['uid'] ?? null;
        if (\is_string($v)) {
            $m->uid = $v;
            unset($extra['uid']);
        }

        $m->unknownFields = $extra;

        return $m;
    }

    public function toArray(): array
    {
        $out = [];

        if ($this->name !== null) {
            $out['name'] = $this->name;
        }
        if ($this->status !== null) {
            $out['status'] = $this->status;
        }
        if ($this->uid !== null) {
            $out['uid'] = $this->uid;
        }

        return array_merge($out, $this->unknownFields);
    }
}
