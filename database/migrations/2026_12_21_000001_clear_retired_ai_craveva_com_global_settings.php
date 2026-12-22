<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('global_settings')) {
            return;
        }

        if (Schema::hasColumn('global_settings', 'ai_assistant_widget_embed_code')) {
            DB::table('global_settings')
                ->where('ai_assistant_widget_embed_code', 'like', '%ai.craveva.com%')
                ->update([
                    'ai_assistant_widget_embed_code' => null,
                ]);
        }

        if (Schema::hasColumn('global_settings', 'ai_assistant_widget_api_base')) {
            DB::table('global_settings')
                ->where('ai_assistant_widget_api_base', 'like', '%ai.craveva.com%')
                ->update([
                    'ai_assistant_widget_api_base' => null,
                    'ai_assistant_widget_agent_id' => null,
                    'ai_assistant_widget_api_key' => null,
                ]);
        }

        if (Schema::hasColumn('global_settings', 'ai_workspace_embed_code')) {
            DB::table('global_settings')
                ->where('ai_workspace_embed_code', 'like', '%ai.craveva.com%')
                ->update([
                    'ai_workspace_embed_code' => null,
                ]);
        }

        if (Schema::hasColumn('global_settings', 'ai_workspace_api_base')) {
            DB::table('global_settings')
                ->where('ai_workspace_api_base', 'like', '%ai.craveva.com%')
                ->update([
                    'ai_workspace_api_base' => null,
                    'ai_workspace_agent_id' => null,
                    'ai_workspace_api_key' => null,
                ]);
        }
    }

    public function down(): void
    {
        // Retired ai.craveva.com integration intentionally not restored.
    }
};
