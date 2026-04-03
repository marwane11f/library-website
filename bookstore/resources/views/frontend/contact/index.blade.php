@extends('frontend.layouts.app')

@section('title', 'Contact Us - BookStore')

@section('content')
<!-- Hero Section -->
<section class="relative overflow-hidden" style="background: linear-gradient(135deg, #0D1B2A 0%, #1B3A4B 50%, #0D1B2A 100%);">
    <div class="absolute inset-0">
        <div class="absolute top-0 left-1/4 w-96 h-96 bg-gold/10 rounded-full blur-3xl"></div>
        <div class="absolute bottom-0 right-1/4 w-96 h-96 bg-gold/5 rounded-full blur-3xl"></div>
    </div>
    
    <div class="relative max-w-7xl mx-auto px-6 py-32 text-center">
        <span class="subtitle mb-6 block">Get In Touch</span>
        <h1 class="text-5xl md:text-7xl font-serif font-bold text-white mb-6">Contact Us</h1>
        <p class="text-xl text-gold max-w-2xl mx-auto">We'd love to hear from you. Send us a message!</p>
    </div>
</section>

<!-- Contact Section -->
<section class="max-w-7xl mx-auto px-6 py-24">
    <div class="grid lg:grid-cols-2 gap-16">
        <!-- Contact Form -->
        <div>
            <h2 class="section-title text-3xl mb-8">Send us a Message</h2>
            
            @if(session('success'))
                <div class="rounded-2xl p-5 mb-8 flex items-center gap-3" style="background: #dcfce7; border: 1px solid #86efac; color: #16a34a;">
                    <i class="fas fa-check-circle text-xl"></i>
                    {{ session('success') }}
                </div>
            @endif
            
            <form action="{{ route('contact.send') }}" method="POST" class="space-y-6">
                @csrf
                <div class="grid md:grid-cols-2 gap-6">
                    <div>
                        <label class="block text-sm font-semibold text-theme mb-2">Full Name *</label>
                        <input type="text" name="name" required 
                            class="w-full rounded-xl px-5 py-4 text-theme @error('name') border-red-500 @else border-gold/20 @enderror" 
                            style="border: 2px solid var(--border-color); background: var(--bg-secondary);"
                            placeholder="John Doe"
                            value="{{ old('name') }}">
                        @error('name')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                    
                    <div>
                        <label class="block text-sm font-semibold text-theme mb-2">Email Address *</label>
                        <input type="email" name="email" required 
                            class="w-full rounded-xl px-5 py-4 text-theme @error('email') border-red-500 @else border-gold/20 @enderror" 
                            style="border: 2px solid var(--border-color); background: var(--bg-secondary);"
                            placeholder="john@example.com"
                            value="{{ old('email') }}">
                        @error('email')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                </div>
                
                <div>
                    <label class="block text-sm font-semibold text-theme mb-2">Subject *</label>
                    <select name="subject" required 
                        class="w-full rounded-xl px-5 py-4 text-theme" 
                        style="border: 2px solid var(--border-color); background: var(--bg-secondary);">
                        <option value="">Select a subject</option>
                        <option value="order" {{ old('subject') == 'order' ? 'selected' : '' }}>Order Inquiry</option>
                        <option value="product" {{ old('subject') == 'product' ? 'selected' : '' }}>Product Question</option>
                        <option value="return" {{ old('subject') == 'return' ? 'selected' : '' }}>Returns & Refunds</option>
                        <option value="feedback" {{ old('subject') == 'feedback' ? 'selected' : '' }}>Feedback</option>
                        <option value="partnership" {{ old('subject') == 'partnership' ? 'selected' : '' }}>Partnership</option>
                        <option value="other" {{ old('subject') == 'other' ? 'selected' : '' }}>Other</option>
                    </select>
                    @error('subject')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>
                
                <div>
                    <label class="block text-sm font-semibold text-theme mb-2">Order Number (optional)</label>
                    <input type="text" name="order_number" 
                        class="w-full rounded-xl px-5 py-4 text-theme" 
                        style="border: 2px solid var(--border-color); background: var(--bg-secondary);"
                        placeholder="e.g., ORD-12345"
                        value="{{ old('order_number') }}">
                </div>
                
                <div>
                    <label class="block text-sm font-semibold text-theme mb-2">Message *</label>
                    <textarea name="message" rows="5" required 
                        class="w-full rounded-xl px-5 py-4 text-theme resize-none" 
                        style="border: 2px solid var(--border-color); background: var(--bg-secondary);"
                        placeholder="How can we help you?">{{ old('message') }}</textarea>
                    @error('message')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>
                
                <button type="submit" class="btn-primary w-full flex items-center justify-center gap-3 text-lg !py-4">
                    <i class="fas fa-paper-plane"></i>
                    Send Message
                </button>
            </form>
        </div>
        
        <!-- Contact Info -->
        <div>
            <h2 class="section-title text-3xl mb-8">Get in Touch</h2>
            
            <div class="space-y-8">
                <div class="card rounded-2xl p-8 flex items-start gap-6">
                    <div class="w-16 h-16 rounded-2xl bg-gradient-to-br from-gold/20 to-gold/10 flex items-center justify-center flex-shrink-0">
                        <i class="fas fa-envelope text-gold text-2xl"></i>
                    </div>
                    <div>
                        <h3 class="section-title text-xl mb-2">Email Us</h3>
                        <p class="text-theme-secondary mb-2">We'll respond within 24 hours</p>
                        <a href="mailto:support@bookstore.com" class="text-gold hover:text-gold-dark transition">support@bookstore.com</a>
                    </div>
                </div>
                
                <div class="card rounded-2xl p-8 flex items-start gap-6">
                    <div class="w-16 h-16 rounded-2xl bg-gradient-to-br from-gold/20 to-gold/10 flex items-center justify-center flex-shrink-0">
                        <i class="fas fa-phone text-gold text-2xl"></i>
                    </div>
                    <div>
                        <h3 class="section-title text-xl mb-2">Call Us</h3>
                        <p class="text-theme-secondary mb-2">Mon-Fri, 9am-6pm EST</p>
                        <a href="tel:+1234567890" class="text-gold hover:text-gold-dark transition">+1 (234) 567-890</a>
                    </div>
                </div>
                
                <div class="card rounded-2xl p-8 flex items-start gap-6">
                    <div class="w-16 h-16 rounded-2xl bg-gradient-to-br from-gold/20 to-gold/10 flex items-center justify-center flex-shrink-0">
                        <i class="fas fa-map-marker-alt text-gold text-2xl"></i>
                    </div>
                    <div>
                        <h3 class="section-title text-xl mb-2">Visit Us</h3>
                        <p class="text-theme-secondary">123 Book Street<br>Literary District, NY 10001<br>United States</p>
                    </div>
                </div>
            </div>
            
            <!-- Social Links -->
            <div class="mt-12">
                <h3 class="section-title text-xl mb-6">Follow Us</h3>
                <div class="flex gap-4">
                    <a href="#" class="w-12 h-12 rounded-xl bg-gradient-to-br from-gold/10 to-gold/5 flex items-center justify-center text-gold hover:from-gold hover:to-gold-dark hover:text-white transition-all">
                        <i class="fab fa-facebook-f text-xl"></i>
                    </a>
                    <a href="#" class="w-12 h-12 rounded-xl bg-gradient-to-br from-gold/10 to-gold/5 flex items-center justify-center text-gold hover:from-gold hover:to-gold-dark hover:text-white transition-all">
                        <i class="fab fa-twitter text-xl"></i>
                    </a>
                    <a href="#" class="w-12 h-12 rounded-xl bg-gradient-to-br from-gold/10 to-gold/5 flex items-center justify-center text-gold hover:from-gold hover:to-gold-dark hover:text-white transition-all">
                        <i class="fab fa-instagram text-xl"></i>
                    </a>
                    <a href="#" class="w-12 h-12 rounded-xl bg-gradient-to-br from-gold/10 to-gold/5 flex items-center justify-center text-gold hover:from-gold hover:to-gold-dark hover:text-white transition-all">
                        <i class="fab fa-linkedin-in text-xl"></i>
                    </a>
                </div>
            </div>
            
            <!-- FAQ Link -->
            <div class="mt-12 p-8 rounded-2xl" style="background: linear-gradient(135deg, rgba(201, 162, 39, 0.1) 0%, rgba(201, 162, 39, 0.05) 100%); border: 1px solid rgba(201, 162, 39, 0.2);">
                <h3 class="section-title text-xl mb-4 flex items-center gap-3">
                    <i class="fas fa-question-circle text-gold"></i>
                    Need Quick Help?
                </h3>
                <p class="text-theme-secondary mb-4">Check our frequently asked questions for instant answers to common questions.</p>
                <a href="#" class="btn-secondary inline-flex items-center gap-2">
                    <i class="fas fa-book"></i>
                    View FAQ
                </a>
            </div>
        </div>
    </div>
</section>

<!-- Map Section -->
<section class="py-16" style="background: var(--bg-cream);">
    <div class="max-w-7xl mx-auto px-6">
        <div class="rounded-3xl overflow-hidden shadow-elegant">
            <div class="aspect-video flex items-center justify-center" style="background: linear-gradient(135deg, #f5f5f5 0%, #e8e8e8 100%);">
                <div class="text-center">
                    <i class="fas fa-map-marked-alt text-6xl text-gold mb-4"></i>
                    <p class="text-theme-secondary">123 Book Street, Literary District</p>
                    <p class="text-theme-secondary">New York, NY 10001</p>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
