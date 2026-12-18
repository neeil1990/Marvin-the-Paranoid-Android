<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Throwable;

class ChatController extends Controller
{
    public function send(Request $request)
    {
        $data = $request->validate([
            'messages' => ['required', 'array', 'min:1', 'max:30'],
            'messages.*.role' => ['required', 'string', 'in:user,assistant'],
            'messages.*.content' => ['required', 'string', 'max:8000'],
        ]);

        try {
            $response = Http::withOptions(['stream' => true])
                ->timeout(300)
                ->post(rtrim(config('services.ollama.url'), '/').'/api/chat', [
                    'model' => config('services.ollama.model'),
                    'messages' => $data['messages'],
                    'stream' => true,
                    'think' => false,
                    'options' => ['num_ctx' => 2048, 'num_predict' => 512],
                ]);

            if ($response->failed()) {
                Log::warning('Ollama returned an error', ['status' => $response->status()]);
                return response()->json(['error' => 'Модель недоступна. Проверьте запуск Ollama и загрузку модели.'], 502);
            }
        } catch (Throwable $e) {
            Log::warning('Ollama connection failed', ['exception' => $e::class]);
            return response()->json(['error' => 'Не удалось подключиться к Ollama.'], 503);
        }

        return response()->stream(function () use ($response) {
            $body = $response->toPsrResponse()->getBody();
            try {
                while (! $body->eof() && ! connection_aborted()) {
                    echo $body->read(1024);
                    if (ob_get_level() > 0) {
                        ob_flush();
                    }
                    flush();
                }
            } catch (Throwable $e) {
                Log::warning('Ollama stream interrupted', ['exception' => $e::class]);
            } finally {
                $body->close();
            }
        }, 200, [
            'Content-Type' => 'application/x-ndjson',
            'Cache-Control' => 'no-cache',
            'X-Accel-Buffering' => 'no',
        ]);
    }
}
