<?php

declare(strict_types=1);
use Illuminate\Http\Request;
use Modules\Activity\Actions\Log\AuthorizeLogAccessAction;
use Modules\Activity\Actions\Log\DownloadLogFileAction;
use Modules\Activity\Exceptions\InvalidLogFileException;
use Modules\Xot\Http\Middleware\EnsureMultiFactorChallengePassedMiddleware;

use function Laravel\Folio\middleware;
use function Laravel\Folio\render;

middleware([EnsureMultiFactorChallengePassedMiddleware::class]);

/*
 * Download di un file di log scelto nella pagina Log: GET /api/log-download?file=<percorso relativo a storage/logs>.
 *
 * Pagina Folio + Action al posto di un Controller (regola "No Controllers"). Folio monta `pages/api` su `/api` con il
 * middleware `web`, quindi vale il login della sessione del pannello. Nessun middleware `auth` di Laravel: per un utente
 * non autenticato si risponde 403 invece di reindirizzare a una rotta di login che qui potrebbe non esistere.
 *
 * Risposte: 403 se non autorizzato, 404 se il file non e' valido (fuori da storage/logs, non .log, inesistente),
 * altrimenti il file in streaming, mascherato PII riga per riga salvo disattivazione esplicita
 * (DownloadLogFileAction / MaskLogPiiAction, #49).
 *
 * Il secondo fattore e' lo stesso delle altre rotte di download fuori dal pannello: il login del front office apre la
 * sessione con la sola password, e i log sono di tutti i clienti (#1310). Un ospite lo attraversa e riceve 403.
 */
middleware([EnsureMultiFactorChallengePassedMiddleware::class]);

render(function (Request $request) {
    abort_unless(app(AuthorizeLogAccessAction::class)->execute($request->user()), 403);

    $file = $request->query('file');
    if (! is_string($file) || $file === '') {
        abort(404);
    }

    try {
        return app(DownloadLogFileAction::class)->execute($file);
    } catch (InvalidLogFileException) {
        abort(404);
    }
});
?>
