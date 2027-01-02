<?php

// Generated from openapi.yaml. Do not edit by hand: run "make generate".

declare(strict_types=1);

namespace SolidPing\Generated\Model;

use SolidPing\Model;

/**
 * CreateCheckRequest resource.
 */
final class CreateCheckRequest extends Model
{
    public const string PLACEMENT_AUTO = 'auto';
    public const string PLACEMENT_PINNED = 'pinned';
    public const string TRACEROUTE_ON_FAILURE_INHERIT = 'inherit';
    public const string TRACEROUTE_ON_FAILURE_OFF = 'off';
    public const string TRACEROUTE_ON_FAILURE_ON = 'on';
    public const string TYPE_A2S = 'a2s';
    public const string TYPE_BROWSER = 'browser';
    public const string TYPE_CLICKHOUSE = 'clickhouse';
    public const string TYPE_CRAWL = 'crawl';
    public const string TYPE_DNS = 'dns';
    public const string TYPE_DNSBL = 'dnsbl';
    public const string TYPE_DOCKER = 'docker';
    public const string TYPE_DOMAIN = 'domain';
    public const string TYPE_EMAIL = 'email';
    public const string TYPE_FREEBOX_LINE = 'freebox_line';
    public const string TYPE_FTP = 'ftp';
    public const string TYPE_GRPC = 'grpc';
    public const string TYPE_HEALTH = 'health';
    public const string TYPE_HEARTBEAT = 'heartbeat';
    public const string TYPE_HOST = 'host';
    public const string TYPE_HTTP = 'http';
    public const string TYPE_ICMP = 'icmp';
    public const string TYPE_IMAP = 'imap';
    public const string TYPE_JS = 'js';
    public const string TYPE_KAFKA = 'kafka';
    public const string TYPE_KUBERNETES = 'kubernetes';
    public const string TYPE_LAN_SCAN = 'lan-scan';
    public const string TYPE_MINECRAFT = 'minecraft';
    public const string TYPE_MONGODB = 'mongodb';
    public const string TYPE_MQTT = 'mqtt';
    public const string TYPE_MQTT_LISTEN = 'mqtt-listen';
    public const string TYPE_MSSQL = 'mssql';
    public const string TYPE_MYSQL = 'mysql';
    public const string TYPE_NTP = 'ntp';
    public const string TYPE_ORACLE = 'oracle';
    public const string TYPE_POP3 = 'pop3';
    public const string TYPE_POSTGRESQL = 'postgresql';
    public const string TYPE_PRIVATE_LOCATION = 'private-location';
    public const string TYPE_PROMETHEUS = 'prometheus';
    public const string TYPE_PTERODACTYL = 'pterodactyl';
    public const string TYPE_RABBITMQ = 'rabbitmq';
    public const string TYPE_RDP = 'rdp';
    public const string TYPE_REDIS = 'redis';
    public const string TYPE_REPUTATION = 'reputation';
    public const string TYPE_SFTP = 'sftp';
    public const string TYPE_SIP = 'sip';
    public const string TYPE_SLEEP = 'sleep';
    public const string TYPE_SMTP = 'smtp';
    public const string TYPE_SNMP = 'snmp';
    public const string TYPE_SOCKS5 = 'socks5';
    public const string TYPE_SSH = 'ssh';
    public const string TYPE_SSL = 'ssl';
    public const string TYPE_SYSTEMD = 'systemd';
    public const string TYPE_TCP = 'tcp';
    public const string TYPE_UDP = 'udp';
    public const string TYPE_VENDOR_STATUS = 'vendor-status';
    public const string TYPE_VNC = 'vnc';
    public const string TYPE_WEBSOCKET = 'websocket';

    /**
     * The one agent of the private location the check runs on. It must be an active agent of that
     * location, and the check must have exactly one region. `null` or absent is any agent of the
     * location.
     *
     * @var string|null
     */
    public ?string $agentUid = null;

