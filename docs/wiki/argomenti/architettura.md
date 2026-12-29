---
title: "Activity · Architettura e principi"
type: reference
status: active
created: 2026-12-24
updated: 2026-12-24
tags: [wiki, activity, architettura]
qmd: "Activity Architettura e principi"
---

# Activity · Architettura e principi

Note del modulo su questo argomento. Ogni sezione vale alla data scritta nei metadati della sua fonte: prima di applicarla va confrontata con il codice, le decisioni in `docs/adr/` e i contratti.

- [Activity Module: Patterns](#patterns-25969847e2) · `patterns.md` · stato draft

<a id="patterns-25969847e2"></a>

## Activity Module: Patterns

Fonte `patterns.md` · stato draft

#### Audit Trail Pattern

✅ Log all state changes in Actions:
```php
class UpdateUserAction {
    public function execute(User $user, array $data) {
        $oldEmail = $user->email;
        $user->update($data);

        (new LogActivityAction)->execute([
            'description' => 'Email changed',
            'type' => 'user.email_changed',
            'properties' => ['old' => $oldEmail, 'new' => $data['email']],
        ]);
    }
}
```

#### Event Sourcing Pattern

✅ Use event sourcing for critical workflows:
- Log immutable events in `activities` table
- Never delete activities (only archive)
- Replay events to reconstruct state

#### Query Pattern

✅ Filter by causer, subject, type:
```php
Activity::where('causer_type', User::class)
    ->where('type', 'post.created')
    ->orderBy('created_at', 'desc')
    ->get();
```
