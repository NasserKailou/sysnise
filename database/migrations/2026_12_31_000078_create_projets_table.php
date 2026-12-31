<?php

use App\Support\Protection;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Base existante : la table est déjà là, on ne touche à rien
        if (Schema::hasTable('projets')) {
            return;
        }

        Schema::create('projets', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->string('sigle', 255);
            $table->string('intitule', 255);
            $table->bigInteger('statut_projet_id')->nullable();
            $table->bigInteger('priorite_id')->nullable();
            $table->bigInteger('institution_tutelle_id')->nullable();
            $table->string('contact', 255)->nullable();
            $table->integer('annee_demarrage')->nullable();
            $table->date('date_debut_prevue')->nullable();
            $table->date('date_fin_prevue')->nullable();
            $table->date('date_approbation')->nullable();
            $table->date('date_signature')->nullable();
            $table->date('date_mise_en_vigueur')->nullable();
            $table->date('date_debut_effective')->nullable();
            $table->date('date_fin_effective')->nullable();
            $table->integer('duree')->nullable();
            $table->double('cout')->nullable();
            $table->double('cout_devise')->nullable();
            $table->bigInteger('devise_id')->nullable();
            $table->date('date_prorogation')->nullable();
            $table->date('date_cloture_prorogation')->nullable();
            $table->integer('duree_prorogation')->nullable();
            $table->bigInteger('projet_id')->nullable();
            $table->bigInteger('cadre_developpement_id')->nullable();
            $table->bigInteger('user_id')->nullable();
            $table->boolean('dispose_organe_pilotage')->nullable();
            $table->boolean('a_audit_regulier')->nullable();
            $table->text('problemes_rencontres')->nullable();
            $table->text('solutions_proposees')->nullable();
            $table->text('recommandations')->nullable();
            $table->string('rapport_rempli_par', 255)->nullable();
            $table->date('rapport_date_remplissage')->nullable();
            $table->timestamp('created_at', 6)->nullable()->useCurrent();
            $table->timestamp('updated_at', 6)->nullable()->useCurrent();
            $table->timestamp('deleted_on', 6)->nullable();
        });
    }

    public function down(): void
    {
        Protection::supprimerSiVide('projets');
    }
};
