
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('schedules', function (Blueprint $table) {
            $table->string('day', 15)->nullable()->after('schedule_date');
            $table->unsignedTinyInteger('sks')->nullable()->after('end_time');
            $table->date('schedule_date')->nullable()->change();
        });
    }

    public function down(): void
    {
        Schema::table('schedules', function (Blueprint $table) {
            $table->date('schedule_date')->nullable(false)->change();
            $table->dropColumn(['day', 'sks']);
        });
    }
};
