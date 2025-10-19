<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;

use App\Models\Souscription;

class FixMiseCycle extends Command
{
    protected $signature = 'fix:mise-cycle';

    protected $description = 'Corrige les souscriptions avec mise_cycle null en la remplaçant par mise_personnalisee';

    public function handle()
    {
        $souscriptions = Souscription::whereNull('mise_cycle')
            ->orWhere('mise_cycle', 0)
            ->get();

        if ($souscriptions->isEmpty()) {
            $this->info('✅ Toutes les souscriptions ont une mise_cycle valide.');
            return;
        }

        foreach ($souscriptions as $s) {
            if ($s->mise_personnalisee && $s->mise_personnalisee > 0) {
                $s->mise_cycle = $s->mise_personnalisee;
                $s->save();
                $this->line("✅ Mise à jour souscription ID {$s->id} → mise_cycle = {$s->mise_personnalisee}");
            } else {
                $this->warn("⚠️ Souscription ID {$s->id} a une mise_personnalisee invalide.");
            }
        }

        $this->info('🎯 Correction terminée.');
    }
}
