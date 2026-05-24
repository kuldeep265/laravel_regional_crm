<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" dir="{{ config('languages.supported.'.app()->getLocale().'.direction', 'ltr') }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ config('app.name', 'Regional CRM') }} - {{ __('app.landing.hero_badge') }}</title>
    
    <!-- Preconnect and Google Fonts supporting all 10 Indian scripts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700;800&family=Inter:wght@300;400;500;600;700&family=Noto+Sans+Devanagari:wght@400;500;600;700&family=Noto+Sans+Tamil:wght@400;500;600;700&family=Noto+Sans+Telugu:wght@400;500;600;700&family=Noto+Sans+Bengali:wght@400;500;600;700&family=Noto+Sans+Gujarati:wght@400;500;600;700&family=Noto+Sans+Kannada:wght@400;500;600;700&family=Noto+Sans+Malayalam:wght@400;500;600;700&family=Noto+Sans+Gurmukhi:wght@400;500;600;700&display=swap" rel="stylesheet">
    
    <!-- Tailwind CSS and FontAwesome -->
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['Outfit', 'Inter', 'Noto Sans Devanagari', 'Noto Sans Tamil', 'Noto Sans Telugu', 'Noto Sans Bengali', 'sans-serif'],
                    }
                }
            }
        }
    </script>
    
    <style>
        body {
            font-family: 'Outfit', 'Inter', 'Noto Sans Devanagari', 'Noto Sans Tamil', 'Noto Sans Telugu', 'Noto Sans Bengali', sans-serif;
            scroll-behavior: smooth;
        }
        .gradient-bg {
            background: linear-gradient(135deg, #f5f7ff 0%, #ffffff 50%, #f9f6ff 100%);
        }
        .glow-effect {
            box-shadow: 0 0 40px rgba(99, 102, 241, 0.08);
        }
        .avatar-pop:hover {
            transform: scale(1.15) rotate(4deg);
            z-index: 10;
        }
        .language-badge {
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        }
        .language-badge:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(99, 102, 241, 0.15);
        }
        .animated-grid {
            background-size: 20px 20px;
            background-image: linear-gradient(to right, rgba(99, 102, 241, 0.03) 1px, transparent 1px),
                              linear-gradient(to bottom, rgba(99, 102, 241, 0.03) 1px, transparent 1px);
        }
        /* Custom styles for Zoho-inspired overlapping characters */
        .hero-title {
            line-height: 1.15;
            letter-spacing: -0.02em;
        }
    </style>
