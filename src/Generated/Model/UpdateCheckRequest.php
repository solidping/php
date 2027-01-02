<?php

// Generated from openapi.yaml. Do not edit by hand: run "make generate".

declare(strict_types=1);

namespace SolidPing\Generated\Model;

use SolidPing\Model;

/**
 * UpdateCheckRequest resource.
 */
final class UpdateCheckRequest extends Model
{
    public const string PLACEMENT_AUTO = 'auto';
    public const string PLACEMENT_PINNED = 'pinned';
    public const string TRACEROUTE_ON_FAILURE_INHERIT = 'inherit';
    public const string TRACEROUTE_ON_FAILURE_OFF = 'off';
    public const string TRACEROUTE_ON_FAILURE_ON = 'on';

    /**
     * The one agent of the private location the check runs on. It must be an active agent of that
     * location, and the check must have exactly one region. `null` puts the check back to any agent,
     * absent leaves it unchanged. A region change the stored agent does not fit is refused unless the
     * same request changes or clears this field.
     *
     * @var string|null
     */
    public ?string $agentUid = null;

    /**
     * Group to move this check to; empty string clears it (no group).
     *
     * @var string|null
     */
    public ?string $checkGroupUid = null;

    /**
     * @var array<mixed>|null
     */
    public ?array $config = null;

    /**
     * Whether degraded detection runs on this check. When false, degraded detection is not evaluated
     * for this check. New checks are on; every check that predates the feature is off. Turning it off
     * resolves the check's open degraded incident, if any. Omit to leave unchanged.
     *
     * @var bool|null
     */
    public ?bool $degradedEnabled = null;

    /**
     * Degraded detection, failure rule: fires when this many of the last `degradedFailuresWindow`
     * countable probes failed. 0 = off. Omit to leave unchanged; there is no spelling that resets it
     * to "unset". Rejected with `VALIDATION_ERROR` when it exceeds the EFFECTIVE window — this
     * request's `degradedFailuresWindow` if you sent one, otherwise the check's stored window, or the
     * default of 60 when the check has never configured one. So raising this alone can fail even
     * though the request looks self-consistent: "70 of 60" can never fire.
     *
     * @var int|null
     */
    public ?int $degradedFailures = null;

    /**
     * Window of the failure rule, counted in countable probes (not seconds). Omit to leave unchanged.
     * Rejected with `VALIDATION_ERROR` when it falls below the EFFECTIVE `degradedFailures` (this
     * request's value if sent, otherwise the check's stored value, or the default of 5) — shrinking
     * the window alone would strand the M above it. Send both together to move the pair.
     *
     * @var int|null
     */
    public ?int $degradedFailuresWindow = null;

    /**
     * Degraded detection, slow rule: fires when this many of the last `degradedSlowWindow` countable
     * probes were slow: successful, and longer than `slowThresholdMs` or than usual (`slowAuto`). 0 =
     * off. Omit to leave unchanged. Rejected with `VALIDATION_ERROR` when it exceeds the EFFECTIVE
     * `degradedSlowWindow` (this request's value if sent, otherwise the check's stored value, or the
     * default of 6).
     *
     * @var int|null
     */
    public ?int $degradedSlow = null;

    /**
     * Window of the slow rule, counted in countable probes. Omit to leave unchanged. Rejected with
     * `VALIDATION_ERROR` when it falls below the EFFECTIVE `degradedSlow` (this request's value if
     * sent, otherwise the check's stored value, or the default of 3).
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
     * Enabling a sample the server paused (`sampleState: unavailable`) sets it back to `pending` for a
     * new 10-minute grace period.
     *
     * @var bool|null
     */
    public ?bool $enabled = null;

    /**
     * Escalation policy for this check. A UID assigns it; an empty string clears it (inherit group →
     * org default → none); omit to leave unchanged. A zero-step policy makes the check explicitly
     * silent.
     *
     * @var string|null
     */
    public ?string $escalationPolicyUid = null;

    /**
     * @var string|int|null
     */
    public string|int|null $failQuorum = null;

    /**
     * Each flap multiplies the required recovery time by this factor. 1 = off. Omit to leave
     * unchanged.
     *
     * @var int|null
     */
    public ?int $flapBackoffFactor = null;

    /**
     * Flapping (adaptive recovery) window in seconds. 0 = off. Omit to leave unchanged.
     *
     * @var int|null
     */
    public ?int $flappingWindowSeconds = null;

    /**
     * Heartbeat only: how long an expected signal may be late before the alert. With a schedule or a
     * grace time the incident opens at the end of the grace and closes at the first good signal, so
     * `confirmationPeriodSeconds` and `recoveryPeriodSeconds` are 0 and any other value is refused.
     * With a schedule it must be shorter than the shortest time between two occurrences. Omit to leave
     * unchanged, `null` removes it.
     *
     * @var int|null
     */
    public ?int $graceSeconds = null;

    /**
     * Flips the meaning of the check's condition (issue #1732): up reports as down, down and timeout
     * report as up, warning reports as down, error stays error. The flip applies from the next saved
     * result; existing history keeps its meaning. Omit to leave unchanged.
     *
     * @var bool|null
     */
    public ?bool $inverted = null;

    /**
     * Key-value pairs (null = no change, empty object = clear all)
     *
     * @var array<string, string>|null
     */
    public ?array $labels = null;

    /**
     * Cap on the adaptive recovery period (multiple of the base recovery period). Omit to leave
     * unchanged.
     *
     * @var int|null
     */
    public ?int $maxRecoveryMultiplier = null;

