@extends('frontend.layouts.app')

@section('title', 'من نحن - مكتبة')

@section('content')
<!-- Hero Section -->
<section class="relative overflow-hidden" style="background: linear-gradient(135deg, #0D1B2A 0%, #1B3A4B 50%, #0D1B2A 100%);">
    <div class="absolute inset-0">
        <div class="absolute top-0 left-1/4 w-96 h-96 bg-gold/10 rounded-full blur-3xl"></div>
        <div class="absolute bottom-0 right-1/4 w-96 h-96 bg-gold/5 rounded-full blur-3xl"></div>
    </div>
    
    <div class="relative max-w-7xl mx-auto px-6 py-32 text-center" dir="rtl">
        <span class="subtitle mb-6 block">قصتنا</span>
        <h1 class="text-5xl md:text-7xl font-serif font-bold text-white mb-6">من نحن</h1>
        <p class="text-xl text-gold max-w-2xl mx-auto">نقدم لكم أفضل الكتب منذ عام ٢٠٢٠</p>
    </div>
</section>

<!-- Mission Section -->
<section class="max-w-7xl mx-auto px-6 py-24" dir="rtl">
    <div class="grid lg:grid-cols-2 gap-16 items-center">
        <div>
            <span class="subtitle mb-4 block">رسالتنا</span>
            <h2 class="section-title text-4xl mb-8">ما نقوم به</h2>
            <p class="text-theme-secondary text-lg leading-relaxed mb-6">
                نؤمن بأن كل كتاب هو بوابة إلى عالم جديد. مهمتنا هي ربط القراء بالقصص التي تلهمهم وتثقفهم وتحوّلهم. نختار بعناية قائمتنا لنقدم لكم أفضل مجموعة من الأدب الكلاسيكي والأدب المعاصر والكتب النادرة.
            </p>
            <p class="text-theme-secondary text-lg leading-relaxed mb-8">
                من الكلاسيكيات الخالدة إلى روائع العصر الحديث، نضمن أن كل كتاب في مجموعتنا يلبي معاييرنا العالية من الجودة والسرد الأدبي. انضموا إلينا في رحلة عبر صفحات أعظم الأعمال الأدبية في التاريخ.
            </p>
            <div class="flex flex-wrap gap-8">
                <div class="text-center">
                    <div class="text-4xl font-bold gold-text mb-2">١٠٠٠٠+</div>
                    <div class="text-theme-secondary">قارئ سعيد</div>
                </div>
                <div class="text-center">
                    <div class="text-4xl font-bold gold-text mb-2">٥٠٠+</div>
                    <div class="text-theme-secondary">عنوان كتاب</div>
                </div>
                <div class="text-center">
                    <div class="text-4xl font-bold gold-text mb-2">٥٠+</div>
                    <div class="text-theme-secondary">مؤلف</div>
                </div>
            </div>
        </div>
        <div class="relative">
            <div class="aspect-square rounded-3xl overflow-hidden" style="background: linear-gradient(145deg, rgba(201, 162, 39, 0.1) 0%, rgba(201, 162, 39, 0.05) 100%);">
                <div class="absolute inset-0 flex items-center justify-center">
                    <div class="text-center">
                        <i class="fas fa-book-open text-8xl text-gold mb-6"></i>
                        <p class="text-gold text-xl font-serif italic">"الكتاب مثل الصديق، قلما تجده"</p>
                        <p class="text-theme-secondary mt-2">- أمثال عربية</p>
                    </div>
                </div>
            </div>
            <div class="absolute -bottom-6 -right-6 w-32 h-32 bg-gradient-to-br from-gold to-gold-dark rounded-2xl -z-10"></div>
        </div>
    </div>
</section>

