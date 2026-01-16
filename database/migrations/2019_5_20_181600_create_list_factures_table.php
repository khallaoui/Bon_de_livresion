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
        Schema::create('list_factures', function (Blueprint $table) {
            $table->id();
            $table->string('commande_par')->default('SCORTIS EURL 920479 38 RUE ST DENIS 92700 COLOMBES');
            $table->string('facture_a')->default('SCORTIS EURL 920479 38 RUE ST DENIS 92700 COLOMBES');
            $table->string('matricule')->default('788990065');
            $table->float('prix_ht')->nullable();
            $table->float('TVA')->default(0);
            $table->date('date_facture')->default('2023-09-14');
            
            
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
        Schema::dropIfExists('list_factures');
    }
};
