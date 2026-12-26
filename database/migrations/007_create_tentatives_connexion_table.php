<?php

use Illuminate\Database\Capsule\Manager as Capsule;

return new class {
    public function up(Capsule $capsule): void
    {
        $schema = $capsule->getConnection()->getSchemaBuilder();

        if (!$schema->hasTable('tentatives_connexion')) {
            $schema->create('tentatives_connexion', function ($table) {
                // Empreinte SHA-256 de l'email : aucune adresse en clair.
                $table->char('cle', 64)->primary();
                $table->unsignedInteger('nombre')->default(0);
                // Horodatage Unix, indépendant du fuseau horaire de la base.
                $table->unsignedBigInteger('expire_le');

                $table->index('expire_le');
            });
        }
    }

    public function down(Capsule $capsule): void
    {
        $capsule->getConnection()->getSchemaBuilder()->dropIfExists('tentatives_connexion');
    }
};
