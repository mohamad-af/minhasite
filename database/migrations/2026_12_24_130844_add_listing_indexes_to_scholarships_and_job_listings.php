<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('scholarships', function (Blueprint $table) {
            $table->index(['is_published', 'is_featured']);
            $table->index(['is_published', 'deadline']);
            $table->index('country');
            $table->index('degree_level');
            $table->index('funding_type');
        });

        Schema::table('job_listings', function (Blueprint $table) {
            $table->index(['is_published', 'is_featured']);
            $table->index(['is_published', 'deadline']);
            $table->index('location');
            $table->index('workplace_type');
            $table->index('employment_type');
            $table->index('experience_level');
        });
    }

    public function down(): void
    {
        Schema::table('scholarships', function (Blueprint $table) {
            $table->dropIndex(['is_published', 'is_featured']);
            $table->dropIndex(['is_published', 'deadline']);
            $table->dropIndex(['country']);
            $table->dropIndex(['degree_level']);
            $table->dropIndex(['funding_type']);
        });

        Schema::table('job_listings', function (Blueprint $table) {
            $table->dropIndex(['is_published', 'is_featured']);
            $table->dropIndex(['is_published', 'deadline']);
            $table->dropIndex(['location']);
            $table->dropIndex(['workplace_type']);
            $table->dropIndex(['employment_type']);
            $table->dropIndex(['experience_level']);
        });
    }
};
