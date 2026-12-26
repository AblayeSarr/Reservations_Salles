<?php

use Illuminate\Database\Capsule\Manager as Capsule;

return new class {
    public function up(Capsule $capsule): void
    {
        $schema = $capsule->getConnection()->getSchemaBuilder();

        if (!$schema->hasTable('salle_images')) {
            $schema->create('salle_images', function ($table) {
                $table->increments('id');
                $table->unsignedInteger('salle_id');
                $table->string('chemin', 500);
                $table->unsignedTinyInteger('position')->default(1);
                $table->timestamps();

                $table->index('salle_id');
            });
        }
    }

    public function down(Capsule $capsule): void
    {
        $schema = $capsule->getConnection()->getSchemaBuilder();
        $schema->dropIfExists('salle_images');
    }
};
