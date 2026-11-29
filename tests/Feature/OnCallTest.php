<?php

use App\Models\KnowledgeBase;
use Illuminate\Support\Facades\Queue;
use OpenAI\Laravel\Facades\OpenAI;
use OpenAI\Responses\Chat\CreateResponse;

beforeEach(function () {
    Queue::fake();
    config(['openai.api_key' => 'test-key']);

    KnowledgeBase::create([
        'source_type' => 'bio',
        'title' => 'Who',
        'content' => 'Meysam builds products.',
        'is_active' => true,
        'display_order' => 1,
    ]);
});

function reply(string $content, ?array $tool = null): CreateResponse
{
    $message = ['role' => 'assistant', 'content' => $content];

    if ($tool) {
        $message['tool_calls'] = [[
            'id' => 'call_1',
            'type' => 'function',
            'function' => ['name' => $tool[0], 'arguments' => json_encode($tool[1])],
        ]];
    }

    return CreateResponse::fake([
        'choices' => [['index' => 0, 'message' => $message, 'finish_reason' => 'stop', 'logprobs' => null]],
    ]);
}

it('answers a question', function () {
    OpenAI::fake([reply('He builds products end to end.')]);

    $this->postJson('/oncall', ['message' => 'Who is he?'])
        ->assertOk()
        ->assertJson(['reply' => 'He builds products end to end.', 'action' => null]);
});

it('can scroll the page to a section', function () {
    OpenAI::fake([reply('Here is how he works.', ['focus_section', ['section' => 'how']])]);

    $this->postJson('/oncall', ['message' => 'How does he work?'])
        ->assertOk()
        ->assertJsonPath('action', ['type' => 'focus', 'section' => 'how']);
});

it('strips formatting the console cannot show', function () {
    OpenAI::fake([reply("He has built:\n1. **Eshterakyar**: his own product.\n2. **Giyahban**: a plant care app.")]);

    $this->postJson('/oncall', ['message' => 'What has he built?'])
        ->assertOk()
        ->assertJsonPath('reply', 'He has built: Eshterakyar: his own product. Giyahban: a plant care app.');
});

it('says it is offline without an api key', function () {
    config(['openai.api_key' => null]);

    $response = $this->postJson('/oncall', ['message' => 'hello'])->assertOk();

    expect($response->json('reply'))->toContain('offline');
});

it('needs a message', function () {
    $this->postJson('/oncall', ['message' => ''])->assertUnprocessable();
});
