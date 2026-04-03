@extends('frontend.layouts.app')

@section('title', 'Terms of Service - BookStore')

@section('content')
<!-- Hero Section -->
<section class="relative overflow-hidden" style="background: linear-gradient(135deg, #0D1B2A 0%, #1B3A4B 50%, #0D1B2A 100%);">
    <div class="absolute inset-0">
        <div class="absolute top-0 left-1/4 w-96 h-96 bg-gold/10 rounded-full blur-3xl"></div>
        <div class="absolute bottom-0 right-1/4 w-96 h-96 bg-gold/5 rounded-full blur-3xl"></div>
    </div>
    
    <div class="relative max-w-7xl mx-auto px-6 py-32 text-center">
        <span class="subtitle mb-6 block">Legal</span>
        <h1 class="text-5xl md:text-7xl font-serif font-bold text-white mb-6">Terms of Service</h1>
        <p class="text-xl text-gold">Last updated: {{ date('F j, Y') }}</p>
    </div>
</section>

<!-- Content -->
<section class="max-w-4xl mx-auto px-6 py-16">
    <div class="card rounded-3xl p-8 md:p-12">
        
        <div class="prose prose-lg max-w-none">
            
            <h2 class="section-title text-2xl mb-4 flex items-center gap-3">
                <i class="fas fa-book text-gold"></i>
                1. Agreement to Terms
            </h2>
            <p class="text-theme-secondary mb-8">
                By accessing or using the BookStore website and services, you agree to be bound by these Terms of Service 
                and all applicable laws and regulations. If you do not agree with any of these terms, you are prohibited 
                from using or accessing this site.
            </p>

            <h2 class="section-title text-2xl mb-4 flex items-center gap-3">
                <i class="fas fa-shopping-cart text-gold"></i>
                2. Orders and Payment
            </h2>
            <p class="text-theme-secondary mb-4">
                By placing an order through our website, you agree to:
            </p>
            <ul class="text-theme-secondary mb-8 space-y-2 list-disc pl-6">
                <li>Provide accurate, current, and complete information about yourself</li>
                <li>Pay all charges incurred by you or anyone using your account</li>
                <li>Be responsible for maintaining the confidentiality of your account</li>
                <li>Notify us immediately of any unauthorized use of your account</li>
            </ul>

            <h2 class="section-title text-2xl mb-4 flex items-center gap-3">
                <i class="fas fa-tags text-gold"></i>
                3. Pricing and Availability
            </h2>
            <p class="text-theme-secondary mb-8">
                All prices are listed in US Dollars and are subject to change without notice. We reserve the right to 
                refuse or cancel any orders placed for products listed at an incorrect price. We make every effort to 
                display accurate pricing and product availability, but cannot guarantee 100% accuracy.
            </p>

            <h2 class="section-title text-2xl mb-4 flex items-center gap-3">
                <i class="fas fa-truck text-gold"></i>
                4. Shipping and Delivery
            </h2>
            <p class="text-theme-secondary mb-8">
                Shipping times vary based on the shipping method selected and destination. Free shipping is available 
                for orders over $50. We are not responsible for delays caused by customs, weather, or other circumstances 
                beyond our control.
            </p>

            <h2 class="section-title text-2xl mb-4 flex items-center gap-3">
                <i class="fas fa-undo text-gold"></i>
                5. Returns and Refunds
            </h2>
            <p class="text-theme-secondary mb-4">
                We accept returns within 30 days of delivery for most items in their original condition. 
                Refunds will be processed within 5-7 business days after receiving the returned item.
            </p>
            <p class="text-theme-secondary mb-8">
                The following items cannot be returned:
            </p>
            <ul class="text-theme-secondary mb-8 space-y-2 list-disc pl-6">
                <li>Digital products (e-books, downloadable content)</li>
                <li>Items marked as "Final Sale" or "Non-returnable"</li>
                <li>Books with visible damage, marks, or missing dust jackets</li>
            </ul>

            <h2 class="section-title text-2xl mb-4 flex items-center gap-3">
                <i class="fas fa-shield-alt text-gold"></i>
                6. Intellectual Property
            </h2>
            <p class="text-theme-secondary mb-8">
                All content on this website, including text, graphics, logos, images, and software, is the property of 
                BookStore or its content suppliers and is protected by copyright laws. You may not reproduce, distribute, 
                or create derivative works without our express written permission.
            </p>

            <h2 class="section-title text-2xl mb-4 flex items-center gap-3">
                <i class="fas fa-gavel text-gold"></i>
                7. Limitation of Liability
            </h2>
            <p class="text-theme-secondary mb-8">
                BookStore shall not be liable for any indirect, incidental, special, consequential, or punitive damages 
                resulting from your use or inability to use the service. Our total liability shall not exceed the amount 
                paid by you for the specific product or service giving rise to the claim.
            </p>

            <h2 class="section-title text-2xl mb-4 flex items-center gap-3">
                <i class="fas fa-user-lock text-gold"></i>
                8. Account Responsibilities
            </h2>
            <p class="text-theme-secondary mb-8">
                You are responsible for maintaining the confidentiality of your account credentials and for all activities 
                that occur under your account. You agree to notify us immediately of any unauthorized access or use of 
                your account.
            </p>

            <h2 class="section-title text-2xl mb-4 flex items-center gap-3">
                <i class="fas fa-pen-fancy text-gold"></i>
                9. Changes to Terms
            </h2>
            <p class="text-theme-secondary mb-8">
                We reserve the right to modify these terms at any time. Changes will be effective immediately upon 
                posting to the website. Your continued use of the site constitutes acceptance of the modified terms.
            </p>

            <h2 class="section-title text-2xl mb-4 flex items-center gap-3">
                <i class="fas fa-balance-scale text-gold"></i>
                10. Governing Law
            </h2>
            <p class="text-theme-secondary mb-8">
                These Terms shall be governed by and construed in accordance with the laws of the State of New York, 
                without regard to its conflict of law provisions. Any disputes shall be resolved in the courts of 
                New York.
            </p>

            <h2 class="section-title text-2xl mb-4 flex items-center gap-3">
                <i class="fas fa-envelope text-gold"></i>
                11. Contact Information
            </h2>
            <p class="text-theme-secondary mb-4">
                If you have any questions about these Terms of Service, please contact us:
            </p>
            <div class="p-6 rounded-xl mb-8" style="background: linear-gradient(135deg, rgba(201, 162, 39, 0.1) 0%, rgba(201, 162, 39, 0.05) 100%); border: 1px solid rgba(201, 162, 39, 0.2);">
                <p class="text-theme mb-4">
                    <strong>BookStore</strong><br>
                    123 Book Street<br>
                    Literary District, NY 10001<br>
                    United States
                </p>
                <p class="text-theme-secondary">
                    Email: <a href="mailto:legal@bookstore.com" class="text-gold hover:text-gold-dark">legal@bookstore.com</a><br>
                    Phone: +1 (234) 567-890
                </p>
            </div>
        </div>
    </div>
</section>
@endsection
