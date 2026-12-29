---
title: "INDEX contratti — Activity"
type: index
module: Activity
status: active
created: 2026-11-23
updated: 2026-12-24
qmd: "activity contracts index copertura invarianti log viewer audit"
---

# Indice dei contratti — Activity

Ogni file `type: contract` descrive una Action del modulo con le sei sezioni canoniche
(`Input`, `Output`, `Invarianti`, `Effetti collaterali`, `Errori`, `Non fa`) e il marker
`action: <FQCN>` nella frontmatter. La classe implementatrice rimanda al file con
`@contract docs/contracts/<file>.md` nel docblock.

## Audit e registro delle attività

| Contratto | Action | File |
|---|---|---|
| [LogActivityAction](operazioni-generali.md#log-activity-action-09609e9fdc) | `Modules\Activity\Actions\LogActivityAction` | [log-activity-action.md](operazioni-generali.md#log-activity-action-09609e9fdc) |
| [ActivityLogger](operazioni-generali.md#activity-logger-6c3ff51c92) | `Modules\Activity\Actions\ActivityLogger` | [activity-logger.md](operazioni-generali.md#activity-logger-6c3ff51c92) |
| [RecordSubjectActivityAction](operazioni-generali.md#record-subject-activity-action-201bf29d9d) | `Modules\Activity\Actions\RecordSubjectActivityAction` | [record-subject-activity-action.md](operazioni-generali.md#record-subject-activity-action-201bf29d9d) |
| [RedactModelAttributesAction](operazioni-generali.md#redact-model-attributes-action-6f8cacdd1c) | `Modules\Activity\Actions\RedactModelAttributesAction` | [redact-model-attributes-action.md](operazioni-generali.md#redact-model-attributes-action-6f8cacdd1c) |
| [LogModelCreatedAction](operazioni-generali.md#log-model-created-action-5bb32697e1) | `Modules\Activity\Actions\LogModelCreatedAction` | [log-model-created-action.md](operazioni-generali.md#log-model-created-action-5bb32697e1) |
| [LogModelUpdatedAction](operazioni-generali.md#log-model-updated-action-1fff213f69) | `Modules\Activity\Actions\LogModelUpdatedAction` | [log-model-updated-action.md](operazioni-generali.md#log-model-updated-action-1fff213f69) |
| [LogModelDeletedAction](operazioni-generali.md#log-model-deleted-action-6d65b26272) | `Modules\Activity\Actions\LogModelDeletedAction` | [log-model-deleted-action.md](operazioni-generali.md#log-model-deleted-action-6d65b26272) |
| [LogUserLoginAction](operazioni-generali.md#log-user-login-action-39759707ec) | `Modules\Activity\Actions\LogUserLoginAction` | [log-user-login-action.md](operazioni-generali.md#log-user-login-action-39759707ec) |
| [LogUserLogoutAction](operazioni-generali.md#log-user-logout-action-70831ff48a) | `Modules\Activity\Actions\LogUserLogoutAction` | [log-user-logout-action.md](operazioni-generali.md#log-user-logout-action-70831ff48a) |
| [RestoreActivityAction](operazioni-generali.md#restore-activity-action-259c5df6f3) | `Modules\Activity\Actions\RestoreActivityAction` | [restore-activity-action.md](operazioni-generali.md#restore-activity-action-259c5df6f3) |
| [ActivityMaintenanceAction](operazioni-generali.md#activity-maintenance-action-c7517d3673) | `Modules\Activity\Actions\ActivityMaintenanceAction` | [activity-maintenance-action.md](operazioni-generali.md#activity-maintenance-action-c7517d3673) |
| [ApplyActivityConfigAction](operazioni-generali.md#apply-activity-config-action-1653271170) | `Modules\Activity\Actions\Config\ApplyActivityConfigAction` | [apply-activity-config-action.md](operazioni-generali.md#apply-activity-config-action-1653271170) |

## Query del registro

| Contratto | Action | File |
|---|---|---|
| [GetUserActivitiesAction](query.md#get-user-activities-action-56dfc110a1) | `Modules\Activity\Actions\Query\GetUserActivitiesAction` | [get-user-activities-action.md](query.md#get-user-activities-action-56dfc110a1) |
| [GetActivitiesByTypeAction](query.md#get-activities-by-type-action-97c0a3c9fc) | `Modules\Activity\Actions\Query\GetActivitiesByTypeAction` | [get-activities-by-type-action.md](query.md#get-activities-by-type-action-97c0a3c9fc) |
| [GetRecentActivitiesAction](query.md#get-recent-activities-action-73aaeb33a9) | `Modules\Activity\Actions\Query\GetRecentActivitiesAction` | [get-recent-activities-action.md](query.md#get-recent-activities-action-73aaeb33a9) |
| [GetActivityStatisticsAction](query.md#get-activity-statistics-action-30cf315dca) | `Modules\Activity\Actions\Query\GetActivityStatisticsAction` | [get-activity-statistics-action.md](query.md#get-activity-statistics-action-30cf315dca) |
| [GetSubjectActivityLogAction](query.md#get-subject-activity-log-action-0dd7b1dae6) | `Modules\Activity\Actions\Query\GetSubjectActivityLogAction` | [get-subject-activity-log-action.md](query.md#get-subject-activity-log-action-0dd7b1dae6) |
| [GetModelActivitiesAction](query.md#get-model-activities-action-2ed580aa9f) | `Modules\Activity\Actions\Query\GetModelActivitiesAction` | [get-model-activities-action.md](query.md#get-model-activities-action-2ed580aa9f) |

## Schema e pulizia

| Contratto | Action | File |
|---|---|---|
| [CheckActivityLogWritableAction](schema.md#check-activity-log-writable-action-dd1ec77347) | `Modules\Activity\Actions\Schema\CheckActivityLogWritableAction` | [check-activity-log-writable-action.md](schema.md#check-activity-log-writable-action-dd1ec77347) |
| [IsActivityLogSchemaWritableAction](schema.md#is-activity-log-schema-writable-action-54979a395a) | `Modules\Activity\Actions\Schema\IsActivityLogSchemaWritableAction` | [is-activity-log-schema-writable-action.md](schema.md#is-activity-log-schema-writable-action-54979a395a) |

## Visualizzatore e download dei log

| Contratto | Action | File |
|---|---|---|
| [AuthorizeLogAccessAction](log.md#authorize-log-access-action-ec712946c2) | `Modules\Activity\Actions\Log\AuthorizeLogAccessAction` | [authorize-log-access-action.md](log.md#authorize-log-access-action-ec712946c2) |
| [GetLogDirectoryAction](log.md#get-log-directory-action-6002064279) | `Modules\Activity\Actions\Log\GetLogDirectoryAction` | [get-log-directory-action.md](log.md#get-log-directory-action-6002064279) |
| [GetLogFilePathAction](log.md#get-log-file-path-action-cedf39dea0) | `Modules\Activity\Actions\Log\GetLogFilePathAction` | [get-log-file-path-action.md](log.md#get-log-file-path-action-cedf39dea0) |
| [BuildLogViewerStateAction](log.md#build-log-viewer-state-action-01f3d1806b) | `Modules\Activity\Actions\Log\BuildLogViewerStateAction` | [build-log-viewer-state-action.md](log.md#build-log-viewer-state-action-01f3d1806b) |
| [ListLogFilesAction](log.md#list-log-files-action-2cd9c2aeb4) | `Modules\Activity\Actions\Log\ListLogFilesAction` | [list-log-files-action.md](log.md#list-log-files-action-2cd9c2aeb4) |
| [BuildLogFileTreeAction](log.md#build-log-file-tree-action-b6d8ccfa79) | `Modules\Activity\Actions\Log\BuildLogFileTreeAction` | [build-log-file-tree-action.md](log.md#build-log-file-tree-action-b6d8ccfa79) |
| [ReadLogTailAction](log.md#read-log-tail-action-4c550f45c0) | `Modules\Activity\Actions\Log\ReadLogTailAction` | [read-log-tail-action.md](log.md#read-log-tail-action-4c550f45c0) |
| [ParseLogEntriesAction](log.md#parse-log-entries-action-82a95eccb5) | `Modules\Activity\Actions\Log\ParseLogEntriesAction` | [parse-log-entries-action.md](log.md#parse-log-entries-action-82a95eccb5) |
| [FilterLogEntriesAction](log.md#filter-log-entries-action-8f2cce8fba) | `Modules\Activity\Actions\Log\FilterLogEntriesAction` | [filter-log-entries-action.md](log.md#filter-log-entries-action-8f2cce8fba) |
| [DownloadLogFileAction](log.md#download-log-file-action-8b5cd0da3f) | `Modules\Activity\Actions\Log\DownloadLogFileAction` | [download-log-file-action.md](log.md#download-log-file-action-8b5cd0da3f) |

## Note

- Le decisioni dietro i contratti stanno in [../adr/](../adr/README.md).
- Il template per un nuovo contratto e' [_template.md](_template.md); il formato e' descritto in [README.md](README.md).
