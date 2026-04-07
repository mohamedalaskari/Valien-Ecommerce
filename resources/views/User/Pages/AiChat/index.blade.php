<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>تحديد الفئة واختيار المنتجات بالذكاء الاصطناعي</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.rtl.min.css" rel="stylesheet" />
</head>
<body class="bg-light">
<div class="container py-5">
    <h2 class="mb-4 text-center">مساعد اختيار الفئة والمنتجات بالذكاء الاصطناعي</h2>

    @if(session('error'))
        <div class="alert alert-danger">{{ session('error') }}</div>
    @endif

    <form method="POST" action="{{ route('category.ai.chat.handle') }}">
        @csrf
        <div class="mb-3">
            <label for="user_text" class="form-label">
                اكتب طلبك (مثلاً: أنا في كلية تجارة وأريد لاب مناسب)
            </label>
            <textarea id="user_text" name="user_text" class="form-control" rows="3" required>
{{ old('user_text', $userText ?? '') }}
            </textarea>
        </div>
        <button type="submit" class="btn btn-primary">إرسال</button>
    </form>

    @isset($categoryName)
        <hr />
        <h4>الفئة المختارة:</h4>
        <p class="fw-bold">{{ $categoryName }}</p>
    @endisset

    @isset($aiMessage)
        <hr />
        <h4>نص الرد من النظام:</h4>
        <p>{{ $aiMessage }}</p>
    @endisset

    @isset($recommendedProducts)
        <hr />
        <h4>المنتجات الموصى بها:</h4>
        <div class="row">
            @foreach ($recommendedProducts as $row)
                @php
                    $product = $row['product'];
                    $reason  = $row['reason'];
                @endphp
                <div class="col-md-4 mb-3">
                    <div class="card h-100">
                        @if($product->images)
                            @php
                                $images = json_decode($product->images);
                            @endphp
                            @if(!empty($images[0]))
                                <img src="{{ $images[0] }}" alt="{{ $product->name }}" class="card-img-top" />
                            @endif
                        @endif
                        <div class="card-body">
                            <h5 class="card-title">{{ $product->name }}</h5>
                            <p class="card-text">
                                {{ \Illuminate\Support\Str::limit($product->description, 100) }}
                            </p>
                            @if($reason)
                                <p class="card-text text-muted">
                                    سبب التوصية: {{ $reason }}
                                </p>
                            @endif
                            <p class="card-text">
                                <strong>السعر:</strong> {{ number_format($product->price, 2) }} جنيه
                            </p>
                            <a href="#" class="btn btn-outline-primary btn-sm disabled">تفاصيل المنتج</a>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    @endisset
</div>
</body>
</html>