    /**
     * Heartbeat only: how long a run may last after its `running` signal before the alert. Omit to
     * leave unchanged, `null` removes it.
     *
     * @var int|null
     */
    public ?int $maxRunSeconds = null;

    /**
     * @var string|null
     */
    public ?string $name = null;

    /**
     * @var string|null
     */
    public ?string $period = null;

    /**
     * Switch the placement intent. `pinned` without `regions` freezes the current placement; `auto`
     * without `regionCount` keeps the current region count (same cost) and keeps every current region
     * that is still eligible and healthy. Known values: pinned, auto.
     *
     * @var string|null
     */
    public ?string $placement = null;

    /**
     * The check alerts without a listed incident: a failure and a recovery still notify its channels,
     * but its incidents are quiet. They are left out of the default incident list and the insights,
     * never escalate, never send a reminder and are never published on a status page. Availability
     * still counts them. The dashboard shows the opposite, "Create incidents automatically". Applies
     * from the next incident, an open one keeps its kind. Omit to leave unchanged.
     *
     * @var bool|null
     */
    public ?bool $quietIncidents = null;

    /**
     * Automatic placement: how many regions run the check (capped as on create). Implies `auto`.
     *
     * @var int|null
     */
    public ?int $regionCount = null;

    /**
     * Automatic placement: candidate cloud region slugs; an empty array means any. Implies `auto`.
     *
     * @var list<string>|null
     */
    public ?array $regionPool = null;

    /**
     * Optional inter-region scheduling offset (e.g., "00:00:20"). An empty string clears it back to
     * the default of period ÷ region count. Must satisfy 0 <= regionSpread < period.
     *
     * @var string|null
     */
    public ?string $regionSpread = null;

    /**
     * A non-empty list pins the check to exactly these regions. An empty list puts the check back on
     * the default placement (automatic, unless the organization's `default_regions` names a private
     * location). Omit to leave the placement alone. A check that runs in a private location only
     * becomes automatic with an empty list and `placement: auto` together.
     *
     * @var list<string>|null
     */
    public ?array $regions = null;

    /**
     * Re-notify the check's channels every this many seconds while an incident stays open and
     * unacknowledged (`incident.reminder`). `null` inherits the organization default, `0` turns
     * reminders off, otherwise 900 to 86400 (15 minutes to 24 hours). Any other value is a
     * `VALIDATION_ERROR`. Omit to leave unchanged; `null` puts the check back on the organization
     * default.
     *
     * @var int|null
     */
    public ?int $reminderIntervalSeconds = null;

    /**
     * Close the check's open incidents (outage and degraded) in the same request, with resolution type
     * `check_disabled`, so they do not stay open on a check that no longer runs. Only valid together
     * with `enabled: false`; otherwise a `VALIDATION_ERROR`. Defaults to false: incidents stay open.
     *
     * @var bool|null
     */
    public ?bool $resolveOpenIncidents = null;

    /**
     * `false` keeps a first-boot sample: it becomes an ordinary check (no-op on a check that is not a
     * sample). `true` is a `VALIDATION_ERROR` on field `sample`: a check cannot be turned into a
     * sample. Changing the stored config of a sample has the same effect as `false`; a rename does
     * not.
     *
     * @var bool|null
     */
    public ?bool $sample = null;

    /**
     * When the job of a heartbeat runs, instead of `period`. Omit to leave unchanged. `null`, sent
     * with a `period`, goes back to a regular interval. Sent with a `period`, or a `period` alone on a
     * check that has a schedule, is a `VALIDATION_ERROR`.
     *
     * @var CheckSchedule|null
     */
    public ?CheckSchedule $schedule = null;

    /**
     * The automatic form of the slow rule, since v0.79: a probe counts as slow when it took much
     * longer than the usual response time of its own region over the last 24 hours, more than `max(4 x
     * usual, usual + 1000 ms)`. No threshold to choose. `true` resets `slowThresholdMs` to 0, and
     * together with a `slowThresholdMs` above 0 is rejected with `VALIDATION_ERROR`. Omit to leave
     * unchanged.
     *
     * @var bool|null
     */
    public ?bool $slowAuto = null;

    /**
     * Response time above which a successful probe counts as slow, in milliseconds: the fixed form of
     * the slow rule. 0 = no fixed threshold, so the slow rule is off unless `slowAuto` is true. Around
     * 2x the observed p95 is the usual starting point. Rejected with `VALIDATION_ERROR` when it is
     * above 0 and `slowAuto` is true. Above 0 without `slowAuto`, it turns `slowAuto` off; 0 without
     * `slowAuto` leaves it alone. Omit to leave unchanged.
     *
     * @var int|null
     */
    public ?int $slowThresholdMs = null;

    /**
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

        $v = $data['resolveOpenIncidents'] ?? null;
        if (\is_bool($v)) {
            $m->resolveOpenIncidents = $v;
            unset($extra['resolveOpenIncidents']);
        }

        $v = $data['sample'] ?? null;
        if (\is_bool($v)) {
            $m->sample = $v;
            unset($extra['sample']);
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
        if ($this->resolveOpenIncidents !== null) {
            $out['resolveOpenIncidents'] = $this->resolveOpenIncidents;
        }
        if ($this->sample !== null) {
            $out['sample'] = $this->sample;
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

        return array_merge($out, $this->unknownFields);
    }
}
