<?php

use Illuminate\Database\Capsule\Manager as Capsule;

return new class {
    public function up(Capsule $capsule): void
    {
        $schema = $capsule->getConnection()->getSchemaBuilder();

        $schema->create('utilisateurs', function ($table) {
            $table->id();
            $table->string('nom', 120);
            $table->string('email', 255)->unique();
            $table->string('mot_de_passe', 255);
            $table->enum('role', ['responsable', 'administrateur'])
                ->default('responsable');
            $table->boolean('actif')->default(true);
            $table->timestamps();
        });
    }

    public function down(Capsule $capsule): void
    {
        $capsule->getConnection()->getSchemaBuilder()->dropIfExists('utilisateurs');
    }
};
