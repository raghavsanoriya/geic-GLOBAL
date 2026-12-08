<?php

use App\Support\DubaiPage;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('counselling_enquiries', function (Blueprint $table) {
            $table->string('preferred_time_slot', 32)->nullable()->after('preferred_intake')->index();
        });

        Schema::create('dubai_counselling_slots', function (Blueprint $table) {
            $table->id();
            $table->string('slot', 32)->unique();
            $table->unsignedSmallInteger('capacity')->default(DubaiPage::TIME_SLOT_CAPACITY);
            $table->boolean('is_blocked')->default(false);
            $table->timestamps();
        });

        Schema::create('dubai_counselling_bookings', function (Blueprint $table) {
            $table->id();
            $table->foreignId('slot_id')->constrained('dubai_counselling_slots')->cascadeOnDelete();
            $table->foreignId('enquiry_id')->unique()->constrained('counselling_enquiries')->cascadeOnDelete();
            $table->timestamps();

            $table->index(['slot_id', 'created_at']);
        });

        $now = now();
        DB::table('dubai_counselling_slots')->insert(array_map(fn (string $slot): array => [
            'slot' => $slot,
            'capacity' => DubaiPage::TIME_SLOT_CAPACITY,
            'is_blocked' => in_array($slot, DubaiPage::FULL_TIME_SLOTS, true),
            'created_at' => $now,
            'updated_at' => $now,
        ], DubaiPage::TIME_SLOTS));
    }

    public function down(): void
    {
        Schema::dropIfExists('dubai_counselling_bookings');
        Schema::dropIfExists('dubai_counselling_slots');

        Schema::table('counselling_enquiries', function (Blueprint $table) {
            $table->dropColumn('preferred_time_slot');
        });
    }
};
