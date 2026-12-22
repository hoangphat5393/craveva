<?php

use App\Models\GlobalSetting;

it('returns null for invalid optional AI encrypted settings', function () {
    $setting = new GlobalSetting;
    $setting->setRawAttributes([
        'ai_workspace_api_key' => 'invalid-encrypted-value',
        'ai_assistant_widget_api_key' => 'invalid-encrypted-value',
    ]);

    expect($setting->aiWorkspaceApiKey())->toBeNull()
        ->and($setting->aiAssistantWidgetApiKey())->toBeNull();
});

it('returns decryptable optional AI settings', function () {
    $setting = new GlobalSetting;
    $setting->ai_workspace_api_key = 'workspace-secret';
    $setting->ai_assistant_widget_api_key = 'assistant-secret';

    expect($setting->aiWorkspaceApiKey())->toBe('workspace-secret')
        ->and($setting->aiAssistantWidgetApiKey())->toBe('assistant-secret');
});

it('ignores retired ai.craveva.com widget embed code and api base urls', function () {
    $setting = new GlobalSetting;
    $setting->setRawAttributes([
        'ai_assistant_widget_embed_code' => '<script src="https://ai.craveva.com/api/v1/agents/123/widget.js"></script>',
        'ai_assistant_widget_agent_id' => '123',
        'ai_assistant_widget_api_base' => 'https://ai.craveva.com',
        'ai_workspace_embed_code' => '<script src="https://ai.craveva.com/api/v1/agents/456/widget.js"></script>',
        'ai_workspace_agent_id' => '456',
        'ai_workspace_api_base' => 'https://ai.craveva.com',
    ]);

    expect($setting->hasAiAssistantWidgetEmbedCode())->toBeFalse()
        ->and($setting->aiAssistantWidgetScriptUrl())->toBeNull()
        ->and($setting->hasAiAssistantWidgetIntegration())->toBeFalse()
        ->and($setting->hasAiWorkspaceEmbedCode())->toBeFalse()
        ->and($setting->aiWorkspaceWidgetScriptUrl())->toBeNull()
        ->and($setting->hasAiWorkspaceIntegration())->toBeFalse();
});
