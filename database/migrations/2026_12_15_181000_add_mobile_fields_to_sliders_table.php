<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('sliders', function (Blueprint $table) {
            if (!Schema::hasColumn('sliders', 'mobile_photo')) {
                $table->string('mobile_photo')->nullable()->after('background_photo');
            }
            if (!Schema::hasColumn('sliders', 'mobile_background_photo')) {
                $table->string('mobile_background_photo')->nullable()->after('mobile_photo');
            }
            if (!Schema::hasColumn('sliders', 'mobile_content')) {
                $table->text('mobile_content')->nullable()->after('mobile_background_photo');
            }
        });
    }

    public function down(): void
    {
        Schema::table('sliders', function (Blueprint $table) {
            $table->dropColumn(['mobile_photo', 'mobile_background_photo', 'mobile_content']);
        });
    }
};
