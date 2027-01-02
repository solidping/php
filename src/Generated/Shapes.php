<?php

// Generated from openapi.yaml. Do not edit by hand: run "make generate".

declare(strict_types=1);

namespace SolidPing\Generated;

/**
 * PHPDoc array shapes of the arguments of `create`, `update`, `list` and the incident actions.
 *
 * @phpstan-type AcknowledgeIncidentParams array{note?: string}
 * @phpstan-type CreateChannelParams array{auditStream?: array<mixed>, enabled?: bool, isDefault?: bool, name: string, settings?: array<mixed>, slug?: string, type: string}
 * @phpstan-type CreateCheckParams array{agentUid?: string|null, checkGroupUid?: string, config: array<mixed>, degradedEnabled?: bool, degradedFailures?: int, degradedFailuresWindow?: int, degradedSlow?: int, degradedSlowWindow?: int, description?: string, enabled?: bool, escalationPolicyUid?: string, failQuorum?: string|int, flapBackoffFactor?: int, flappingWindowSeconds?: int, graceSeconds?: int, inverted?: bool, labels?: array<string, string>, maxRecoveryMultiplier?: int, maxRunSeconds?: int, name?: string, period?: string, placement?: string, quietIncidents?: bool, regionCount?: int, regionPool?: list<string>, regionSpread?: string|null, regions?: list<string>, reminderIntervalSeconds?: int|null, schedule?: array<mixed>, slowAuto?: bool, slowThresholdMs?: int, slug?: string, tracerouteOnFailure?: string, type?: string}
 * @phpstan-type CreateMaintenanceWindowParams array{description?: string, endAt?: string|null, notifySubscribers?: bool, recurrence?: string, recurrenceEnd?: string, slug?: string, startAt: string, statusPageUids?: list<string>, title: string}
 * @phpstan-type CreateStatusPageParams array{autoPublish?: bool, autoPublishDelaySeconds?: int, autoResolve?: string, checkUids?: list<string>, customCss?: string, customDomain?: string, description?: string, hideBranding?: bool, historyDays?: int, historyPeriod?: string, isDefault?: bool, language?: string, maintenancePastDays?: int, maintenanceUpcomingDays?: int, name: string, password?: string, publishDegraded?: bool, refreshIntervalSeconds?: int, settings?: array<mixed>, showAvailability?: bool, showResponseTime?: bool, slug?: string, visibility?: string}
 * @phpstan-type GetCheckParams array{with?: string}
 * @phpstan-type GetIncidentParams array{with?: string}
 * @phpstan-type GetStatusPageParams array{with?: string}
 * @phpstan-type ListChannelsParams array{type?: string}
 * @phpstan-type ListChecksParams array{agentUid?: string, goneFromSource?: string, internal?: string, labels?: string, sample?: string, sort?: string, status?: string, template?: string, type?: string, with?: string}
 * @phpstan-type ListIncidentsParams array{checkUid?: string, cursor?: string, integrationUid?: string, kind?: string, order?: string, quiet?: string, size?: int, state?: string, with?: string}
 * @phpstan-type ListMaintenanceWindowsParams array{limit?: int, status?: string}
 * @phpstan-type ListStatusPagesParams array<string, mixed>
 * @phpstan-type ResolveIncidentParams array{note?: string}
 * @phpstan-type SnoozeIncidentParams array{duration?: string, reason?: string, until?: string}
 * @phpstan-type UpdateChannelParams array{auditStream?: array<mixed>, enabled?: bool, isDefault?: bool, name?: string, settings?: array<mixed>}
 * @phpstan-type UpdateCheckParams array{agentUid?: string|null, checkGroupUid?: string|null, config?: array<mixed>, degradedEnabled?: bool, degradedFailures?: int, degradedFailuresWindow?: int, degradedSlow?: int, degradedSlowWindow?: int, description?: string, enabled?: bool, escalationPolicyUid?: string, failQuorum?: string|int, flapBackoffFactor?: int, flappingWindowSeconds?: int, graceSeconds?: int|null, inverted?: bool, labels?: array<string, string>, maxRecoveryMultiplier?: int, maxRunSeconds?: int|null, name?: string, period?: string, placement?: string, quietIncidents?: bool, regionCount?: int, regionPool?: list<string>, regionSpread?: string|null, regions?: list<string>, reminderIntervalSeconds?: int|null, resolveOpenIncidents?: bool, sample?: bool, schedule?: array<mixed>|null, slowAuto?: bool, slowThresholdMs?: int, slug?: string, tracerouteOnFailure?: string}
 * @phpstan-type UpdateMaintenanceWindowParams array{description?: string, endAt?: string|null, notifySubscribers?: bool, recurrence?: string, recurrenceEnd?: string, startAt?: string, statusPageUids?: list<string>, title?: string}
 * @phpstan-type UpdateStatusPageParams array{autoPublish?: bool, autoPublishDelaySeconds?: int, autoResolve?: string, customCss?: string, customDomain?: string|null, description?: string, enabled?: bool, hideBranding?: bool, historyDays?: int, historyPeriod?: string, isDefault?: bool, language?: string|null, maintenancePastDays?: int, maintenanceUpcomingDays?: int, name?: string, password?: string, publishDegraded?: bool, refreshIntervalSeconds?: int, settings?: array<mixed>|null, showAvailability?: bool, showResponseTime?: bool, slug?: string, visibility?: string}
 */
final class Shapes {}
