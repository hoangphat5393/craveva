<?php

declare(strict_types=1);

use App\Ai\Agents\CravevaAdvisorAgent;
use Illuminate\Support\Facades\Session;

it('validates required chat message', function (): void {
    $response = $this->postJson(route('ai.chat'), []);

    $response->assertStatus(422)
        ->assertJson([
            'status' => 'error',
            'message' => 'Vui lòng nhập câu hỏi hoặc yêu cầu của bạn!',
        ]);
});

it('validates min length of chat message', function (): void {
    $response = $this->postJson(route('ai.chat'), [
        'message' => 'a',
    ]);

    $response->assertStatus(422)
        ->assertJson([
            'status' => 'error',
            'message' => 'Câu hỏi quá ngắn, vui lòng nhập ít nhất 2 ký tự.',
        ]);
});

it('resets ai chat history in session', function (): void {
    Session::put('ai_chat_history', [
        ['role' => 'user', 'content' => 'Xin chào'],
        ['role' => 'assistant', 'content' => 'Chào bạn!'],
    ]);

    $response = $this->postJson(route('ai.chat.reset'));

    $response->assertSuccessful()
        ->assertJson([
            'status' => 'success',
            'message' => 'Đã làm mới phiên trò chuyện thành công.',
        ]);

    expect(Session::has('ai_chat_history'))->toBeFalse();
});

it('formats craveva advisor agent instructions and context correctly', function (): void {
    $agent = new CravevaAdvisorAgent([], [
        'user_name' => 'Nguyễn Văn A',
        'company_name' => 'Craveva Logistics',
    ]);

    $instructions = (string) $agent->instructions();

    expect($instructions)->toContain('Craveva AI')
        ->and($instructions)->toContain('Nguyễn Văn A')
        ->and($instructions)->toContain('Craveva Logistics')
        ->and($instructions)->toContain('Nhân sự')
        ->and($instructions)->toContain('Bán hàng')
        ->and($instructions)->toContain('Mua hàng')
        ->and($instructions)->toContain('Kho vận');
});

it('converts chat history to conversational messages', function (): void {
    $agent = new CravevaAdvisorAgent([
        ['role' => 'user', 'content' => 'Tồn kho nguyên liệu thế nào?'],
        ['role' => 'assistant', 'content' => 'Hiện tại còn 50 tấn hạt nhựa.'],
    ]);

    $messages = iterator_to_array($agent->messages());

    expect($messages)->toHaveCount(2)
        ->and($messages[0]->content)->toBe('Tồn kho nguyên liệu thế nào?')
        ->and($messages[1]->content)->toBe('Hiện tại còn 50 tấn hạt nhựa.');
});

it('renders ai chat widget component with required triggers and storage keys', function (): void {
    $view = $this->blade('<x-ai-chat-widget />');

    $view->assertSee('id="ai-chat-launcher"', false)
        ->assertSee('id="ai-chat-window"', false)
        ->assertSee('craveva_ai_chat_messages', false)
        ->assertSee('js-ai-assistant-widget-toggle', false)
        ->assertSee('Craveva AI', false);
});

it('handles prompt and returns ai response successfully with faked agent', function (): void {
    CravevaAdvisorAgent::fake(['Xin chào, tôi là Craveva AI hỗ trợ quản trị ERP']);

    $response = $this->postJson(route('ai.chat'), [
        'message' => 'Hướng dẫn tạo báo giá cho khách hàng',
    ]);

    $response->assertSuccessful()
        ->assertJson([
            'status' => 'success',
            'reply' => 'Xin chào, tôi là Craveva AI hỗ trợ quản trị ERP',
            'history_count' => 2,
        ]);

    $history = Session::get('ai_chat_history');
    expect($history)->toHaveCount(2)
        ->and($history[0]['content'])->toBe('Hướng dẫn tạo báo giá cho khách hàng')
        ->and($history[1]['content'])->toBe('Xin chào, tôi là Craveva AI hỗ trợ quản trị ERP');
});

it('limits session history to recent messages', function (): void {
    CravevaAdvisorAgent::fake(['Phản hồi kiểm tra']);

    $existing = [];
    for ($i = 1; $i <= 8; $i++) {
        $existing[] = ['role' => 'user', 'content' => "Tin nhắn $i"];
    }
    Session::put('ai_chat_history', $existing);

    $response = $this->postJson(route('ai.chat'), [
        'message' => 'Tin nhắn mới nhất',
    ]);

    $response->assertSuccessful();

    $history = Session::get('ai_chat_history');
    expect(count($history))->toBeLessThanOrEqual(10);
});

it('runs live gemini api call if GEMINI_API_KEY is configured', function (): void {
    if (empty(config('ai.providers.gemini.key'))) {
        test()->markTestSkipped('GEMINI_API_KEY is not configured in .env');
    }

    $response = $this->postJson(route('ai.chat'), [
        'message' => 'Chào Craveva AI, phân hệ bán hàng CRM có những tính năng gì?',
    ]);

    $response->assertSuccessful()
        ->assertJsonStructure([
            'status',
            'reply',
            'history_count',
        ]);

    expect($response->json('status'))->toBe('success')
        ->and($response->json('reply'))->not->toBeEmpty();
});