<!-- Values Section -->
<section class="py-24" style="background: linear-gradient(180deg, var(--bg-primary) 0%, var(--bg-cream) 100%);">
    <div class="max-w-7xl mx-auto px-6" dir="rtl">
        <div class="text-center mb-16">
            <span class="subtitle mb-4 block">لماذا تختارنا</span>
            <h2 class="section-title text-4xl">قيمنا</h2>
        </div>
        
        <div class="grid md:grid-cols-2 lg:grid-cols-4 gap-8">
            <div class="feature-card text-center">
                <div class="feature-icon mx-auto">
                    <i class="fas fa-gem text-gold text-2xl"></i>
                </div>
                <h3 class="section-title text-xl mb-4">جودة عالية</h3>
                <p class="text-theme-secondary">كل كتاب يتم اختياره بعناية وضمان أصالته. لا للكتب المقلدة، لا للمساومات.</p>
            </div>
            
            <div class="feature-card text-center">
                <div class="feature-icon mx-auto">
                    <i class="fas fa-shipping-fast text-gold text-2xl"></i>
                </div>
                <h3 class="section-title text-xl mb-4">توصيل سريع</h3>
                <p class="text-theme-secondary">شحن سريع وموثوق. توصيل مجاني للطلبات فوق ٥٠ دولار.</p>
            </div>
            
            <div class="feature-card text-center">
                <div class="feature-icon mx-auto">
                    <i class="fas fa-headset text-gold text-2xl"></i>
                </div>
                <h3 class="section-title text-xl mb-4">دعم على مدار الساعة</h3>
                <p class="text-theme-secondary">فريقنا المتفان هنا دائماً لمساعدتك في إيجاد قراءتك المفضلة التالية.</p>
            </div>
            
            <div class="feature-card text-center">
                <div class="feature-icon mx-auto">
                    <i class="fas fa-shield-alt text-gold text-2xl"></i>
                </div>
                <h3 class="section-title text-xl mb-4">دفع آمن</h3>
                <p class="text-theme-secondary">معلومات الدفع الخاصة بك محمية دائماً بأعلى معايير الأمان.</p>
            </div>
        </div>
    </div>
</section>

<!-- Team Section -->
<section class="max-w-7xl mx-auto px-6 py-24" dir="rtl">
    <div class="text-center mb-16">
        <span class="subtitle mb-4 block">الأشخاص</span>
        <h2 class="section-title text-4xl">تعرف على فريقنا</h2>
        <div class="divider mx-auto mt-6"></div>
    </div>
    
    <div class="grid md:grid-cols-3 gap-12 max-w-4xl mx-auto">
        <div class="text-center">
            <div class="w-40 h-40 mx-auto rounded-full mb-6 flex items-center justify-center" style="background: linear-gradient(145deg, rgba(201, 162, 39, 0.2) 0%, rgba(201, 162, 39, 0.1) 100%);">
                <i class="fas fa-user text-6xl text-gold"></i>
            </div>
            <h3 class="section-title text-xl mb-2">سارة محمد</h3>
            <p class="text-gold mb-3">المؤسسة والمديرة التنفيذي</p>
            <p class="text-theme-secondary text-sm">عاشقة الكتب بشغف لربط القراء بقصص استثنائية.</p>
        </div>
        
        <div class="text-center">
            <div class="w-40 h-40 mx-auto rounded-full mb-6 flex items-center justify-center" style="background: linear-gradient(145deg, rgba(201, 162, 39, 0.2) 0%, rgba(201, 162, 39, 0.1) 100%);">
                <i class="fas fa-user text-6xl text-gold"></i>
            </div>
            <h3 class="section-title text-xl mb-2">أحمد علي</h3>
            <p class="text-gold mb-3">رئيس قسم التنقيب</p>
            <p class="text-theme-secondary text-sm">مكتبي سابق مكرس لإيجاد الكتاب المثالي لكل قارئ.</p>
        </div>
        
        <div class="text-center">
            <div class="w-40 h-40 mx-auto rounded-full mb-6 flex items-center justify-center" style="background: linear-gradient(145deg, rgba(201, 162, 39, 0.2) 0%, rgba(201, 162, 39, 0.1) 100%);">
                <i class="fas fa-user text-6xl text-gold"></i>
            </div>
            <h3 class="section-title text-xl mb-2">فاطمة حسن</h3>
            <p class="text-gold mb-3">مديرة رعاية العملاء</p>
            <p class="text-theme-secondary text-sm">ضمان تجربة استثنائية لكل عميل معنا.</p>
        </div>
    </div>
</section>

<!-- CTA Section -->
<section class="py-24" style="background: linear-gradient(135deg, #0D1B2A 0%, #1B3A4B 100%);">
    <div class="max-w-4xl mx-auto px-6 text-center" dir="rtl">
        <h2 class="text-4xl md:text-5xl font-serif font-bold text-white mb-6">ابدأ رحلتك الأدبية</h2>
        <p class="text-xl text-gray-300 mb-10">استكشف مجموعتنا من الكلاسيكيات الخالدة واكتشف كتابك المفضل التالي.</p>
        <a href="{{ route('books.index') }}" class="btn-primary inline-flex items-center gap-3">
            <i class="fas fa-book"></i>
            تصفح المجموعة
        </a>
    </div>
</section>
@endsection
