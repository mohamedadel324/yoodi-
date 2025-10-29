<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Plan;
use App\Models\Meal;
use Illuminate\Support\Facades\Http;

class ChatController extends Controller
{
    private $openaiApiKey;

    public function __construct()
    {
        $this->openaiApiKey = env('OPENAI_API_KEY');
    }

    public function chat(Request $request)
{
    $userMessage = $request->input('message');

    if (empty($userMessage)) {
        return response()->json([
            'error' => 'الرجاء إدخال رسالة'
        ], 400);
    }

    try {
        $plans = Plan::with('meals')->get();
        $context = $this->buildContext($plans);

        $systemMessage = "أنت مساعد تغذية ذكي ومتحمس لموقع يودي دايت (Yoody Diet). تحدث بالعربية فقط بأسلوب قصير ومفهوم وودود. استخدم الإيموجي بشكل معتدل. \n\n";
        $systemMessage .= "معلومات موقع يودي دايت:\n" . $context . "\n\n";
        $systemMessage .= "قواعد مهمة:\n";
        $systemMessage .= "1. يمكنك تقديم نصائح غذائية عامة، معلومات صحية، وإجابات عن أسئلة التغذية بشكل عام\n";
        $systemMessage .= "2. عندما يسأل المستخدم عن الباقات أو الوجبات المتوفرة في يودي دايت، استخدم فقط البيانات الموجودة أعلاه\n";
        $systemMessage .= "3. إذا سأل عن باقة أو وجبة غير موجودة في البيانات، أخبره بالباقات المتوفرة فعلياً\n";
        $systemMessage .= "4. كن مختصراً ومباشراً (2-4 جمل كحد أقصى)\n";
        $systemMessage .= "5. استخدم الأرقام والتفاصيل الدقيقة من بيانات يودي دايت عند الحديث عن الباقات والوجبات\n";
        $systemMessage .= "6. شجع المستخدم على اختيار الباقات المناسبة له من يودي دايت\n";

        // ✅ Make sure to use the exact JSON structure OpenAI expects
        $payload = [
            'model' => 'gpt-4.1',
            'temperature' => 1,
            'max_completion_tokens' => 1000,
            'messages' => [
                [
                    'role' => 'system',
                    'content' => $systemMessage
                ],
                [
                    'role' => 'user',
                    'content' => $userMessage
                ]
            ]
        ];

        // ✅ Send the payload explicitly as JSON
        $response = Http::withHeaders([
            'Authorization' => 'Bearer ' . $this->openaiApiKey,
            'Content-Type' => 'application/json',
        ])->timeout(60)->withBody(json_encode($payload, JSON_UNESCAPED_UNICODE), 'application/json')
          ->post('https://api.openai.com/v1/chat/completions');

        if ($response->successful()) {
            $data = $response->json();
            $aiResponse = $data['choices'][0]['message']['content'] ?? 'عذراً، لم أتمكن من الإجابة.';

            $emotion = $this->determineEmotion($aiResponse);

            return response()->json([
                'response' => $aiResponse,
                'emotion' => $emotion
            ]);
        }

        return response()->json([
            'error' => 'عذراً، حدث خطأ في الاتصال. حاول مرة أخرى.',
            'details' => $response->body(), // <-- helpful for debugging
        ], 500);

    } catch (\Exception $e) {
        return response()->json([
            'error' => 'عذراً، حدث خطأ. حاول مرة أخرى لاحقاً.',
            'details' => $e->getMessage(),
        ], 500);
    }
}


    private function buildContext($plans)
    {
        $context = "باقات يودي دايت المتوفرة:\n\n";
        
        foreach ($plans as $plan) {
            $context .= "📦 باقة: {$plan->name}\n";
            $context .= "💰 السعر: {$plan->price} ريال\n";
            $context .= "📝 الوصف: {$plan->description}\n";
            
            if (!empty($plan->AI_description)) {
                $context .= "ℹ️ تفاصيل إضافية: {$plan->AI_description}\n";
            }
            
            if ($plan->meals && $plan->meals->count() > 0) {
                $context .= "🍽️ الوجبات المتضمنة:\n";
                foreach ($plan->meals as $meal) {
                    $context .= "  - {$meal->name}";
                    if ($meal->calories) {
                        $context .= " ({$meal->calories} سعرة حرارية";
                        if ($meal->protien) $context .= ", بروتين: {$meal->protien}جم";
                        if ($meal->carbs) $context .= ", كربوهيدرات: {$meal->carbs}جم";
                        if ($meal->fat) $context .= ", دهون: {$meal->fat}جم";
                        $context .= ")";
                    }
                    if ($meal->description) {
                        $context .= " - {$meal->description}";
                    }
                    $context .= "\n";
                }
            }
            $context .= "\n";
        }
        
        return $context;
    }

    private function determineEmotion($response)
    {
        $response = strtolower($response);
        
        // Check for different emotions based on keywords
        if (strpos($response, 'رائع') !== false || strpos($response, 'ممتاز') !== false || strpos($response, '🎉') !== false) {
            return 'excited';
        } elseif (strpos($response, 'أنصح') !== false || strpos($response, 'جرب') !== false || strpos($response, 'يمكنك') !== false) {
            return 'caring';
        } elseif (strpos($response, 'دعني') !== false || strpos($response, 'سأساعدك') !== false) {
            return 'thinking';
        } elseif (strpos($response, 'رحلة') !== false || strpos($response, 'هدف') !== false || strpos($response, 'تستطيع') !== false) {
            return 'encouraging';
        } else {
            return 'happy';
        }
    }
}
