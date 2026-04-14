<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('lendings', function (Blueprint $table) {
            $table->id();
            $table->foreignId('item_id')->constrained()->cascadeOnDelete();
            
            $table->integer('total');
            $table->string('name');
            $table->text('note')->nullable();
            $table->date('date');
            $table->text('borrow_signature'); 
            
            $table->string('returner_name')->nullable(); 
            $table->integer('returned_total')->nullable(); 
            $table->text('return_note')->nullable(); 
            $table->text('return_signature')->nullable(); 
            $table->date('returned_at')->nullable();
            
            $table->string('edited_by');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('lendings');
    }
};