<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('group_messages', function (Blueprint $table): void {
            $table->foreignId('task_id')->nullable()->after('user_id')->constrained('tasks')->cascadeOnDelete();
            $table->index(['group_id', 'task_id']);
        });
    }

    public function down(): void
    {
        Schema::table('group_messages', function (Blueprint $table): void {
            $table->dropForeign(['task_id']);
            $table->dropIndex(['group_id', 'task_id']);
            $table->dropColumn('task_id');
        });
    }
};
