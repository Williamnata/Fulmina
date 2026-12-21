<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('depoimentos', function (Blueprint $t) {
            $t->id();
            $t->string('nome', 80);
            $t->string('empresa', 100);
            $t->string('cargo', 80)->nullable();
            $t->string('texto', 500);
            $t->boolean('aprovado')->default(false);
            $t->timestamps();
        });
    }
    public function down(): void
    {
        Schema::dropIfExists('depoimentos');
    }
};
