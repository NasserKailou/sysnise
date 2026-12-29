<?php

namespace App\Console\Commands;

use App\Support\Access\RouteSynchronizer;
use Illuminate\Console\Command;

class SyncAccessCommand extends Command
{
    protected $signature = "access:sync {--prune : Supprimer les correspondances de routes qui n’existent plus}";

    protected $description = "Crée les fonctionnalités (permissions) manquantes à partir des routes protégées";

    public function handle(RouteSynchronizer $synchronizer): int
    {
        $stats = $synchronizer->sync((bool) $this->option("prune"));

        $this->info("Routes protégées analysées : {$stats["routes"]}");
        $this->line("Nouvelles routes référencées : {$stats["new_routes"]}");
        $this->line("Nouvelles fonctionnalités     : {$stats["new_permissions"]}");
        $this->line("Routes orphelines             : {$stats["orphans"]}" . ($stats["pruned"] ? " ({$stats["pruned"]} supprimées)" : ""));

        return self::SUCCESS;
    }
}
