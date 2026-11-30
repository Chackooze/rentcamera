<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::table('orders', function (Blueprint $t) {
            $t->string('pickup_photo')->nullable();
            $t->string('pickup_note', 300)->nullable();
            $t->dateTime('picked_up_at')->nullable();
            $t->string('return_photo')->nullable();
            $t->string('return_note', 300)->nullable();
            $t->dateTime('return_submitted_at')->nullable();
            $t->dateTime('returned_at')->nullable();
        });
    }
    public function down(): void {
        Schema::table('orders', fn (Blueprint $t) => $t->dropColumn(['pickup_photo', 'pickup_note', 'picked_up_at', 'return_photo', 'return_note', 'return_submitted_at', 'returned_at']));
    }
};
