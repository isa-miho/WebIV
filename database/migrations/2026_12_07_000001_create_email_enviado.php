<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // registro de cada e-mail de venda enviado (ou que falhou)
        Schema::create('email_enviado', function (Blueprint $table) {
            $table->id();
            $table->foreignId('venda_id')->nullable()->constrained('venda')->nullOnDelete();
            $table->string('destinatario');
            $table->string('assunto');
            $table->longText('corpo');                  // HTML do e-mail
            $table->string('situacao');                 // enviado ou falhou
            $table->text('erro')->nullable();           // motivo, quando falha
            $table->dateTime('enviado_em');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('email_enviado');
    }
};
