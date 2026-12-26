<?php

use Illuminate\Database\Capsule\Manager as Capsule;

return new class {
    public function up(Capsule $capsule): void
    {
        $schema = $capsule->getConnection()->getSchemaBuilder();
        $connection = $capsule->getConnection();

        if ($schema->hasTable('utilisateurs') && !$schema->hasColumn('utilisateurs', 'actif')) {
            $schema->table('utilisateurs', function ($table) {
                $table->boolean('actif')->default(true)->after('role');
            });
        }

        if ($schema->hasTable('reservations') && !$schema->hasColumn('reservations', 'utilisateur_id')) {
            $schema->table('reservations', function ($table) {
                $table->unsignedBigInteger('utilisateur_id')->nullable()->after('salle_id');
                $table->index('utilisateur_id');
            });
        }
    }

    public function down(Capsule $capsule): void
    {
        $schema = $capsule->getConnection()->getSchemaBuilder();

        if ($schema->hasTable('reservations') && $schema->hasColumn('reservations', 'utilisateur_id')) {
            $schema->table('reservations', function ($table) {
                $table->dropColumn('utilisateur_id');
            });
        }

        if ($schema->hasTable('utilisateurs') && $schema->hasColumn('utilisateurs', 'actif')) {
            $schema->table('utilisateurs', function ($table) {
                $table->dropColumn('actif');
            });
        }
    }
};
