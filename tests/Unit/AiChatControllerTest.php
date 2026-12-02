<?php

namespace Tests\Unit;

use App\Http\Controllers\AiChatController;
use PHPUnit\Framework\TestCase;

class AiChatControllerTest extends TestCase
{
    public function test_openai_compatible_message_content_is_extracted(): void
    {
        $controller = new class extends AiChatController
        {
            public function extractForTest(mixed $body): ?string
            {
                return $this->extractReplyText($body);
            }
        };

        $this->assertSame(
            'A generated answer',
            $controller->extractForTest([
                'choices' => [
                    ['message' => ['content' => 'A generated answer']],
                ],
            ])
        );
    }
}
