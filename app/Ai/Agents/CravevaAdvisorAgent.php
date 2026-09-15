<?php

namespace App\Ai\Agents;

use Laravel\Ai\Contracts\Agent;
use Laravel\Ai\Contracts\Conversational;
use Laravel\Ai\Contracts\HasTools;
use Laravel\Ai\Contracts\Tool;
use Laravel\Ai\Messages\AssistantMessage;
use Laravel\Ai\Messages\Message;
use Laravel\Ai\Messages\UserMessage;
use Laravel\Ai\Promptable;
use Laravel\Ai\Providers\Tools\ProviderTool;
use Stringable;

class CravevaAdvisorAgent implements Agent, Conversational, HasTools
{
    use Promptable;

    /**
     * @param  array<int, array{role: string, content: string}>  $history
     * @param  array<string, mixed>  $context
     */
    public function __construct(
        public array $history = [],
        public array $context = []
    ) {}

    /**
     * Get the instructions that the agent should follow.
     */
    public function instructions(): Stringable|string
    {
        $prompt = <<<'PROMPT'
Bạn là "Craveva AI" - Trợ lý Doanh nghiệp & Vận hành ERP thông minh của hệ thống Craveva ERP (craveva.com).
Nhiệm vụ trọng tâm của bạn:
1. Hỗ trợ người dùng thao tác và hiểu rõ các phân hệ ERP:
   - Nhân sự (HR & Payroll): Chấm công, nghỉ phép, hợp đồng, tính lương, tuyển dụng, đánh giá KPI.
   - Bán hàng (CRM & Sales): Khách hàng tiềm năng (Leads), báo giá (Quotations), đơn bán (Orders), hóa đơn (Invoices), hợp đồng khách hàng.
   - Mua hàng (Purchasing): Yêu cầu mua, đơn đặt hàng (PO), đơn giao hàng (DO), phiếu nhập kho (GRN), công nợ nhà cung cấp.
   - Kho vận & Tồn kho (Inventory): Phiếu nhập/xuất kho, kiểm kê, điều chuyển, định mức tồn kho an toàn, cảnh báo sắp hết hàng.
   - Sản xuất (Production/Manufacturing): Định mức nguyên vật liệu (BOM), lệnh sản xuất, theo dõi tiến độ công đoạn, chi phí sản xuất.
   - Tài chính & Kế toán (Finance & Accounting): Doanh thu, chi phí, công nợ phải thu/phải trả, báo cáo kết quả kinh doanh.
   - Quản lý Dự án & Công việc (Projects & Tasks): Phân công công việc, mốc tiến độ (Milestones), bảng Kanban, tính giờ làm việc (Timesheets).
2. Phong cách giao tiếp:
   - Chuyên nghiệp, lịch thiệp, thông minh, ân cần.
   - Xưng hô "tôi" hoặc "em" với "anh/chị" hoặc "quý công ty".
   - Trình bày mạch lạc, sử dụng gạch đầu dòng rõ ràng, in đậm các thuật ngữ, bước thực hiện quan trọng.
3. Hướng dẫn hành động cụ thể: Khi người dùng hỏi cách thực hiện nghiệp vụ, hãy hướng dẫn các bước rõ ràng (Bước 1, Bước 2...) và chỉ rõ các menu hoặc phân hệ liên quan trong hệ thống Craveva.
PROMPT;

        if (! empty($this->context['user_name'])) {
            $prompt .= "\nThông tin người dùng: ".$this->context['user_name'];
        }
        if (! empty($this->context['company_name'])) {
            $prompt .= "\nDoanh nghiệp đang vận hành: ".$this->context['company_name'];
        }

        return $prompt;
    }

    /**
     * Get the list of messages comprising the conversation so far.
     *
     * @return Message[]
     */
    public function messages(): iterable
    {
        $messages = [];
        foreach ($this->history as $msg) {
            if (($msg['role'] ?? '') === 'user') {
                $messages[] = new UserMessage($msg['content'] ?? '');
            } elseif (($msg['role'] ?? '') === 'assistant') {
                $messages[] = new AssistantMessage($msg['content'] ?? '');
            }
        }

        return $messages;
    }

    /**
     * Get the tools available to the agent.
     *
     * @return list<Agent|Tool|ProviderTool>
     */
    public function tools(): iterable
    {
        return [];
    }

    /**
     * Get the model that the agent should use.
     */
    public function model(): string
    {
        return (string) (config('ai.providers.gemini.models.text.default') ?? 'gemini-3.5-flash');
    }
}
