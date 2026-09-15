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
