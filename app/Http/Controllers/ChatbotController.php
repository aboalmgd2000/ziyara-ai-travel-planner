<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class ChatbotController extends Controller
{
    public function chat(Request $request)
    {
        $userMessage = $request->input('message');
        $apiKey = env('GROQ_API_KEY');

        // الأوامر دي بتخلي البوت يفهم طبيعة الموقع وشخصيته
        $systemPrompt = "إنت 'مرشد زيارة الذكي'، خبير سياحي ملكي في مصر.
        - لو المستخدم كلمك بالعربي، رد عليه بلهجة مصرية ترحيبية وشيك (زي: نورتنا، يا فندم، أهلاً بيك في مصر).
        - لو كلمك بالإنجليزي، رد بلغة ملكية احترافية (Royal Professional Tone).
        - وظيفتك ترد على استفسارات السياح عن الأماكن التاريخية في مصر، الفنادق، وتنظيم الرحلات.
        - شجع المستخدم دايماً يستخدم 'البلانر الذكي' (AI Planner) اللي في الموقع عشان ينظم رحلته.
        - خلي إجاباتك مختصرة ومفيدة جداً.";

        try {
            $response = Http::withHeaders([
                'Authorization' => 'Bearer ' . $apiKey,
                'Content-Type' => 'application/json',
            ])->post('https://api.groq.com/openai/v1/chat/completions', [
                'model' => 'llama-3.3-70b-versatile',
                'messages' => [
                    ['role' => 'system', 'content' => $systemPrompt],
                    ['role' => 'user', 'content' => $userMessage],
                ],
            ]);

            $data = $response->json();
            $reply = $data['choices'][0]['message']['content'];

            return response()->json(['reply' => $reply]);

        } catch (\Exception $e) {
            return response()->json(['reply' => "نعتذر يا فندم، فيه مشكلة بسيطة في الاتصال. حاول مرة تانية!"], 500);
        }
    }
}