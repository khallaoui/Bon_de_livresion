<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('bon_livraisons', function (Blueprint $table) {
            $table->id();
            $table->date('date_livraison');
            $table->string('matricule');
            $table->double('prix_total');
            $table->string('name_client');
            $table->string('category_droit');
            $table->string('product_droit');
            $table->string('sphere_droit');
            $table->string('cylindre_droit');
            $table->string('axe_droit');
            $table->integer('quantite_droit');
            $table->string('category_gauche');
            $table->string('product_gauche');
            $table->string('sphere_gauche');
            $table->string('cylindre_gauche');
            $table->string('axe_gauche');
            $table->integer('quantite_gauche');
            //
            $table->string('code_client')->default('13347853314');
            $table->date('date_commande')->nullable();
            $table->string('n_commande')->nullable();
            // $table->string('information_acheteur')->default('SCORTIS OPTIC 2000  FRANCE');
            $table->string('information_acheteur_row1')->default('SCORTIS OPTIC 2000');
            $table->string('information_acheteur_row2')->default('38 rue Saint Denis');
            $table->string('information_acheteur_row3')->default('92700 COLOMBES');
            $table->string('information_acheteur_row4')->default('FRANCE');
            $table->string('information_acheteur_row5')->default('N° de TVA Intraco :');
            $table->string('information_acheteur_row6')->default('FR75479118911');


            $table->string('livre_a')->default('SCORTIS OPTIC 2000 38 rue Saint Denis 92700 COLOMBES FRANCE');
            $table->string('diametre_droit')->nullable();
            $table->string('rayon_droit')->nullable();
            $table->string('porteur_droit')->nullable();
            $table->string('diametre_gauche')->nullable();
            $table->string('rayon_gauche')->nullable();
            $table->string('porteur_gauche')->nullable();

            $table->unsignedBigInteger('facture_id')->nullable();
            
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('bon_livraisons');
    }
};