    /**
     * Group to place this check in.
     *
     * @var string|null
     */
    public ?string $checkGroupUid = null;

    /**
     * Check-specific configuration (e.g., url, port, timeout). HTTP checks additionally accept
     * `verifySsl` and `followRedirects` (both booleans, default true), `httpVersion` ("1.1", "2" or
     * "3"), `capture_failure_response` and `reuseConnections` (booleans, default false) — see the
     * Check schema above for details.
     *
     * @var array<mixed>|null
     */
    public ?array $config = null;

    /**
     * Whether degraded detection runs on this check. When false, degraded detection is not evaluated
     * for this check. New checks are on; every check that predates the feature is off. Turning it off
     * resolves the check's open degraded incident, if any.
     *
     * @var bool|null
     */
    public ?bool $degradedEnabled = null;

    /**
     * Degraded detection, failure rule: fires when this many of the last `degradedFailuresWindow`
     * countable probes failed. 0 = off. Omit to store no value at all, which means "use the default"
     * and keeps the check tracking that default if it ever changes. Rejected with `VALIDATION_ERROR`
     * when it exceeds the EFFECTIVE window — the window in this same request if you sent one, the
     * default of 60 otherwise — because "70 of 60" can never fire.
     *
     * @var int|null
     */
    public ?int $degradedFailures = null;

    /**
     * Window of the failure rule, counted in countable probes (not seconds). Omit to store no value at
     * all, which means "use the default". Rejected with `VALIDATION_ERROR` when it falls below the
     * EFFECTIVE `degradedFailures` (this request's value if sent, the default of 5 otherwise); send
     * both together to move the pair.
     *
     * @var int|null
     */
    public ?int $degradedFailuresWindow = null;

    /**
     * Degraded detection, slow rule: fires when this many of the last `degradedSlowWindow` countable
     * probes were slow: successful, and longer than `slowThresholdMs` or than usual (`slowAuto`). 0 =
     * off. Omit to store no value at all, which means "use the default". Rejected with
     * `VALIDATION_ERROR` when it exceeds the EFFECTIVE `degradedSlowWindow` (this request's value if
     * sent, the default of 6 otherwise).
     *
     * @var int|null
     */
    public ?int $degradedSlow = null;

    /**
     * Window of the slow rule, counted in countable probes. Omit to store no value at all, which means
     * "use the default". Rejected with `VALIDATION_ERROR` when it falls below the EFFECTIVE
     * `degradedSlow` (this request's value if sent, the default of 3 otherwise).
     *
     * @var int|null
     */
    public ?int $degradedSlowWindow = null;

    /**
     * Optional documentation about the check
     *
     * @var string|null
     */
    public ?string $description = null;

    /**
     * @var bool|null
     */
    public ?bool $enabled = null;

    /**
     * Escalation policy to assign to this check. Omit or empty to inherit (group → org default →
     * none). A zero-step policy makes the check explicitly silent.
     *
     * @var string|null
     */
    public ?string $escalationPolicyUid = null;

    /**
     * @var string|int|null
     */
    public string|int|null $failQuorum = null;

    /**
     * Each flap multiplies the required recovery time by this factor. 1 = off (constant recovery).
     *
     * @var int|null
     */
    public ?int $flapBackoffFactor = null;

    /**
     * Flapping (adaptive recovery) window in seconds. Outages within this rolling window accumulate
     * the recovery backoff. 0 = off.
     *
     * @var int|null
     */
    public ?int $flappingWindowSeconds = null;

    /**
     * Heartbeat only: how long an expected signal may be late before the alert. With a schedule or a
     * grace time the incident opens at the end of the grace and closes at the first good signal, so
     * `confirmationPeriodSeconds` and `recoveryPeriodSeconds` are 0 and any other value is refused.
     * With a schedule it must be shorter than the shortest time between two occurrences.
     *
     * @var int|null
     */
    public ?int $graceSeconds = null;