</head>
<body class="gradient-bg text-gray-800 antialiased overflow-x-hidden min-h-screen flex flex-col">

    <!-- Glowing Background blobs -->
    <div class="absolute top-0 left-1/4 w-[500px] h-[500px] bg-indigo-200/20 rounded-full blur-3xl pointer-events-none -z-10"></div>
    <div class="absolute top-1/3 right-1/4 w-[600px] h-[600px] bg-purple-200/20 rounded-full blur-3xl pointer-events-none -z-10"></div>

    <!-- Header Navbar -->
    <header class="w-full py-4 px-6 sm:px-12 bg-white/70 backdrop-blur-md border-b border-gray-100/50 sticky top-0 z-50">
        <div class="max-w-7xl mx-auto flex items-center justify-between">
            <!-- Logo Section -->
            <a href="{{ route('landing') }}" class="flex items-center gap-3 group">
                <div class="w-10 h-10 bg-indigo-600 rounded-xl flex items-center justify-center shadow-md shadow-indigo-600/20 group-hover:scale-105 transition-transform duration-300">
                    <i class="fas fa-handshake text-white text-lg"></i>
                </div>
                <div>
                    <span class="font-extrabold text-xl tracking-tight text-gray-900">{{ config('app.name', 'Regional CRM') }}</span>
                    <span class="block text-[10px] uppercase font-bold text-indigo-600 tracking-wider -mt-1">Multilingual Sales Tool</span>
                </div>
            </a>

            <!-- Navigation Links -->
            <nav class="hidden md:flex items-center gap-8 text-sm font-semibold text-gray-600">
                <a href="#features" class="hover:text-indigo-600 transition-colors">Features</a>
                <a href="#preview" class="hover:text-indigo-600 transition-colors">Interactive Demo</a>
                <a href="#languages" class="hover:text-indigo-600 transition-colors">Supported Languages</a>
            </nav>

            <!-- Actions Section -->
            <div class="flex items-center gap-4">
                <!-- Dropdown Language Selector -->
                <div class="relative">
                    <button onclick="document.getElementById('navLangMenu').classList.toggle('hidden')" class="flex items-center gap-2 text-sm text-gray-600 hover:text-indigo-600 px-3 py-2 rounded-xl bg-white border border-gray-200 shadow-sm transition">
                        <span>{{ config('languages.supported.'.app()->getLocale().'.flag','🌐') }}</span>
                        <span class="hidden sm:inline font-semibold">{{ config('languages.supported.'.app()->getLocale().'.native','English') }}</span>
                        <i class="fas fa-chevron-down text-[10px] text-gray-400"></i>
                    </button>
                    <div id="navLangMenu" class="hidden absolute right-0 mt-2 w-56 bg-white rounded-2xl shadow-xl border border-gray-100 py-2 z-50 transition max-h-[300px] overflow-y-auto">
                        @foreach(config('languages.supported') as $code => $lang)
                        <a href="{{ route('lang.switch', $code) }}" class="flex items-center gap-3 px-4 py-2.5 text-sm text-gray-700 hover:bg-indigo-50 hover:text-indigo-600 transition {{ app()->getLocale() === $code ? 'bg-indigo-50 text-indigo-600 font-semibold' : '' }}">
                            <span class="text-base">{{ $lang['flag'] }}</span>
                            <span class="flex-1">{{ $lang['native'] }} ({{ $lang['name'] }})</span>
                            @if(app()->getLocale() === $code)<i class="fas fa-check text-xs text-indigo-600"></i>@endif
                        </a>
                        @endforeach
                    </div>
                </div>

                <!-- Sign In Button -->
                <a href="{{ route('login') }}" class="text-sm font-bold text-gray-700 hover:text-indigo-600 transition-colors px-3 py-2">
                    {{ __('app.auth.login') }}
                </a>
            </div>
        </div>
    </header>

    <!-- Main Content -->
    <main class="flex-1 max-w-7xl mx-auto w-full px-6 sm:px-12 py-10 md:py-20 animated-grid">
        
        <!-- Hero Section -->
        <section class="grid grid-cols-1 lg:grid-cols-12 gap-12 lg:gap-16 items-center">
            
            <!-- Left Column: Marketing Message -->
            <div class="lg:col-span-7 space-y-8">
                <!-- Multilingual Badge -->
                <div class="inline-flex items-center gap-2 px-4 py-1.5 rounded-full bg-indigo-50 border border-indigo-100 shadow-sm">
                    <span class="flex h-2 w-2 relative">
                        <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-indigo-400 opacity-75"></span>
                        <span class="relative inline-flex rounded-full h-2 w-2 bg-indigo-600"></span>
                    </span>
                    <span class="text-xs font-bold text-indigo-800 tracking-wide uppercase">{{ __('app.landing.hero_badge') }}</span>
                </div>

                <!-- Hero Title with Overlapping Avatars (Zoho Inspired) -->
                <h1 class="hero-title text-4xl sm:text-5xl lg:text-6xl font-black text-gray-900 tracking-tight">
                    {{ __('app.landing.hero_title_1') }}
                    <br>
                    <!-- "CUSTOMER" Word with styled avatar inline -->
                    <span class="relative inline-flex items-center text-indigo-600">
                        {{ __('app.landing.hero_title_highlight_1') }}
                        <!-- Circle Avatar 1 -->
                        <span class="inline-block relative w-12 h-12 sm:w-16 sm:h-16 mx-2 border-4 border-white rounded-full overflow-hidden shadow-lg transform rotate-[-4deg] avatar-pop transition-transform duration-300">
                            <img src="https://images.unsplash.com/photo-1573496359142-b8d87734a5a2?auto=format&fit=crop&q=80&w=150&h=150" class="w-full h-full object-cover" alt="Indian customer avatar 1">
                        </span>
                    </span>
                    <br>
                    <!-- "RELATIONSHIPS" Word with styled avatar inline -->
                    <span class="relative inline-flex items-center text-indigo-600">
                        {{ __('app.landing.hero_title_highlight_2') }}
                        <!-- Circle Avatar 2 -->
                        <span class="inline-block relative w-12 h-12 sm:w-16 sm:h-16 mx-2 border-4 border-white rounded-full overflow-hidden shadow-lg transform rotate-[6deg] avatar-pop transition-transform duration-300">
                            <img src="https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?auto=format&fit=crop&q=80&w=150&h=150" class="w-full h-full object-cover" alt="Indian customer avatar 2">
                        </span>
                    </span>
                    <br>
                    <span class="text-2xl sm:text-3xl lg:text-4xl font-extrabold text-gray-800 mt-2 block">
                        {{ __('app.landing.hero_title_2') }}
                    </span>
                </h1>

                <!-- Subtitle -->
                <p class="text-gray-600 text-base sm:text-lg max-w-2xl leading-relaxed font-medium">
                    {{ __('app.landing.hero_subtitle') }}
                </p>

                <!-- Language Ticker/Quick Switcher -->
                <div class="space-y-3">
                    <h3 class="text-xs font-extrabold text-gray-400 uppercase tracking-widest">{{ __('app.landing.languages_title') }}</h3>
                    <div class="flex flex-wrap gap-2.5">
                        @foreach(config('languages.supported') as $code => $lang)
                        <a href="{{ route('lang.switch', $code) }}" 
                           class="language-badge px-3 py-1.5 rounded-full border text-sm font-semibold flex items-center gap-2 transition duration-200
                                  {{ app()->getLocale() === $code 
                                     ? 'bg-indigo-600 text-white border-indigo-600 shadow-md shadow-indigo-600/10' 
                                     : 'bg-white hover:bg-indigo-50/50 text-gray-700 border-gray-200' }}">
                            <span>{{ $lang['flag'] }}</span>
                            <span>{{ $lang['native'] }}</span>
                        </a>
                        @endforeach
                    </div>
                </div>
            </div>

            <!-- Right Column: Signup Card -->
            <div class="lg:col-span-5 relative">
                <!-- Background visual glow -->
                <div class="absolute -inset-1.5 bg-gradient-to-r from-indigo-500 to-purple-600 rounded-3xl blur opacity-15"></div>
                
                <div class="relative bg-white border border-gray-100 rounded-3xl shadow-2xl p-8 sm:p-10 glow-effect">
                    
                    <div class="mb-6">
                        <h2 class="text-xl sm:text-2xl font-black text-gray-900">{{ __('app.landing.signup_card_title') }}</h2>
                        <p class="text-gray-400 text-xs mt-1 font-semibold flex items-center gap-1.5">
                            <i class="fas fa-check-circle text-indigo-500"></i> {{ __('app.landing.signup_card_subtitle') }}
                        </p>
                    </div>

                    <!-- Laravel Registration Error Messages -->
                    @if($errors->any())
                    <div class="bg-red-50 border border-red-200 text-red-800 px-4 py-3 rounded-2xl mb-6 text-sm">
                        <div class="flex items-center gap-2 mb-1">
                            <i class="fas fa-exclamation-triangle text-red-500"></i>
                            <span class="font-bold">Please correct the following:</span>
                        </div>
                        <ul class="list-disc list-inside text-xs space-y-1 font-semibold">
                            @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                    @endif

                    <!-- Quick Registration Form -->
                    <form method="POST" action="{{ route('register') }}" class="space-y-4" id="quickRegisterForm">
                        @csrf
                        
                        <!-- Auto-synchronize password fields -->
                        <input type="hidden" name="password_confirmation" id="regConfirmPassword">

                        <!-- Full Name -->
                        <div>
                            <label class="block text-xs font-extrabold text-gray-500 uppercase tracking-wider mb-1.5">
                                {{ __('app.auth.name') }}
                            </label>
                            <div class="relative">
                                <span class="absolute inset-y-0 left-4 flex items-center text-gray-400 pointer-events-none">
                                    <i class="fas fa-user text-sm"></i>
                                </span>
                                <input type="text" name="name" value="{{ old('name') }}" required autofocus
                                    class="w-full pl-11 pr-4 py-3 border border-gray-200 rounded-xl text-sm font-semibold focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-transparent transition"
                                    placeholder="Your Full Name">
                            </div>
                        </div>

                        <!-- Email -->
                        <div>
                            <label class="block text-xs font-extrabold text-gray-500 uppercase tracking-wider mb-1.5">
                                {{ __('app.auth.email') }}
                            </label>
                            <div class="relative">
                                <span class="absolute inset-y-0 left-4 flex items-center text-gray-400 pointer-events-none">
                                    <i class="fas fa-envelope text-sm"></i>
                                </span>
                                <input type="email" name="email" value="{{ old('email') }}" required
                                    class="w-full pl-11 pr-4 py-3 border border-gray-200 rounded-xl text-sm font-semibold focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-transparent transition"
                                    placeholder="you@example.com">
                            </div>
                        </div>

                        <!-- Password -->
                        <div>
                            <label class="block text-xs font-extrabold text-gray-500 uppercase tracking-wider mb-1.5">
                                {{ __('app.auth.password') }}
                            </label>
                            <div class="relative">
                                <span class="absolute inset-y-0 left-4 flex items-center text-gray-400 pointer-events-none">
                                    <i class="fas fa-lock text-sm"></i>
                                </span>
                                <input type="password" name="password" id="regPassword" required
                                    class="w-full pl-11 pr-11 py-3 border border-gray-200 rounded-xl text-sm font-semibold focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-transparent transition"
                                    placeholder="••••••••">
                                <button type="button" onclick="togglePass()"
                                    class="absolute inset-y-0 right-4 flex items-center text-gray-400 hover:text-gray-600">
                                    <i id="eyeIcon" class="fas fa-eye text-sm"></i>
                                </button>
                            </div>
                        </div>

                        <!-- Preferred Language Dropdown -->
                        <div>
                            <label class="block text-xs font-extrabold text-gray-500 uppercase tracking-wider mb-1.5">
                                {{ __('app.settings.user_language') }}
                            </label>
                            <div class="relative">
                                <span class="absolute inset-y-0 left-4 flex items-center text-gray-400 pointer-events-none">
                                    <i class="fas fa-language text-base"></i>
                                </span>
                                <select name="language_preference" class="w-full pl-11 pr-4 py-3 border border-gray-200 rounded-xl text-sm font-bold text-gray-700 bg-white focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-transparent transition appearance-none">
                                    @foreach(config('languages.supported') as $code => $lang)
                                    <option value="{{ $code }}" {{ app()->getLocale() === $code ? 'selected' : '' }}>
                                        {{ $lang['flag'] }} {{ $lang['native'] }} ({{ $lang['name'] }})
                                    </option>
                                    @endforeach
                                </select>
                                <span class="absolute inset-y-0 right-4 flex items-center text-gray-400 pointer-events-none">
                                    <i class="fas fa-chevron-down text-xs"></i>
                                </span>
                            </div>
                        </div>

                        <!-- GET STARTED Action Button -->
                        <button type="submit" 
                            class="w-full mt-4 bg-gradient-to-r from-red-600 to-orange-500 hover:from-red-700 hover:to-orange-600 active:scale-[0.98] text-white font-extrabold py-3.5 rounded-xl transition shadow-lg shadow-red-600/20 text-sm tracking-wider uppercase">
                            {{ __('app.landing.signup_btn') }}
                        </button>
                    </form>

                    <div class="mt-6 text-center border-t border-gray-100 pt-5">
                        <p class="text-xs text-gray-400 font-semibold uppercase tracking-wider">
                            {{ __('app.landing.signup_or') }}
                        </p>
                        <a href="{{ route('login') }}" class="inline-block mt-3 px-6 py-2 border border-indigo-100 rounded-xl text-xs font-extrabold text-indigo-600 hover:bg-indigo-50 hover:border-indigo-200 transition">
                            {{ __('app.auth.login') }}
                        </a>
                    </div>
                </div>
            </div>
        </section>

        <!-- Features Grid Section -->
        <section id="features" class="mt-24 md:mt-36 border-t border-gray-100 pt-20">
            <div class="text-center max-w-3xl mx-auto space-y-4 mb-16">
                <h2 class="text-3xl sm:text-4xl font-extrabold text-gray-900 tracking-tight">
                    {{ __('app.landing.features_title') }}
                </h2>
                <p class="text-gray-500 text-sm sm:text-base font-semibold">
                    {{ __('app.landing.features_subtitle') }}
                </p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                <!-- Feature 1: Multilingual -->
                <div class="bg-white border border-gray-100 rounded-2xl p-8 hover:scale-[1.03] transition-all duration-300 shadow-sm hover:shadow-xl hover:border-indigo-100/50 glow-effect space-y-4">
                    <div class="w-12 h-12 bg-indigo-50 rounded-xl flex items-center justify-center text-indigo-600 text-xl font-bold shadow-inner">
                        <i class="fas fa-language"></i>
                    </div>
                    <h3 class="text-lg font-extrabold text-gray-900">{{ __('app.landing.feat_lang_title') }}</h3>
                    <p class="text-gray-500 text-sm font-semibold leading-relaxed">{{ __('app.landing.feat_lang_desc') }}</p>
                </div>

                <!-- Feature 2: Lead Tracking -->
                <div class="bg-white border border-gray-100 rounded-2xl p-8 hover:scale-[1.03] transition-all duration-300 shadow-sm hover:shadow-xl hover:border-indigo-100/50 glow-effect space-y-4">
                    <div class="w-12 h-12 bg-indigo-50 rounded-xl flex items-center justify-center text-indigo-600 text-xl font-bold shadow-inner">
                        <i class="fas fa-funnel-dollar"></i>
                    </div>
                    <h3 class="text-lg font-extrabold text-gray-900">{{ __('app.landing.feat_leads_title') }}</h3>
                    <p class="text-gray-500 text-sm font-semibold leading-relaxed">{{ __('app.landing.feat_leads_desc') }}</p>
                </div>

                <!-- Feature 3: Kanban Deals -->
                <div class="bg-white border border-gray-100 rounded-2xl p-8 hover:scale-[1.03] transition-all duration-300 shadow-sm hover:shadow-xl hover:border-indigo-100/50 glow-effect space-y-4">
                    <div class="w-12 h-12 bg-indigo-50 rounded-xl flex items-center justify-center text-indigo-600 text-xl font-bold shadow-inner">
                        <i class="fas fa-briefcase"></i>
                    </div>
                    <h3 class="text-lg font-extrabold text-gray-900">{{ __('app.landing.feat_deals_title') }}</h3>
                    <p class="text-gray-500 text-sm font-semibold leading-relaxed">{{ __('app.landing.feat_deals_desc') }}</p>
                </div>

                <!-- Feature 4: Tasks & Activities -->
                <div class="bg-white border border-gray-100 rounded-2xl p-8 hover:scale-[1.03] transition-all duration-300 shadow-sm hover:shadow-xl hover:border-indigo-100/50 glow-effect space-y-4">
                    <div class="w-12 h-12 bg-indigo-50 rounded-xl flex items-center justify-center text-indigo-600 text-xl font-bold shadow-inner">
                        <i class="fas fa-tasks"></i>
                    </div>
                    <h3 class="text-lg font-extrabold text-gray-900">{{ __('app.landing.feat_tasks_title') }}</h3>
                    <p class="text-gray-500 text-sm font-semibold leading-relaxed">{{ __('app.landing.feat_tasks_desc') }}</p>
                </div>

                <!-- Feature 5: Visual Reports -->
                <div class="bg-white border border-gray-100 rounded-2xl p-8 hover:scale-[1.03] transition-all duration-300 shadow-sm hover:shadow-xl hover:border-indigo-100/50 glow-effect space-y-4">
                    <div class="w-12 h-12 bg-indigo-50 rounded-xl flex items-center justify-center text-indigo-600 text-xl font-bold shadow-inner">
                        <i class="fas fa-chart-bar"></i>
                    </div>
                    <h3 class="text-lg font-extrabold text-gray-900">{{ __('app.landing.feat_reports_title') }}</h3>
                    <p class="text-gray-500 text-sm font-semibold leading-relaxed">{{ __('app.landing.feat_reports_desc') }}</p>
                </div>

                <!-- Feature 6: Team & Roles -->
                <div class="bg-white border border-gray-100 rounded-2xl p-8 hover:scale-[1.03] transition-all duration-300 shadow-sm hover:shadow-xl hover:border-indigo-100/50 glow-effect space-y-4">
                    <div class="w-12 h-12 bg-indigo-50 rounded-xl flex items-center justify-center text-indigo-600 text-xl font-bold shadow-inner">
                        <i class="fas fa-users-cog"></i>
                    </div>
                    <h3 class="text-lg font-extrabold text-gray-900">{{ __('app.landing.feat_team_title') }}</h3>
                    <p class="text-gray-500 text-sm font-semibold leading-relaxed">{{ __('app.landing.feat_team_desc') }}</p>
                </div>
            </div>
        </section>

        <!-- Interactive Preview Section -->
        <section id="preview" class="mt-24 md:mt-36 border-t border-gray-100 pt-20">
            <div class="text-center max-w-3xl mx-auto space-y-4 mb-16">
                <h2 class="text-3xl sm:text-4xl font-extrabold text-gray-900 tracking-tight">
                    {{ __('app.landing.preview_title') }}
                </h2>
                <p class="text-gray-500 text-sm sm:text-base font-semibold">
                    {{ __('app.landing.preview_subtitle') }}
                </p>
            </div>

            <!-- Demo Container -->
            <div class="bg-white border border-gray-200 rounded-3xl shadow-xl overflow-hidden max-w-5xl mx-auto glow-effect">
                <!-- Interactive Demo Navbar -->
                <div class="bg-gray-50 px-6 py-4 border-b border-gray-200 flex flex-wrap gap-3 items-center justify-between">
                    <div class="flex items-center gap-2">
                        <span class="w-3 h-3 bg-red-400 rounded-full"></span>
                        <span class="w-3 h-3 bg-yellow-400 rounded-full"></span>
                        <span class="w-3 h-3 bg-green-400 rounded-full"></span>
                        <span class="text-xs text-gray-400 font-extrabold uppercase tracking-widest ml-3">{{ __('app.landing.preview_dashboard') }}</span>
                    </div>

                    <!-- JS Interactive Language Swaps -->
                    <div class="flex items-center gap-1.5" id="demoLangToggle">
                        <button onclick="setDemoLang('en')" class="demo-btn px-2.5 py-1 text-xs font-bold rounded-lg border bg-white shadow-sm border-indigo-500 text-indigo-600 transition">🇬🇧 EN</button>
                        <button onclick="setDemoLang('hi')" class="demo-btn px-2.5 py-1 text-xs font-bold rounded-lg border bg-white shadow-sm border-gray-200 text-gray-500 hover:bg-gray-100 transition">🇮🇳 हिंदी</button>
                        <button onclick="setDemoLang('ta')" class="demo-btn px-2.5 py-1 text-xs font-bold rounded-lg border bg-white shadow-sm border-gray-200 text-gray-500 hover:bg-gray-100 transition">🇮🇳 தமிழ்</button>
                        <button onclick="setDemoLang('te')" class="demo-btn px-2.5 py-1 text-xs font-bold rounded-lg border bg-white shadow-sm border-gray-200 text-gray-500 hover:bg-gray-100 transition">🇮🇳 తెలుగు</button>
                        <button onclick="setDemoLang('bn')" class="demo-btn px-2.5 py-1 text-xs font-bold rounded-lg border bg-white shadow-sm border-gray-200 text-gray-500 hover:bg-gray-100 transition">🇮🇳 বাংলা</button>
                    </div>
                </div>

                <!-- Mock Dashboard Body -->
                <div class="grid grid-cols-12 md:h-[450px]">
                    <!-- Sidebar Mock -->
                    <div class="col-span-12 md:col-span-3 bg-gray-900 text-gray-400 p-5 flex flex-col gap-1.5 text-sm font-semibold border-r border-gray-800">
                        <div class="flex items-center gap-2 text-white mb-6 font-bold text-base">
                            <div class="w-8 h-8 bg-indigo-600 rounded-lg flex items-center justify-center">
                                <i class="fas fa-handshake text-white text-xs"></i>
                            </div>
                            <span>Regional CRM</span>
                        </div>
                        <div class="px-3 py-2 bg-gray-800 text-white rounded-lg flex items-center gap-3">
                            <i class="fas fa-th-large w-4 text-center"></i> <span id="mockNavDash">Dashboard</span>
                        </div>
                        <div class="px-3 py-2 hover:bg-gray-800 hover:text-white rounded-lg flex items-center gap-3 transition">
                            <i class="fas fa-users w-4 text-center"></i> <span id="mockNavCust">Customers</span>
                        </div>
                        <div class="px-3 py-2 hover:bg-gray-800 hover:text-white rounded-lg flex items-center gap-3 transition">
                            <i class="fas fa-funnel-dollar w-4 text-center"></i> <span id="mockNavLeads">Leads</span>
                        </div>
                        <div class="px-3 py-2 hover:bg-gray-800 hover:text-white rounded-lg flex items-center gap-3 transition">
                            <i class="fas fa-briefcase w-4 text-center"></i> <span id="mockNavDeals">Deals</span>
                        </div>
                        <div class="px-3 py-2 hover:bg-gray-800 hover:text-white rounded-lg flex items-center gap-3 transition">
                            <i class="fas fa-tasks w-4 text-center"></i> <span id="mockNavTasks">Tasks</span>
                        </div>
                    </div>

                    <!-- Statistics Mock -->
                    <div class="col-span-12 md:col-span-9 bg-gray-50/50 p-6 sm:p-8 space-y-6 overflow-y-auto">
                        <!-- Welcome Header -->
                        <div class="flex justify-between items-center">
                            <div>
                                <h3 class="text-xl font-extrabold text-gray-900"><span id="mockWelcome">Welcome back</span>, Rohit Sharma!</h3>
                                <p class="text-xs text-gray-400 font-semibold mt-0.5">Here is your sales performance overview today.</p>
                            </div>
                            <span class="px-3 py-1 bg-green-100 text-green-800 font-extrabold text-xs rounded-full flex items-center gap-1"><i class="fas fa-circle text-[6px]"></i> Live</span>
                        </div>

                        <!-- Stats Row -->
                        <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
                            <div class="bg-white border border-gray-200 rounded-xl p-4 shadow-sm space-y-1">
                                <span class="text-[10px] text-gray-400 uppercase font-bold tracking-wider" id="statCust">Total Customers</span>
                                <div class="text-xl font-extrabold text-gray-900">1,248</div>
                                <span class="text-[10px] text-green-500 font-semibold flex items-center gap-1"><i class="fas fa-arrow-up text-[8px]"></i> +12% this month</span>
                            </div>
                            <div class="bg-white border border-gray-200 rounded-xl p-4 shadow-sm space-y-1">
                                <span class="text-[10px] text-gray-400 uppercase font-bold tracking-wider" id="statLeads">Total Leads</span>
                                <div class="text-xl font-extrabold text-gray-900">512</div>
                                <span class="text-[10px] text-green-500 font-semibold flex items-center gap-1"><i class="fas fa-arrow-up text-[8px]"></i> +8% this month</span>
                            </div>
                            <div class="bg-white border border-gray-200 rounded-xl p-4 shadow-sm space-y-1">
                                <span class="text-[10px] text-gray-400 uppercase font-bold tracking-wider" id="statDeals">Open Deals</span>
                                <div class="text-xl font-extrabold text-gray-900">42</div>
                                <span class="text-[10px] text-indigo-500 font-semibold">12 assigned to you</span>
                            </div>
                            <div class="bg-white border border-gray-200 rounded-xl p-4 shadow-sm space-y-1">
                                <span class="text-[10px] text-gray-400 uppercase font-bold tracking-wider" id="statVal">Pipeline Value</span>
                                <div class="text-xl font-extrabold text-indigo-600">₹ 4.5M</div>
                                <span class="text-[10px] text-gray-400 font-semibold">1 INR = ₹ 1.00</span>
                            </div>
                        </div>

                        <!-- Kanban Pipeline Mock -->
                        <div class="space-y-3">
                            <h4 class="text-xs font-extrabold text-gray-400 uppercase tracking-widest" id="dealStageTitle">Deals by Stage</h4>
                            <div class="grid grid-cols-3 gap-4">
                                <div class="bg-indigo-50/50 rounded-xl p-3 border border-indigo-100/50 space-y-2">
                                    <div class="text-[10px] font-black uppercase text-indigo-800 tracking-wider flex items-center justify-between">
                                        <span id="stageProp">Prospecting</span> <span class="px-1.5 py-0.5 bg-indigo-100 rounded text-[9px]">2</span>
                                    </div>
                                    <div class="bg-white border border-gray-200 rounded-lg p-2.5 shadow-sm space-y-1">
                                        <div class="text-xs font-bold text-gray-900">Ramesh Kirana Stores</div>
                                        <div class="text-[10px] text-indigo-600 font-extrabold">₹ 45,000</div>
                                    </div>
                                </div>
                                <div class="bg-yellow-50/50 rounded-xl p-3 border border-yellow-100/50 space-y-2">
                                    <div class="text-[10px] font-black uppercase text-yellow-800 tracking-wider flex items-center justify-between">
                                        <span id="stageProp2">Proposal</span> <span class="px-1.5 py-0.5 bg-yellow-100 rounded text-[9px]">1</span>
                                    </div>
                                    <div class="bg-white border border-gray-200 rounded-lg p-2.5 shadow-sm space-y-1">
                                        <div class="text-xs font-bold text-gray-900">Karan Logistics Corp</div>
                                        <div class="text-[10px] text-yellow-600 font-extrabold">₹ 1,20,000</div>
                                    </div>
                                </div>
                                <div class="bg-green-50/50 rounded-xl p-3 border border-green-100/50 space-y-2">
                                    <div class="text-[10px] font-black uppercase text-green-800 tracking-wider flex items-center justify-between">
                                        <span id="stageWon">Closed Won</span> <span class="px-1.5 py-0.5 bg-green-100 rounded text-[9px]">1</span>
                                    </div>
                                    <div class="bg-white border border-green-100 rounded-lg p-2.5 shadow-sm border-l-4 border-l-green-500 space-y-1">
                                        <div class="text-xs font-bold text-gray-900">Sharma Agrotech</div>
                                        <div class="text-[10px] text-green-600 font-extrabold">₹ 3,50,000</div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </main>

    <!-- Footer -->
    <footer class="w-full bg-gray-900 text-gray-400 py-12 px-6 sm:px-12 mt-32 border-t border-gray-800">
        <div class="max-w-7xl mx-auto flex flex-col md:flex-row items-center justify-between gap-6">
            <div class="flex items-center gap-3">
                <div class="w-8 h-8 bg-indigo-600 rounded-lg flex items-center justify-center">
                    <i class="fas fa-handshake text-white text-sm"></i>
                </div>
                <div>
                    <span class="font-extrabold text-white text-base tracking-tight">{{ config('app.name', 'Regional CRM') }}</span>
                    <span class="block text-[9px] uppercase font-semibold text-gray-500 tracking-wider -mt-0.5">Customer Relationship Management</span>
                </div>
            </div>

            <p class="text-xs font-medium text-gray-500 text-center">
                &copy; 2026 {{ config('app.name', 'Regional CRM') }}. All rights reserved. Powered by Antigravity AI.
            </p>

            <div class="flex gap-4">
                <a href="#" class="hover:text-white transition-colors"><i class="fab fa-twitter text-lg"></i></a>
                <a href="#" class="hover:text-white transition-colors"><i class="fab fa-linkedin text-lg"></i></a>
                <a href="#" class="hover:text-white transition-colors"><i class="fab fa-github text-lg"></i></a>
            </div>
        </div>
    </footer>

    <!-- Scripts -->
    <script>
        // Automatic form synchronization for password confirmation
        const regPass = document.getElementById('regPassword');
        const regConfirmPass = document.getElementById('regConfirmPassword');
        
        regPass.addEventListener('input', function() {
            regConfirmPass.value = regPass.value;
        });

        // Password Show/Hide Toggle
        function togglePass() {
            const eyeIcon = document.getElementById('eyeIcon');
            if (regPass.type === 'password') {
                regPass.type = 'text';
                eyeIcon.classList.replace('fa-eye', 'fa-eye-slash');
            } else {
                regPass.type = 'password';
                eyeIcon.classList.replace('fa-eye-slash', 'fa-eye');
            }
        }

        // Close navbar menu on click outside
        document.addEventListener('click', function(e) {
            const navMenu = document.getElementById('navLangMenu');
            if (navMenu && !navMenu.previousElementSibling.contains(e.target) && !navMenu.contains(e.target)) {
                navMenu.classList.add('hidden');
            }
        });

        // Mock Interactive Preview translation mapping
        const demoTranslations = {
            en: {
                mockNavDash: "Dashboard",
                mockNavCust: "Customers",
                mockNavLeads: "Leads",
                mockNavDeals: "Deals",
                mockNavTasks: "Tasks",
                mockWelcome: "Welcome back",
                statCust: "Total Customers",
                statLeads: "Total Leads",
                statDeals: "Open Deals",
                statVal: "Pipeline Value",
                dealStageTitle: "Deals by Stage",
                stageProp: "Prospecting",
                stageProp2: "Proposal",
                stageWon: "Closed Won"
            },
            hi: {
                mockNavDash: "डैशबोर्ड",
                mockNavCust: "ग्राहक सूची",
                mockNavLeads: "सक्रिय लीड्स",
                mockNavDeals: "व्यापार सौदे",
                mockNavTasks: "दैनिक कार्य",
                mockWelcome: "स्वागत है",
                statCust: "कुल ग्राहक",
                statLeads: "कुल लीड्स",
                statDeals: "सक्रिय सौदे",
                statVal: "सौदों का कुल मूल्य",
                dealStageTitle: "चरण अनुसार सौदे",
                stageProp: "संभावित ग्राहक",
                stageProp2: "प्रस्ताव भेजा गया",
                stageWon: "सफल सौदे"
            },
            ta: {
                mockNavDash: "டேஷ்போர்டு",
                mockNavCust: "வாடிக்கையாளர்கள்",
                mockNavLeads: "லீட்ஸ்",
                mockNavDeals: "டீல்கள்",
                mockNavTasks: "பணிகள்",
                mockWelcome: "மீண்டும் வருக",
                statCust: "மொத்த வாடிக்கையாளர்கள்",
                statLeads: "மொத்த லீட்கள்",
                statDeals: "திறந்த டீல்கள்",
                statVal: "பைப்லைன் மதிப்பு",
                dealStageTitle: "நிலை வாரியாக டீல்கள்",
                stageProp: "ஆரம்ப கட்டம்",
                stageProp2: "முன்மொழிவு",
                stageWon: "வெற்றி பெற்றவை"
            },
            te: {
                mockNavDash: "డ్యాష్‌బోర్డ్",
                mockNavCust: "కస్టమర్లు",
                mockNavLeads: "లీడ్స్",
                mockNavDeals: "డీల్స్",
                mockNavTasks: "టాస్కులు",
                mockWelcome: "తిరిగి స్వాగతం",
                statCust: "మొత్తం కస్టమర్లు",
                statLeads: "మొత్తం లీడ్స్",
                statDeals: "ఓపెన్ డీల్స్",
                statVal: "పైప్‌లైన్ విలువ",
                dealStageTitle: "దశల వారీగా డీల్స్",
                stageProp: "అన్వేషణ దశ",
                stageProp2: "ప్రతిపాదన",
                stageWon: "విజయవంతమైన డీల్స్"
            },
            bn: {
                mockNavDash: "ড্যাশবোর্ড",
                mockNavCust: "গ্রাহকগণ",
                mockNavLeads: "সক্রিয় লিডসমূহ",
                mockNavDeals: "ব্যবসায়িক ডিল",
                mockNavTasks: "টাস্ক তালিকা",
                mockWelcome: "স্বাগত জানাই",
                statCust: "মোট গ্রাহক",
                statLeads: "মোট লিড",
                statDeals: "চলতি ডিল",
                statVal: "পাইপলাইন মূল্য",
                dealStageTitle: "ধাপ অনুযায়ী ডিল",
                stageProp: "প্রাথমিক আলোচনা",
                stageProp2: "প্রস্তাবনা প্রেরণ",
                stageWon: "সফল চুক্তি"
            }
        };

        function setDemoLang(lang) {
            // Update active states on toggles
            const buttons = document.querySelectorAll('#demoLangToggle button');
            buttons.forEach(btn => {
                btn.classList.remove('border-indigo-500', 'text-indigo-600');
                btn.classList.add('border-gray-200', 'text-gray-500');
            });
            
            // Find clicked button
            const clicked = Array.from(buttons).find(btn => btn.innerText.toLowerCase().includes(lang));
            if (clicked) {
                clicked.classList.remove('border-gray-200', 'text-gray-500');
                clicked.classList.add('border-indigo-500', 'text-indigo-600');
            }

            // Update DOM text of mock dashboard
            const t = demoTranslations[lang];
            for (let id in t) {
                const el = document.getElementById(id);
                if (el) {
                    el.innerText = t[id];
                }
            }
        }
    </script>
</body>
</html>
