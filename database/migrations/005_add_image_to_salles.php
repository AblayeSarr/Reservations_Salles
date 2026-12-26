<?php

use Illuminate\Database\Capsule\Manager as Capsule;

return new class {
    public function up(Capsule $capsule): void
    {
        $schema = $capsule->getConnection()->getSchemaBuilder();

        if ($schema->hasTable('salles') && !$schema->hasColumn('salles', 'image')) {
            $schema->table('salles', function ($table) {
                $table->string('image', 255)->nullable()->after('type');
            });
        }
    }

    public function down(Capsule $capsule): void
    {
        $schema = $capsule->getConnection()->getSchemaBuilder();

        if ($schema->hasTable('salles') && $schema->hasColumn('salles', 'image')) {
            $schema->table('salles', function ($table) {
                $table->dropColumn('image');
            });
        }
    }
};