    /**
     * Flips the meaning of the check's condition (issue #1732): up reports as down, down and timeout
     * report as up, warning reports as down, error stays error. Defaults to false. Note that a timeout
     * counts as healthy (reports up) on an inverted check.
     *
     * @var bool|null
     */
    public ?bool $inverted = null;

    /**
     * Key-value pairs for organizing checks
     *
     * @var array<string, string>|null
     */
    public ?array $labels = null;

    /**
     * Cap: required recovery never exceeds this multiple of the base recovery period (also hard-capped
     * at 30 minutes).
     *
     * @var int|null
     */
    public ?int $maxRecoveryMultiplier = null;

    /**
     * Heartbeat only: how long a run may last after its `running` signal before the alert.
     *
     * @var int|null
     */
    public ?int $maxRunSeconds = null;

    /**
     * Check name (auto-generated from URL if not provided)
     *
     * @var string|null
     */
    public ?string $name = null;

    /**
     * @var string|null
     */
    public ?string $period = null;

    /**
     * `pinned` or `auto`. Omitted: an explicit `regions` list means pinned; otherwise the check is
     * placed automatically (unless the organization's own `default_regions` names a private location,
     * which keeps the pinned default). `auto` with a non-empty `regions` is rejected. Known values:
     * pinned, auto.
     *
     * @var string|null
     */
    public ?string $placement = null;

    /**
     * The check alerts without a listed incident: a failure and a recovery still notify its channels,
     * but its incidents are quiet. They are left out of the default incident list and the insights,
     * never escalate, never send a reminder and are never published on a status page. Availability
     * still counts them. The dashboard shows the opposite, "Create incidents automatically". Applies
     * from the next incident, an open one keeps its kind. Defaults to false.
     *
     * @var bool|null
     */
    public ?bool $quietIncidents = null;

    /**
     * Automatic placement: how many regions run the check. Default 2, capped by the number of eligible
     * regions and by the organization's checks-per-minute limit — the response carries a
     * `PLACEMENT_REGION_COUNT_REDUCED` warning when it was reduced. Implies `auto`.
     *
     * @var int|null
     */
    public ?int $regionCount = null;

    /**
     * Automatic placement: restrict the candidates to these cloud region slugs (empty = any). Private
     * (`@`) regions are refused. Implies `auto`.
     *
     * @var list<string>|null
     */
    public ?array $regionPool = null;

    /**
     * Optional inter-region scheduling offset (e.g., "00:00:20"). Null (or omitted) uses the default
     * of period ÷ region count. Must satisfy 0 <= regionSpread < period.
     *
     * @var string|null
     */
    public ?string $regionSpread = null;

    /**
     * Explicit region slugs. A non-empty list pins the check to exactly these regions (placement
     * `pinned`), as before. Omit to let the check be placed automatically.
     *
     * @var list<string>|null
     */
    public ?array $regions = null;

    /**
     * Re-notify the check's channels every this many seconds while an incident stays open and
     * unacknowledged (`incident.reminder`). `null` inherits the organization default, `0` turns
     * reminders off, otherwise 900 to 86400 (15 minutes to 24 hours). Any other value is a
     * `VALIDATION_ERROR`. Omit or send `null` to inherit the organization default.
     *
     * @var int|null
     */
    public ?int $reminderIntervalSeconds = null;

    /**
     * When the job of a heartbeat runs, instead of `period`. Absent for a heartbeat at a regular
     * interval and for every other type.
     *
     * @var CheckSchedule|null
     */
    public ?CheckSchedule $schedule = null;

    /**
     * The automatic form of the slow rule, since v0.79: a probe counts as slow when it took much
     * longer than the usual response time of its own region over the last 24 hours, more than `max(4 x
     * usual, usual + 1000 ms)`. No threshold to choose. Defaults to true, or to false when
     * `slowThresholdMs` is sent. `true` with a `slowThresholdMs` above 0 is rejected with
     * `VALIDATION_ERROR`.
     *
     * @var bool|null
     */
    public ?bool $slowAuto = null;

