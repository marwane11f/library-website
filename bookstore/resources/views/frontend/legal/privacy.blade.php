@extends('frontend.layouts.app')

@section('title', 'Privacy Policy - BookStore')

@section('content')
<!-- Hero Section -->
<section class="relative overflow-hidden" style="background: linear-gradient(135deg, #0D1B2A 0%, #1B3A4B 50%, #0D1B2A 100%);">
    <div class="absolute inset-0">
        <div class="absolute top-0 left-1/4 w-96 h-96 bg-gold/10 rounded-full blur-3xl"></div>
        <div class="absolute bottom-0 right-1/4 w-96 h-96 bg-gold/5 rounded-full blur-3xl"></div>
    </div>
    
    <div class="relative max-w-7xl mx-auto px-6 py-32 text-center">
        <span class="subtitle mb-6 block">Legal</span>
        <h1 class="text-5xl md:text-7xl font-serif font-bold text-white mb-6">Privacy Policy</h1>
        <p class="text-xl text-gold">Last updated: {{ date('F j, Y') }}</p>
    </div>
</section>

<!-- Content -->
<section class="max-w-4xl mx-auto px-6 py-16">
    <div class="card rounded-3xl p-8 md:p-12">
        
        <div class="prose prose-lg max-w-none">
            
            <h2 class="section-title text-2xl mb-4 flex items-center gap-3">
                <i class="fas fa-shield-alt text-gold"></i>
                1. Introduction
            </h2>
            <p class="text-theme-secondary mb-8">
                At BookStore, we take your privacy seriously. This Privacy Policy explains how we collect, use, disclose, 
                and safeguard your information when you visit our website or make a purchase. Please read this privacy 
                policy carefully. By using our site, you consent to the practices described in this policy.
            </p>

            <h2 class="section-title text-2xl mb-4 flex items-center gap-3">
                <i class="fas fa-database text-gold"></i>
                2. Information We Collect
            </h2>
            <p class="text-theme-secondary mb-4">
                We collect information you provide directly to us, such as:
            </p>
            <ul class="text-theme-secondary mb-4 space-y-2 list-disc pl-6">
                <li><strong>Personal Information:</strong> Name, email address, phone number, shipping address, billing address</li>
                <li><strong>Payment Information:</strong> Credit card numbers and payment details (processed securely through payment providers)</li>
                <li><strong>Order Information:</strong> Books purchased, order history, preferences</li>
                <li><strong>Communication Data:</strong> Messages you send us through contact forms or email</li>
            </ul>
            <p class="text-theme-secondary mb-8">
                We also automatically collect certain information when you visit our site, including your IP address, 
                browser type, operating system, referring URLs, and pages viewed.
            </p>

            <h2 class="section-title text-2xl mb-4 flex items-center gap-3">
                <i class="fas fa-cogs text-gold"></i>
                3. How We Use Your Information
            </h2>
            <p class="text-theme-secondary mb-4">
                We use the information we collect to:
            </p>
            <ul class="text-theme-secondary mb-8 space-y-2 list-disc pl-6">
                <li>Process and fulfill your orders</li>
                <li>Send order confirmations and shipping updates</li>
                <li>Respond to your questions and provide customer support</li>
                <li>Send promotional communications (with your consent)</li>
                <li>Improve our website and services</li>
                <li>Detect and prevent fraud</li>
                <li>Comply with legal obligations</li>
            </ul>

            <h2 class="section-title text-2xl mb-4 flex items-center gap-3">
                <i class="fas fa-share-alt text-gold"></i>
                4. Information Sharing
            </h2>
            <p class="text-theme-secondary mb-4">
                We may share your information with:
            </p>
            <ul class="text-theme-secondary mb-8 space-y-2 list-disc pl-6">
                <li><strong>Service Providers:</strong> Companies that help us operate our business (payment processors, shipping carriers)</li>
                <li><strong>Legal Requirements:</strong> When required by law or to protect our rights</li>
                <li><strong>Business Transfers:</strong> In connection with a merger, acquisition, or sale of assets</li>
            </ul>
            <p class="text-theme-secondary mb-8">
                We do not sell your personal information to third parties.
            </p>

            <h2 class="section-title text-2xl mb-4 flex items-center gap-3">
                <i class="fas fa-cookie text-gold"></i>
                5. Cookies and Tracking
            </h2>
            <p class="text-theme-secondary mb-4">
                We use cookies and similar tracking technologies to:
            </p>
            <ul class="text-theme-secondary mb-8 space-y-2 list-disc pl-6">
                <li>Remember your preferences and cart items</li>
                <li>Understand how you use our website</li>
                <li>Deliver personalized content and advertisements</li>
            </ul>
            <p class="text-theme-secondary mb-4">
                You can control cookies through your browser settings. Disabling cookies may affect website functionality.
            </p>

            <h2 class="section-title text-2xl mb-4 flex items-center gap-3">
                <i class="fas fa-lock text-gold"></i>
                6. Data Security
            </h2>
            <p class="text-theme-secondary mb-8">
                We implement appropriate technical and organizational measures to protect your personal information, 
                including SSL encryption, secure servers, and regular security assessments. However, no method of 
                transmission over the Internet is 100% secure, and we cannot guarantee absolute security.
            </p>

            <h2 class="section-title text-2xl mb-4 flex items-center gap-3">
                <i class="fas fa-user-shield text-gold"></i>
                7. Your Rights
            </h2>
            <p class="text-theme-secondary mb-4">
                Depending on your location, you may have the right to:
            </p>
            <ul class="text-theme-secondary mb-8 space-y-2 list-disc pl-6">
                <li>Access your personal information</li>
                <li>Correct inaccurate information</li>
                <li>Delete your personal information</li>
                <li>Object to or restrict processing</li>
                <li>Data portability</li>
                <li>Withdraw consent</li>
            </ul>
            <p class="text-theme-secondary mb-8">
                To exercise these rights, please contact us at <a href="mailto:privacy@bookstore.com" class="text-gold hover:text-gold-dark">privacy@bookstore.com</a>.
            </p>

            <h2 class="section-title text-2xl mb-4 flex items-center gap-3">
                <i class="fas fa-child text-gold"></i>
                8. Children's Privacy
            </h2>
            <p class="text-theme-secondary mb-8">
                Our website is not intended for children under 13 years of age. We do not knowingly collect personal 
                information from children under 13. If you believe we have collected information from a child under 13, 
                please contact us immediately.
            </p>

            <h2 class="section-title text-2xl mb-4 flex items-center gap-3">
                <i class="fas fa-globe text-gold"></i>
                9. Third-Party Links
            </h2>
            <p class="text-theme-secondary mb-8">
                Our website may contain links to third-party websites. We are not responsible for the privacy practices 
                of these external sites. We encourage you to review their privacy policies before providing any personal information.
            </p>

            <h2 class="section-title text-2xl mb-4 flex items-center gap-3">
                <i class="fas fa-sync text-gold"></i>
                10. Changes to This Policy
            </h2>
            <p class="text-theme-secondary mb-8">
                We may update this Privacy Policy from time to time. We will notify you of any changes by posting the 
                new policy on this page and updating the "Last updated" date. Your continued use of our services after 
                any modifications indicates your acceptance of the updated policy.
            </p>

            <h2 class="section-title text-2xl mb-4 flex items-center gap-3">
                <i class="fas fa-envelope text-gold"></i>
                11. Contact Us
            </h2>
            <p class="text-theme-secondary mb-4">
                If you have any questions or concerns about this Privacy Policy, please contact us:
            </p>
            <div class="p-6 rounded-xl mb-8" style="background: linear-gradient(135deg, rgba(201, 162, 39, 0.1) 0%, rgba(201, 162, 39, 0.05) 100%); border: 1px solid rgba(201, 162, 39, 0.2);">
                <p class="text-theme mb-4">
                    <strong>BookStore</strong><br>
                    123 Book Street<br>
                    Literary District, NY 10001<br>
                    United States
                </p>
                <p class="text-theme-secondary">
                    Email: <a href="mailto:privacy@bookstore.com" class="text-gold hover:text-gold-dark">privacy@bookstore.com</a><br>
                    Phone: +1 (234) 567-890
                </p>
            </div>
        </div>
    </div>
</section>
@endsection
