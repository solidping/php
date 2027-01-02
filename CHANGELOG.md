# Changelog

## [0.24.0](https://github.com/solidping/php/compare/v0.23.0...v0.24.0) (2027-01-02)


### Features

* **api:** SDK now tracks SolidPing v0.82.0 ([#62](https://github.com/solidping/php/issues/62)) ([0a19010](https://github.com/solidping/php/commit/0a1901051695ed852748bafd4426a2dd4d6ca242))
  * **Heartbeats on a schedule:** `schedule` (`CheckSchedule`: `cron` and `timezone`) on checks (`Check`, `CheckListItem`, `CreateCheckRequest`, `UpdateCheckRequest`) expects a job at the times of a cron expression instead of every `period`; `graceSeconds` says how late a signal may be, and `maxRunSeconds` how long a run may last, before the alert
  * **Heartbeat state:** `heartbeat` (`CheckHeartbeat`) on `Check` and `CheckListItem` gives the last signal, when the next one is expected, the deadline, and the start of the run in progress
  * **Incidents from other tools:** `IncidentDetail` names the alert source that opened an incident (`alertSource`), and says how it was closed (`resolutionType`) and by whom (`resolvedBy`); `listIncidents` gains an `integrationUid` filter
  * **Channels:** `slug` can be set when creating a channel

## [0.23.0](https://github.com/solidping/php/compare/v0.22.0...v0.23.0) (2027-01-01)


### Features

* **api:** SDK now tracks SolidPing v0.81.0 (no new endpoint, model or field since v0.80.0) ([#60](https://github.com/solidping/php/issues/60)) ([178dd8a](https://github.com/solidping/php/commit/178dd8ac0bc6d1154237cbb5562097673cecaff5))
  * **Private locations:** the documentation of `IncidentDetail::$details` now says that `first_result` and `last_failure` name the agent that ran the check (`agentUid` / `agentName`) when it ran in a private location

## [0.22.0](https://github.com/solidping/php/compare/v0.21.0...v0.22.0) (2026-12-29)


### Features

* **api:** SDK now tracks SolidPing v0.80.0 (no new endpoint, model or field since v0.79.1) ([#57](https://github.com/solidping/php/issues/57)) ([8b45c4b](https://github.com/solidping/php/commit/8b45c4b3503200ee1189d41d681553a2b0bb07d5))

## [0.21.0](https://github.com/solidping/php/compare/v0.20.0...v0.21.0) (2026-12-29)


### Features

* **api:** SDK now tracks SolidPing v0.79.1 (no new endpoint, model or field since v0.79.0) ([#55](https://github.com/solidping/php/issues/55)) ([40e8fe0](https://github.com/solidping/php/commit/40e8fe0c5e501f0334e1dd21b180fdda330aa7ab))
  * **Private locations:** the documentation of `UpdateCheckRequest::$regions` now says how to make a check that runs in a private location automatic: send an empty `regions` list together with `placement: auto`

## [0.20.0](https://github.com/solidping/php/compare/v0.19.0...v0.20.0) (2026-12-28)


### Features

* **api:** SDK now tracks SolidPing v0.79.0 ([#53](https://github.com/solidping/php/issues/53)) ([adb1dab](https://github.com/solidping/php/commit/adb1dab10e09fcf1ff9c3cedc5ad39ec7d4c7131))
  * **Slowness detection:** `slowAuto` on checks (`Check`, `CheckListItem`, `CreateCheckRequest`, `UpdateCheckRequest`) counts a probe as slow when it takes much longer than usual for its region, with no threshold to choose; `slowBaseline` (`SlowBaselineRegion`) gives what each region is compared with. SolidPing turns it on for new checks created without a `slowThresholdMs`
  * **Quiet incidents:** `quietIncidents` on checks alerts without creating a visible incident; `IncidentDetail` says when an incident is one of those (`quiet`), and `listIncidents` gains a `quiet` filter
  * **Private locations:** `agentUid` on checks runs a check on one chosen agent of its private location; `Check` and `CheckListItem` expose that agent (`agent`: `CheckAgent`), and `listChecks` gains an `agentUid` filter
  * **Maintenance windows:** `endAt` is optional when creating a one-time window (open-ended), and `null` clears it on update
  * **Check types:** new `reputation` type (`Check::TYPE_REPUTATION`)

## [0.19.0](https://github.com/solidping/php/compare/v0.18.0...v0.19.0) (2026-12-26)


### Features

* **api:** SDK now tracks SolidPing v0.78.1 (no change to the endpoints and models the SDK covers since v0.78.0) ([#50](https://github.com/solidping/php/issues/50)) ([406a785](https://github.com/solidping/php/commit/406a78555e66cd39f43e4fa3ef3e44b92b3ba265))

## [0.18.0](https://github.com/solidping/php/compare/v0.17.0...v0.18.0) (2026-12-24)


### Features

* **api:** SDK now tracks SolidPing v0.78.0 ([#48](https://github.com/solidping/php/issues/48)) ([9421823](https://github.com/solidping/php/commit/94218239b4b53f120319143408c3487eaf647750))
  * **Status pages:** `updateStatusPage` accepts `null` for `language`, which clears the page's default language: the public page then follows the visitor's browser language

## [0.17.0](https://github.com/solidping/php/compare/v0.16.0...v0.17.0) (2026-12-23)


### Features

* **api:** SDK now tracks SolidPing v0.77.0 (no change to the endpoints and models the SDK covers since v0.76.0) ([#46](https://github.com/solidping/php/issues/46)) ([a7f0fea](https://github.com/solidping/php/commit/a7f0feab0c24f96945a38eb55d25cbcea0dad651))

## [0.16.0](https://github.com/solidping/php/compare/v0.15.0...v0.16.0) (2026-12-23)


### Features

* **api:** SDK now tracks SolidPing v0.76.0 ([#44](https://github.com/solidping/php/issues/44)) ([bd494a4](https://github.com/solidping/php/commit/bd494a4dc37ed1c26a219225ff6082b77226cf3f))
  * **Inverted checks:** `inverted` on checks (`Check`, `CheckListItem`, `CreateCheckRequest`, `UpdateCheckRequest`) flips the result, so that a met condition means down (a port that must stay closed, for example)
  * **Discovery:** `Check` and `CheckListItem` say which listing a check comes from and whether it is still there (`discovery`: `CheckDiscovery`; on `listChecks`, ask for it with `with=discovery`), and `listChecks` gains a `goneFromSource` filter
  * **Check types:** new `pterodactyl` (`Check::TYPE_PTERODACTYL`) and `lan-scan` (`Check::TYPE_LAN_SCAN`) types

## [0.15.0](https://github.com/fclairamb/solidping-php/compare/v0.14.0...v0.15.0) (2026-12-19)


### Features

* **api:** SDK now tracks SolidPing v0.72.0 ([#41](https://github.com/fclairamb/solidping-php/issues/41)) ([88d0793](https://github.com/fclairamb/solidping-php/commit/88d079353c52066485ec76c1f3361d68d17d7364))
  * **Checks:** `Check` and `CheckListItem` say when a check was last disabled (`disabledAt`, omitted while it is enabled)

## [0.14.0](https://github.com/fclairamb/solidping-php/compare/v0.13.0...v0.14.0) (2026-12-18)


### Features

* **api:** SDK now tracks SolidPing v0.71.0 ([#39](https://github.com/fclairamb/solidping-php/issues/39)) ([8ad3a5b](https://github.com/fclairamb/solidping-php/commit/8ad3a5ba2b652210da435148e5271c6d6c96de01))
  * **Check templates:** `Check` and `CheckListItem` expose the template a check is shared as (`template`: `TemplateInfo`, with its visibility and expected secrets) and the template it was created from (`templateSource`: `TemplateSourceInfo`, with its kind, ref, hash and state)
  * **Status pages:** `StatusPageSettings` can hide the past incidents and recent updates sections (`pastIncidents` / `recentUpdates`, each with a `hidden` flag)
  * `Channel` says when its credential settings were masked for a caller who is not an org admin (`masked`)

## [0.13.0](https://github.com/fclairamb/solidping-php/compare/v0.12.0...v0.13.0) (2026-12-17)


### Features

* **api:** SDK now tracks SolidPing v0.70.0 ([#37](https://github.com/fclairamb/solidping-php/issues/37)) ([68fcf5d](https://github.com/fclairamb/solidping-php/commit/68fcf5d32f096fd9739a87ed3e991ea76478925d))
  * **Audit streams:** channels can stream the organization's audit log: `auditStream` on create/update channel requests (`AuditStreamRequest`), and `Channel` exposes it with its delivery status (`AuditStreamStatus`: state, pending count, last error, pause/stop reason)
  * **Sample checks:** `sample` flag on checks (`Check`, `CheckListItem`, `UpdateCheckRequest`, with `sampleState`) and a `sample` filter on `listChecks`
  * `Channel` lists the names of its secret headers (`secretHeaderNames`)

## [0.12.0](https://github.com/fclairamb/solidping-php/compare/v0.11.0...v0.12.0) (2026-12-15)


### Features

* **api:** SDK now tracks SolidPing v0.69.2 (no change to the API surface since v0.69.1) ([#35](https://github.com/fclairamb/solidping-php/issues/35)) ([c308c6d](https://github.com/fclairamb/solidping-php/commit/c308c6d83850b66fd1d3e1095a934e1ea9aaca02))

## [0.11.0](https://github.com/fclairamb/solidping-php/compare/v0.10.0...v0.11.0) (2026-12-14)


### Features

* **api:** SDK now tracks SolidPing v0.69.1 (no change to the API surface since v0.69.0) ([#33](https://github.com/fclairamb/solidping-php/issues/33)) ([773e67a](https://github.com/fclairamb/solidping-php/commit/773e67a5b5bf543615eafada412d239a6bc7c4e0))

## [0.10.0](https://github.com/fclairamb/solidping-php/compare/v0.9.0...v0.10.0) (2026-12-14)


### Features

* **api:** SDK regenerated from SolidPing v0.69.0's API: status pages can set how often their public page refreshes itself (`refreshIntervalSeconds`, default 30 s, one of 0, 15, 30, 60 or 300, 0 turning the automatic refresh off) on `StatusPage`, `CreateStatusPageRequest` and `UpdateStatusPageRequest`; checks gain the `mqtt-listen` type (`Check::TYPE_MQTT_LISTEN`) ([#31](https://github.com/fclairamb/solidping-php/issues/31)) ([b7d5437](https://github.com/fclairamb/solidping-php/commit/b7d5437d8f80793bc40db124074930aadaef0b4a))

## [0.9.0](https://github.com/fclairamb/solidping-php/compare/v0.8.0...v0.9.0) (2026-12-12)


### Features

* **api:** SDK now tracks SolidPing v0.68.0 (no change to the API surface since v0.67.1) ([#29](https://github.com/fclairamb/solidping-php/issues/29)) ([138df21](https://github.com/fclairamb/solidping-php/commit/138df212f84e4f0c51fa57b8f37381e71db6fbc0))

## [0.8.0](https://github.com/fclairamb/solidping-php/compare/v0.7.0...v0.8.0) (2026-12-10)


### Features

* **api:** SDK regenerated from SolidPing v0.67.1's API (no change to the API surface since v0.67.0) ([#27](https://github.com/fclairamb/solidping-php/issues/27)) ([18cc9b5](https://github.com/fclairamb/solidping-php/commit/18cc9b50e4415e060b67bd81b98bd9b2f1da38f7))

## [0.7.0](https://github.com/fclairamb/solidping-php/compare/v0.6.0...v0.7.0) (2026-12-10)


### Features

* **api:** SDK regenerated from SolidPing v0.67.0's API: status page availability settings gain `excludeMaintenance` (`AvailabilitySettings`, default true), which leaves the probes recorded during an active maintenance window out of the availability bars and percentages, a bar failing or measured only during maintenance rendering as "maintenance" ([#25](https://github.com/fclairamb/solidping-php/issues/25)) ([b46e6c5](https://github.com/fclairamb/solidping-php/commit/b46e6c5e9e0d4f3daa1500074e5de65027b7c2fe))

## [0.6.0](https://github.com/fclairamb/solidping-php/compare/v0.5.0...v0.6.0) (2026-12-08)


### Features

* **api:** SDK regenerated from SolidPing v0.66.0's API: status page components can be aggregates of checks picked by labels or by hand (`selector`, `ResourceSelector`, with `memberCount`, `selectorMatchTotal` and the deleted hand-picked checks); declared incidents list the checks and check groups they cover (`IncidentDetail::$targets`, `IncidentTarget`); checks report whether the caller may edit them (`canEdit`); HTTP checks can reuse their connection between probes (`reuseConnections`, with `connection_reused` in the results) and SSL checks can require a post-quantum key exchange or certificate (`requirePostQuantum`, `requirePostQuantumCertificate`) ([#23](https://github.com/fclairamb/solidping-php/issues/23)) ([52b773a](https://github.com/fclairamb/solidping-php/commit/52b773a5a0ade42ed7c13d8e8c1007d8f0754e11))

## [0.5.0](https://github.com/fclairamb/solidping-php/compare/v0.4.0...v0.5.0) (2026-12-06)


### Features

* **api:** SDK regenerated from SolidPing v0.65.0's API: status page settings gain `subscriptions` (`SubscriptionsSettings`), the visitor subscription widget (email double opt-in and RSS/Atom link), with `hidden` to hide it on the public page while the subscribe endpoints and feeds keep answering ([#21](https://github.com/fclairamb/solidping-php/issues/21)) ([a6c763b](https://github.com/fclairamb/solidping-php/commit/a6c763bf3da1f716c34a8289ea2137f1ba06c515))

## [0.4.0](https://github.com/fclairamb/solidping-php/compare/v0.3.1...v0.4.0) (2026-12-04)


### Features

* **api:** SDK regenerated from SolidPing v0.64.0's API: public incidents list the components they affect (`components`, `PublicComponentImpact`) and their updates the component status changes (`componentChanges`, `ComponentChange`); status counts and status pages gain a `partial` status; status page resources report their own impact; sections get their own `status`, `statusCounts` and `settings` (`StatusPageSectionSettings`) ([#19](https://github.com/fclairamb/solidping-php/issues/19)) ([ea3ab53](https://github.com/fclairamb/solidping-php/commit/ea3ab53763caee127d0f427837a22455a6a213a0))

## [0.3.1](https://github.com/fclairamb/solidping-php/compare/v0.3.0...v0.3.1) (2026-12-03)


### Bug Fixes

* **release:** a SolidPing bump that leaves the API unchanged no longer cuts a new SDK version: generated files stop recording the server version, so only a real API change releases ([#17](https://github.com/fclairamb/solidping-php/issues/17)) ([8d8c62c](https://github.com/fclairamb/solidping-php/commit/8d8c62c869f5eb3da0a1abc61ff3fff855583961))

## [0.3.0](https://github.com/fclairamb/solidping-php/compare/v0.2.0...v0.3.0) (2026-12-03)


### Features

* **api:** SDK regenerated from SolidPing v0.62.1's API (no change to the API surface since v0.62.0) ([#15](https://github.com/fclairamb/solidping-php/issues/15)) ([07432f5](https://github.com/fclairamb/solidping-php/commit/07432f52f8acd38e528b3854172f1cd0c55c7dae))

## [0.2.0](https://github.com/fclairamb/solidping-php/compare/v0.1.0...v0.2.0) (2026-12-03)


### Features

* **api:** SDK regenerated from SolidPing v0.62.0's API (through v0.60.0) ([#11](https://github.com/fclairamb/solidping-php/issues/11), [#13](https://github.com/fclairamb/solidping-php/issues/13)) ([93b610d](https://github.com/fclairamb/solidping-php/commit/93b610df2a973ec8deba44016d799937c08ab747), [64854c0](https://github.com/fclairamb/solidping-php/commit/64854c02754b100d76e6b2a0d84bbdb99738e4e4))

## 0.1.0 (2026-11-29)


### Features

* PHP SDK generated from SolidPing's OpenAPI spec ([#4](https://github.com/fclairamb/solidping-php/issues/4)) ([22b6c6c](https://github.com/fclairamb/solidping-php/commit/22b6c6cefd94b55d60134c6021ede9db3dfd2659))