    /**
     * Response time above which a successful probe counts as slow, in milliseconds: the fixed form of
     * the slow rule. 0 = no fixed threshold, so the slow rule is off unless `slowAuto` is true. Around
     * 2x the observed p95 is the usual starting point. Rejected with `VALIDATION_ERROR` when it is
     * above 0 and `slowAuto` is true. Sending it without `slowAuto`, 0 included, creates the check
     * with `slowAuto` false.
     *
     * @var int|null
     */
    public ?int $slowThresholdMs = null;

    /**
     * URL-friendly identifier (auto-generated from URL if not provided)
     *
     * @var string|null
     */
    public ?string $slug = null;

    /**
     * Per-check path-trace policy (see the Check schema). `inherit` puts the check back under the
     * organization default. Omit to leave unchanged. Known values: inherit, on, off.
     *
     * @var string|null
     */
    public ?string $tracerouteOnFailure = null;

    /**
     * Check type (auto-inferred from URL if not provided). Built-in check types are enumerated. A
     * deployment may also accept and return plugin check types, always `x-` prefixed (e.g. `x-gopher`,
     * spec 2026-10-17-05): they are not listed because they depend on the server's plugin directory
     * and on the organization's agents, so a client must accept an unlisted `x-` value. Known values:
     * http, tcp, icmp, dns, heartbeat, email, domain, ssl, smtp, udp, ssh, pop3, imap, websocket,
     * postgresql, ftp, sftp, js, mysql, redis, mongodb, mssql, oracle, clickhouse, grpc, kafka, mqtt,
     * mqtt-listen, a2s, minecraft, rabbitmq, snmp, docker, systemd, host, browser, freebox_line,
     * dnsbl, sip, kubernetes, ntp, rdp, vnc, socks5, prometheus, private-location, crawl, health,
     * vendor-status, sleep, lan-scan, pterodactyl, reputation.
     *
     * @var string|null
     */
    public ?string $type = null;

