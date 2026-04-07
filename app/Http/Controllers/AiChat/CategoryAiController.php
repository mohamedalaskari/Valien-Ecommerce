<?php

namespace App\Http\Controllers\AiChat;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Category;
use App\Models\Product;
use App\Models\AiQuery;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class CategoryAiController extends Controller
{
    public function showChat()
    {
        return view('user.Pages.AiChat.index');
    }

    public function handleChat(Request $request)
    {
        Log::info($request);
        $userText = $request->message;
        $apiKey = config('services.openrouter.key');

        // 1️⃣ Fetch categories and products
        $categories = Category::all(['id', 'name', 'slug']);
        $products = Product::where('status', 'active')->limit(50)
            ->get(['id', 'name', 'description', 'price']);

        $categoriesJson = json_encode($categories, JSON_UNESCAPED_UNICODE);
        $productsJson = json_encode($products->map(fn($p) => [
            'id' => $p->id,
            'name' => $p->name,
            'description' => $p->description
        ]), JSON_UNESCAPED_UNICODE);

        // 2️⃣ Detect user language
        $isArabic = preg_match('/\p{Arabic}/u', $userText);
        $languageInstruction = $isArabic
            ? "يجب عليك الرد باللغة العربية فقط. لا ترد بأي لغة أخرى."
            : "You must respond in English only.";

        // 3️⃣ Check if user is asking for products
        $isRequestingProducts = $this->isUserRequestingProducts($userText, $isArabic);

        // 4️⃣ Enhanced system prompt
        $systemPrompt = <<<PROMPT
        أنت مساعد ذكي لمتجر إلكتروني. دورك مساعدة العملاء في اختيار المنتجات المناسبة.

        $languageInstruction

        قواعد مهمة:
        - استخدم فقط المنتجات والفئات المتوفرة أدناه
        - لا تخترع منتجات غير موجودة
        - كن ودودًا ومحترفًا
        - لا تقترح منتجات إلا عند طلب العميل معرفة منتجاتنا
        - إذا كان السؤال خارج نطاق المنتجات، أجب بأدب

        الفئات المتاحة:
        $categoriesJson

        المنتجات المتاحة:
        $productsJson
        PROMPT;

        // 5️⃣ Prepare messages
        $messages = [
            ['role' => 'system', 'content' => $systemPrompt],
            ['role' => 'user', 'content' => $userText],
        ];

        // 6️⃣ Call OpenRouter API
        try {
            $response = Http::timeout(30)
                ->withHeaders([
                    'Authorization' => 'Bearer ' . $apiKey,
                    'HTTP-Referer' => config('app.url'),
                    'X-Title' => config('app.name'),
                ])
                ->post('https://openrouter.ai/api/v1/chat/completions', [
                    'model' => 'meta-llama/llama-3.3-70b-instruct',
                    'messages' => $messages,
                    'max_tokens' => 800,
                    'temperature' => 0.7,
                ]);

            // 7️⃣ Extract AI response
            $aiMessage = $response->json('choices.0.message.content', 'عذرًا، لم أتمكن من معالجة طلبك.');
            $aiMessage = trim($aiMessage);

            // 8️⃣ Save query
            AiQuery::create([
                'user_id' => $request->user()?->id,
                'query' => $userText,
                'response' => $aiMessage,
            ]);

            // 9️⃣ Filter products based on user request
            $suggestedProducts = $isRequestingProducts
                ? $this->filterRelevantProducts($userText, $products, $isArabic)
                : [];

            Log::info('Is Requesting Products: ' . ($isRequestingProducts ? 'Yes' : 'No'));
            Log::info('Suggested Products Count: ' . count($suggestedProducts));

            return response()->json([
                'userText' => $userText,
                'aiMessage' => $aiMessage,
                'categories' => $isRequestingProducts ? $categories : [],
                'products' => $suggestedProducts,
            ]);

        } catch (\Exception $e) {
            Log::error('AI Chat Error: ' . $e->getMessage());

            return response()->json([
                'success' => false,
                'aiMessage' => 'عذراً، حدث خطأ. حاول مرة أخرى.'
            ], 500);
        }
    }

    /**
     * Check if user is requesting to see products
     */
    private function isUserRequestingProducts(string $userText, bool $isArabic): bool
    {
        $lowerText = mb_strtolower($userText);

        // Arabic keywords
        $arabicKeywords = [
            'منتج', 'منتجات', 'سلع', 'عرض', 'اعرض', 'أعرض',
            'أريد', 'عايز', 'ابحث', 'أبحث', 'دور', 'ابي',
            'اشتري', 'أشتري', 'شراء', 'اقتراح', 'اقترح',
            'موجود', 'متوفر', 'عندكم', 'لديكم', 'عندك',
            'ايه المنتجات', 'شو المنتجات', 'وش المنتجات',
            'لابتوب', 'موبايل', 'جهاز', 'ساعة', 'سماعة'
        ];

        // English keywords
        $englishKeywords = [
            'product', 'products', 'item', 'items', 'show', 'display',
            'want', 'need', 'looking for', 'search', 'find',
            'buy', 'purchase', 'suggest', 'recommendation',
            'available', 'have', 'sell',
            'laptop', 'phone', 'watch', 'headphone'
        ];

        $keywords = $isArabic ? $arabicKeywords : $englishKeywords;

        foreach ($keywords as $keyword) {
            if (str_contains($lowerText, $keyword)) {
                return true;
            }
        }

        // Check for question marks + product-related words
        if (str_contains($lowerText, '?') &&
            (str_contains($lowerText, 'what') ||
             str_contains($lowerText, 'ايه') ||
             str_contains($lowerText, 'ماذا'))) {
            return true;
        }

        return false;
    }

    /**
     * Filter products based on user query
     */
    private function filterRelevantProducts(string $userText, $allProducts, bool $isArabic)
    {
        $lowerText = mb_strtolower($userText);

        // If user asks for general products, return random selection
        $generalKeywords = $isArabic
            ? ['منتجات', 'عرض المنتجات', 'ايه عندكم', 'وش عندكم']
            : ['products', 'show products', 'what do you have'];

        foreach ($generalKeywords as $keyword) {
            if (str_contains($lowerText, $keyword)) {
                return $allProducts->random(min(4, $allProducts->count()));
            }
        }

        // Try to find specific products by name/description
        $matchedProducts = $allProducts->filter(function($product) use ($lowerText) {
            $productName = mb_strtolower($product->name);
            $productDesc = mb_strtolower($product->description ?? '');

            return str_contains($productName, $lowerText) ||
                   str_contains($lowerText, $productName) ||
                   str_contains($productDesc, $lowerText);
        });

        // If found matches, return them (max 4)
        if ($matchedProducts->isNotEmpty()) {
            return $matchedProducts->take(4)->values();
        }

        // Otherwise return random products
        return $allProducts->random(min(4, $allProducts->count()));
    }
}
