<?php

use App\RequestStatus;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('requests', function (Blueprint $table) {
            $table->id();
            $table->string('clientName');
            $table->string('phone');
            $table->text('address');
            $table->text('problemText');
            $table->enum('status', RequestStatus::values())
                ->default(RequestStatus::New->value);
            $table->unsignedBigInteger('assignedTo')->nullable();
            $table->foreign('assignedTo')->references('id')->on('users')->onDelete('cascade');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('requests');
    }
};