    public static function fromArray(array $data): static
    {
        $m = new self();
        $extra = $data;

        $v = $data['agentUid'] ?? null;
        if (\is_string($v)) {
            $m->agentUid = $v;
            unset($extra['agentUid']);
        }

        $v = $data['checkGroupUid'] ?? null;
        if (\is_string($v)) {
            $m->checkGroupUid = $v;
            unset($extra['checkGroupUid']);
        }

        $v = $data['config'] ?? null;
        if (\is_array($v)) {
            $m->config = $v;
            unset($extra['config']);
        }

        $v = $data['degradedEnabled'] ?? null;
        if (\is_bool($v)) {
            $m->degradedEnabled = $v;
            unset($extra['degradedEnabled']);
        }

        $v = $data['degradedFailures'] ?? null;
        if (\is_int($v)) {
            $m->degradedFailures = $v;
            unset($extra['degradedFailures']);
        }

        $v = $data['degradedFailuresWindow'] ?? null;
        if (\is_int($v)) {
            $m->degradedFailuresWindow = $v;
            unset($extra['degradedFailuresWindow']);
        }

        $v = $data['degradedSlow'] ?? null;
        if (\is_int($v)) {
            $m->degradedSlow = $v;
            unset($extra['degradedSlow']);
        }

        $v = $data['degradedSlowWindow'] ?? null;
        if (\is_int($v)) {
            $m->degradedSlowWindow = $v;
            unset($extra['degradedSlowWindow']);
        }

        $v = $data['description'] ?? null;
        if (\is_string($v)) {
            $m->description = $v;
            unset($extra['description']);
        }

        $v = $data['enabled'] ?? null;
        if (\is_bool($v)) {
            $m->enabled = $v;
            unset($extra['enabled']);
        }

        $v = $data['escalationPolicyUid'] ?? null;
        if (\is_string($v)) {
            $m->escalationPolicyUid = $v;
            unset($extra['escalationPolicyUid']);
        }

        $v = $data['failQuorum'] ?? null;
        if (\is_string($v) || \is_int($v)) {
            $m->failQuorum = $v;
            unset($extra['failQuorum']);
        }

        $v = $data['flapBackoffFactor'] ?? null;
        if (\is_int($v)) {
            $m->flapBackoffFactor = $v;
            unset($extra['flapBackoffFactor']);
        }

        $v = $data['flappingWindowSeconds'] ?? null;
        if (\is_int($v)) {
            $m->flappingWindowSeconds = $v;
            unset($extra['flappingWindowSeconds']);
        }

        $v = $data['graceSeconds'] ?? null;
        if (\is_int($v)) {
            $m->graceSeconds = $v;
            unset($extra['graceSeconds']);
        }

        $v = $data['inverted'] ?? null;
        if (\is_bool($v)) {
            $m->inverted = $v;
            unset($extra['inverted']);
        }

        $v = $data['labels'] ?? null;
        if (self::isMapOf($v, 'is_string')) {
            /** @var array<string, string> $v */
            $m->labels = $v;
            unset($extra['labels']);
        }

        $v = $data['maxRecoveryMultiplier'] ?? null;
        if (\is_int($v)) {
            $m->maxRecoveryMultiplier = $v;
            unset($extra['maxRecoveryMultiplier']);
        }

        $v = $data['maxRunSeconds'] ?? null;
        if (\is_int($v)) {
            $m->maxRunSeconds = $v;
            unset($extra['maxRunSeconds']);
        }

        $v = $data['name'] ?? null;
        if (\is_string($v)) {
            $m->name = $v;
            unset($extra['name']);
        }

        $v = $data['period'] ?? null;
        if (\is_string($v)) {
            $m->period = $v;
            unset($extra['period']);
        }

        $v = $data['placement'] ?? null;
        if (\is_string($v)) {
            $m->placement = $v;
            unset($extra['placement']);
        }

        $v = $data['quietIncidents'] ?? null;
        if (\is_bool($v)) {
            $m->quietIncidents = $v;
            unset($extra['quietIncidents']);
        }

        $v = $data['regionCount'] ?? null;
        if (\is_int($v)) {
            $m->regionCount = $v;
            unset($extra['regionCount']);
        }

        $v = $data['regionPool'] ?? null;
        if (self::isListOf($v, 'is_string')) {
            /** @var list<string> $v */
            $m->regionPool = $v;
            unset($extra['regionPool']);
        }

        $v = $data['regionSpread'] ?? null;
        if (\is_string($v)) {
            $m->regionSpread = $v;
            unset($extra['regionSpread']);
        }

        $v = $data['regions'] ?? null;
        if (self::isListOf($v, 'is_string')) {
            /** @var list<string> $v */
            $m->regions = $v;
            unset($extra['regions']);
        }

        $v = $data['reminderIntervalSeconds'] ?? null;
        if (\is_int($v)) {
            $m->reminderIntervalSeconds = $v;
            unset($extra['reminderIntervalSeconds']);
        }

        $v = $data['schedule'] ?? null;
        if (\is_array($v)) {
            $m->schedule = CheckSchedule::fromArray($v);
            unset($extra['schedule']);
        }

        $v = $data['slowAuto'] ?? null;
        if (\is_bool($v)) {
            $m->slowAuto = $v;
            unset($extra['slowAuto']);
        }

        $v = $data['slowThresholdMs'] ?? null;
        if (\is_int($v)) {
            $m->slowThresholdMs = $v;
            unset($extra['slowThresholdMs']);
        }

        $v = $data['slug'] ?? null;
        if (\is_string($v)) {
            $m->slug = $v;
            unset($extra['slug']);
        }

        $v = $data['tracerouteOnFailure'] ?? null;
        if (\is_string($v)) {
            $m->tracerouteOnFailure = $v;
            unset($extra['tracerouteOnFailure']);
        }

        $v = $data['type'] ?? null;
        if (\is_string($v)) {
            $m->type = $v;
            unset($extra['type']);
        }

        $m->unknownFields = $extra;

        return $m;
    }

    public function toArray(): array
    {
        $out = [];

        if ($this->agentUid !== null) {
            $out['agentUid'] = $this->agentUid;
        }
        if ($this->checkGroupUid !== null) {
            $out['checkGroupUid'] = $this->checkGroupUid;
        }
        if ($this->config !== null) {
            $out['config'] = $this->config;
        }
        if ($this->degradedEnabled !== null) {
            $out['degradedEnabled'] = $this->degradedEnabled;
        }
        if ($this->degradedFailures !== null) {
            $out['degradedFailures'] = $this->degradedFailures;
        }
        if ($this->degradedFailuresWindow !== null) {
            $out['degradedFailuresWindow'] = $this->degradedFailuresWindow;
        }
        if ($this->degradedSlow !== null) {
            $out['degradedSlow'] = $this->degradedSlow;
        }
        if ($this->degradedSlowWindow !== null) {
            $out['degradedSlowWindow'] = $this->degradedSlowWindow;
        }
        if ($this->description !== null) {
            $out['description'] = $this->description;
        }
        if ($this->enabled !== null) {
            $out['enabled'] = $this->enabled;
        }
        if ($this->escalationPolicyUid !== null) {
            $out['escalationPolicyUid'] = $this->escalationPolicyUid;
        }
        if ($this->failQuorum !== null) {
            $out['failQuorum'] = $this->failQuorum;
        }
        if ($this->flapBackoffFactor !== null) {
            $out['flapBackoffFactor'] = $this->flapBackoffFactor;
        }
        if ($this->flappingWindowSeconds !== null) {
            $out['flappingWindowSeconds'] = $this->flappingWindowSeconds;
        }
        if ($this->graceSeconds !== null) {
            $out['graceSeconds'] = $this->graceSeconds;
        }
        if ($this->inverted !== null) {
            $out['inverted'] = $this->inverted;
        }
        if ($this->labels !== null) {
            $out['labels'] = $this->labels;
        }
        if ($this->maxRecoveryMultiplier !== null) {
            $out['maxRecoveryMultiplier'] = $this->maxRecoveryMultiplier;
        }
        if ($this->maxRunSeconds !== null) {
            $out['maxRunSeconds'] = $this->maxRunSeconds;
        }
        if ($this->name !== null) {
            $out['name'] = $this->name;
        }
        if ($this->period !== null) {
            $out['period'] = $this->period;
        }
        if ($this->placement !== null) {
            $out['placement'] = $this->placement;
        }
        if ($this->quietIncidents !== null) {
            $out['quietIncidents'] = $this->quietIncidents;
        }
        if ($this->regionCount !== null) {
            $out['regionCount'] = $this->regionCount;
        }
        if ($this->regionPool !== null) {
            $out['regionPool'] = $this->regionPool;
        }
        if ($this->regionSpread !== null) {
            $out['regionSpread'] = $this->regionSpread;
        }
        if ($this->regions !== null) {
            $out['regions'] = $this->regions;
        }
        if ($this->reminderIntervalSeconds !== null) {
            $out['reminderIntervalSeconds'] = $this->reminderIntervalSeconds;
        }
        if ($this->schedule !== null) {
            $out['schedule'] = $this->schedule->toArray();
        }
        if ($this->slowAuto !== null) {
            $out['slowAuto'] = $this->slowAuto;
        }
        if ($this->slowThresholdMs !== null) {
            $out['slowThresholdMs'] = $this->slowThresholdMs;
        }
        if ($this->slug !== null) {
            $out['slug'] = $this->slug;
        }
        if ($this->tracerouteOnFailure !== null) {
            $out['tracerouteOnFailure'] = $this->tracerouteOnFailure;
        }
        if ($this->type !== null) {
            $out['type'] = $this->type;
        }

        return array_merge($out, $this->unknownFields);
    }
}
