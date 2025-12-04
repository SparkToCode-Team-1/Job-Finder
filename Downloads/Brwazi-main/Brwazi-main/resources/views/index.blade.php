<x-layout>
    <!-- Hero Section -->
    <section class="hero-sec py-3 px-4 sm:py-5 sm:px-8 md:px-16 lg:px-40 mt-3 sm:mt-6">
        <div
            class="block relative hero-sec-img w-full h-[70vh] sm:h-[60vh] md:h-[65vh] lg:h-[45vh] rounded-lg shadow-lg">
            <div class="absolute inset-0 bg-black bg-opacity-40 rounded-lg ">
                <img src="{{ asset('imgs/icons-color/logo-color-word.svg') }}" alt="" class=" w-44 h-auto  p-5">
                <p class="   p-5 text-white  w-1/2  absolute bottom-0 right-0 ">مرحبًا بك في برواز، حيث
                    يلتقي الإبداع
                    بالفُرَص.
                    هنا، نعرض ونبيع أعمالًا فنية وأدبية أصيلة لفنانين وكتّاب موهوبين، سواء كنت هاويًا للفن، باحثًا
                    عن
                    قطعة تعبّر عنك، أو فنانًا تسعى لإيصال إبداعك — فمكانك هنا.</p>
                <img src="{{ asset('imgs/icons-color/flwor.svg') }}" alt=""
                    class="   bg-white rounded-t-full  me-20 w-28 p-5 text-white  w-1/2  absolute bottom-0 left-0 inverted-bottom-corners inner-shadow  ">
            </div>
        </div>
    </section>

    <!-- Categories Section -->
    <section class="categories-section py-6 sm:py-8 md:py-12 px-4 sm:px-6 md:px-8">


        <!-- Categories Grid -->
        <div
            class="grid grid-cols-2 sm:grid-cols-2 md:grid-cols-2 lg:grid-cols-4 gap-3 sm:gap-4 md:gap-6 max-w-6xl mx-auto">
            <!-- فن Card -->
            <a href="{{ url('/art') }}"
                class="block bg-white rounded-xl p-4 sm:p-6 md:p-8 text-center hover:shadow-xl hover:-translate-y-2 transition-all duration-300 cursor-pointer border border-category-art/20 group hover:border-category-art focus:outline-none focus:ring-2 focus:ring-category-art/50">
                <div class="mb-3 sm:mb-4 md:mb-6 transform group-hover:scale-110 transition-transform duration-300">
                    <img src="{{ asset('imgs/icons-color/art-icon.svg') }}" alt="فن"
                        class="w-12 h-12 sm:w-14 sm:h-14 md:w-18 md:h-18 lg:w-20 lg:h-20 mx-auto drop-shadow-lg">
                </div>
                <h3
                    class="text-base sm:text-lg md:text-xl lg:text-2xl font-bold text-category-art arabic-font-bold mb-1 sm:mb-2">
                    فن</h3>
                <p class="text-xs sm:text-sm text-gray-500 arabic-font">لوحات وأعمال فنية</p>
            </a>

            <!-- أدب Card -->
            <a href="{{ url('/literary') }}"
                class="block bg-white rounded-xl p-4 sm:p-6 md:p-8 text-center hover:shadow-xl hover:-translate-y-2 transition-all duration-300 cursor-pointer border border-category-literature/20 group hover:border-category-literature focus:outline-none focus:ring-2 focus:ring-category-literature/50">
                <div class="mb-3 sm:mb-4 md:mb-6 transform group-hover:scale-110 transition-transform duration-300">
                    <img src="{{ asset('imgs/icons-color/literature-icon.svg') }}" alt="أدب"
                        class="w-12 h-12 sm:w-14 sm:h-14 md:w-18 md:h-18 lg:w-20 lg:h-20 mx-auto drop-shadow-lg">
                </div>
                <h3
                    class="text-base sm:text-lg md:text-xl lg:text-2xl font-bold text-category-literature arabic-font-bold mb-1 sm:mb-2">
                    أدب</h3>
                <p class="text-xs sm:text-sm text-gray-500 arabic-font">كتب وأعمال أدبية</p>
            </a>

            <!-- معرض Card -->
            <a href="{{ url('/gallery') }}"
                class="block bg-white rounded-xl p-4 sm:p-6 md:p-8 text-center hover:shadow-xl hover:-translate-y-2 transition-all duration-300 cursor-pointer border border-category-gallery/20 group hover:border-category-gallery focus:outline-none focus:ring-2 focus:ring-category-gallery/50">
                <div class="mb-3 sm:mb-4 md:mb-6 transform group-hover:scale-110 transition-transform duration-300">
                    <img src="{{ asset('imgs/icons-color/gallery-icon.svg') }}" alt="معرض"
                        class="w-12 h-12 sm:w-14 sm:h-14 md:w-18 md:h-18 lg:w-20 lg:h-20 mx-auto drop-shadow-lg">
                </div>
                <h3
                    class="text-base sm:text-lg md:text-xl lg:text-2xl font-bold text-category-gallery arabic-font-bold mb-1 sm:mb-2">
                    معرض</h3>
                <p class="text-xs sm:text-sm text-gray-500 arabic-font">معارض فنية مميزة</p>
            </a>

            <!-- مزاد Card -->
            <a href="{{ url('/mazad') }}"
                class="block bg-white rounded-xl p-4 sm:p-6 md:p-8 text-center hover:shadow-xl hover:-translate-y-2 transition-all duration-300 cursor-pointer border border-category-auction/20 group hover:border-category-auction focus:outline-none focus:ring-2 focus:ring-category-auction/50">
                <div class="mb-3 sm:mb-4 md:mb-6 transform group-hover:scale-110 transition-transform duration-300">
                    <img src="{{ asset('imgs/icons-color/auction-icon.svg') }}" alt="مزاد"
                        class="w-12 h-12 sm:w-14 sm:h-14 md:w-18 md:h-18 lg:w-20 lg:h-20 mx-auto drop-shadow-lg">
                </div>
                <h3
                    class="text-base sm:text-lg md:text-xl lg:text-2xl font-bold text-category-auction arabic-font-bold mb-1 sm:mb-2">
                    مزاد</h3>
                <p class="text-xs sm:text-sm text-gray-500 arabic-font">مزادات حية ومثيرة</p>
            </a>
        </div>
    </section>

    <!-- Art Categories Section -->
    <section class="bg-gray-100 py-8 sm:py-12 md:py-16">
        <div class="container mx-auto px-4 sm:px-6 md:px-8 max-w-7xl">
            <div class="flex flex-col lg:flex-row gap-4 sm:gap-6 h-auto lg:h-[600px]">
                <!-- Left Column -->
                <div class="w-full lg:w-1/2 flex flex-col gap-4">
                    <!-- Digital Art Card -->
                    <div class="flex flex-col justify-end items-start text-right bg-cover bg-center bg-no-repeat relative rounded-xl shadow-lg overflow-hidden h-64 sm:h-72 md:h-80 lg:h-1/2 group hover:scale-105 transition-all duration-300"
                        style="background-image: url('{{ asset('imgs/pic/rec1.jpg') }}');">
                        <div
                            class="absolute inset-0 bg-black bg-opacity-50 group-hover:bg-opacity-40 transition-all duration-300">
                        </div>
                        <div class="relative z-10 p-4 sm:p-5 md:p-6">
                            <h4 class="text-lg sm:text-xl md:text-2xl font-bold text-white arabic-font-bold mb-2">الفن
                                الرقمي</h4>
                            <p class="text-white text-xs sm:text-sm leading-relaxed arabic-font">تصفح، اعرض، واشتر
                                أعمالاً فنية
                                مميزة من فنانين موهوبين</p>
                        </div>
                    </div>

                    <!-- Traditional Art Card -->
                    <div class="flex flex-col justify-end items-start text-right bg-cover bg-center bg-no-repeat relative rounded-xl shadow-lg overflow-hidden h-64 sm:h-72 md:h-80 lg:h-1/2 group hover:scale-105 transition-all duration-300"
                        style="background-image: url('{{ asset('imgs/pic/rec2.jpg') }}');">
                        <div
                            class="absolute inset-0 bg-black bg-opacity-50 group-hover:bg-opacity-40 transition-all duration-300">
                        </div>
                        <div class="relative z-10 p-4 sm:p-5 md:p-6">
                            <h4 class="text-lg sm:text-xl md:text-2xl font-bold text-white arabic-font-bold mb-2">الفن
                                التشكيلي</h4>
                            <p class="text-white text-xs sm:text-sm leading-relaxed arabic-font">تصفح، اعرض، واشتر
                                أعمالاً فنية
                                مميزة من فنانين موهوبين</p>
                        </div>
                    </div>
                </div>

                <!-- Right Column -->
                <div class="w-full lg:w-1/2">
                    <!-- Photography Card -->
                    <div class="flex flex-col justify-end items-start text-right bg-cover bg-center bg-no-repeat relative rounded-xl shadow-lg overflow-hidden h-64 sm:h-72 md:h-80 lg:h-full group hover:scale-105 transition-all duration-300"
                        style="background-image: url('{{ asset('imgs/pic/rec3.jpg') }}');">
                        <div
                            class="absolute inset-0 bg-black bg-opacity-50 group-hover:bg-opacity-40 transition-all duration-300">
                        </div>
                        <div class="relative z-10 p-4 sm:p-6 md:p-8">
                            <h4
                                class="text-xl sm:text-2xl md:text-3xl font-bold text-white arabic-font-bold mb-2 sm:mb-4">
                                التصوير الضوئي</h4>
                            <p class="text-white text-xs sm:text-sm md:text-base leading-relaxed arabic-font max-w-md">
                                تصفح، اعرض، واشتر
                                أعمالاً فنية مميزة من فنانين موهوبين في عالم التصوير الضوئي الاحترافي</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- الفنانين Section -->
    <section class="artists-section py-6 sm:py-8 md:py-12 lg:py-16 px-4 sm:px-6 md:px-8">
        <div class="container mx-auto max-w-7xl">
            <!-- Section Header -->
            <div class="text-center sm:text-right mb-6 sm:mb-8 md:mb-12">
                <div>
                    <h2
                        class="text-xl sm:text-2xl md:text-3xl lg:text-4xl font-bold text-gray-800 arabic-font-bold mb-2 flex">
                        <img class="w-8 h-8 sm:w-10 sm:h-10 md:w-12 md:h-12 lg:w-14 lg:h-14"
                            src="{{ asset('imgs/icons-color/art-icon.svg') }}" alt="فنانين"> <span
                            class="mr-2">الفنانين</span>
                    </h2>
                    <p class="text-xs sm:text-sm md:text-base text-gray-600 arabic-font">
                        تعرف على مجموعة من أبرز الفنانين
                    </p>
                </div>
            </div>

            <!-- Artists Grid -->
            <div class="grid grid-cols-1 md:grid-cols-1 lg:grid-cols-2 gap-4 sm:gap-6 lg:gap-8">
                <!-- Featured Artist Card -->
                <div
                    class="relative overflow-hidden rounded-xl sm:rounded-2xl shadow-lg sm:shadow-xl group order-2 lg:order-1">
                    <!-- Artist Image -->
                    <div class="relative h-64 sm:h-80 md:h-96 ">
                        <img src="{{ asset('imgs/pepole/artist-1.png') }}" alt="سيدات القمر"
                            class="w-full h-full object-cover object-center bg-no-repeat group-hover:scale-105 transition-transform duration-500">
                        <!-- Overlay -->
                        <div
                            class="absolute inset-0 bg-black bg-opacity-20 group-hover:bg-opacity-30 transition-all duration-300">
                        </div>
                        <!-- Navigation Button -->
                        <button
                            class=" absolute bottom-3 left-3 sm:bottom-4 sm:left-4  bg-white bg-opacity-20 hover:bg-red-500 text-white px-3 py-2 sm:px-4 sm:py-3 rounded-full transition-all duration-300 flex items-center gap-1 sm:gap-2">
                            <span class="text-xs sm:text-sm arabic-font">متابعة</span>
                            <i class="fas fa-chevron-left "></i>
                        </button>
                    </div>
                </div>
                <!-- Artist Info Card -->
                <div
                    class="bg-gradient-to-br from-gray-50 to-gray-100 rounded-xl sm:rounded-2xl p-4 sm:p-6 lg:p-8 flex flex-col justify-center order-1 lg:order-2">
                    <div class="text-center sm:text-right">
                        <h3
                            class="text-xl sm:text-2xl md:text-3xl lg:text-4xl font-bold text-gray-800 arabic-font-bold mb-3 sm:mb-4">
                            بائعة الأكياس
                        </h3>
                        <div class="space-y-2 sm:space-y-3 mb-4 sm:mb-6">
                            <p class="text-xs sm:text-sm md:text-base text-gray-700 arabic-font leading-relaxed">
                                أنور سونيا فنان تشكيلي عماني معاصر، اشتهر بسلسلة لوحاته
                                "بائعة الأكياس في مطرح" التي تجسد جمال المرأة العربية وقوتها الروحية.
                            </p>
                            <p class="text-xs sm:text-sm md:text-base text-gray-700 arabic-font leading-relaxed">
                                يتميز أسلوبه الفني بالمزج بين الفن التراثي العربي والتقنيات
                                المعاصرة، حيث يستخدم الألوان الدافئة والخطوط المتدفقة لإبراز
                                الهوية الثقافية العمانية.
                            </p>
                            <p
                                class="text-xs sm:text-sm md:text-base text-gray-700 arabic-font leading-relaxed hidden sm:block">
                                حصل على عدة جوائز محلية وإقليمية، وتُعرض أعماله في صالات عرض
                                مرموقة عبر الخليج العربي.
                            </p>
                        </div>
                        <button
                            class="bg-gray-800 hover:bg-gray-700 text-white px-6 sm:px-8 py-2 sm:py-3 rounded-full arabic-font font-medium transition-all duration-300 shadow-lg hover:shadow-xl text-sm sm:text-base">
                            أكثر
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- المزادات Section -->
    <section class=" bg-gray-100 py-6 sm:py-8 md:py-12 lg:py-16 px-4 sm:px-6 md:px-8">
        <div class="container mx-auto max-w-7xl">
            <!-- Section Header -->
            <div class="text-center sm:text-right mb-6 sm:mb-8 md:mb-12">
                <h2
                    class="text-xl sm:text-2xl md:text-3xl lg:text-4xl font-bold text-gray-800 arabic-font-bold mb-2 flex items-center justify-center sm:justify-start">
                    <img class="w-8 h-8 sm:w-10 sm:h-10 md:w-12 md:h-12 lg:w-14 lg:h-14 ml-3"
                        src="{{ asset('imgs/icons-color/mazad.svg') }}" alt="المزادات">
                    <span>المزادات</span>
                </h2>
                <p class="text-xs sm:text-sm md:text-base text-gray-600 arabic-font">
                    شارك في مزادات حية ومثيرة للحصول على أفضل الأعمال الفنية النادرة
                </p>
            </div>

            <!-- Auctions Content -->
            <!-- Mobile Layout -->
            <div class="block lg:hidden">
                <!-- Featured Main Auction -->
                <div class="w-full h-64 sm:h-80 rounded-2xl overflow-hidden relative shadow-lg mb-6 group">
                    <img src="{{ asset('imgs/pic/img4.png') }}"
                        class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300">
                    <!-- Live Badge -->
                    <div class="absolute top-3 right-3 flex items-center gap-2">
                        <span
                            class="bg-auction-live text-white text-xs px-3 py-1.5 rounded-full font-medium shadow-lg flex items-center gap-1">
                            <i class="fa-solid fa-circle text-xs animate-pulse"></i>
                            <span class="arabic-font">مباشر الآن</span>
                        </span>
                    </div>

                    <!-- Countdown -->
                    <div class="absolute bottom-4 left-4 bg-black/60 backdrop-blur-sm rounded-lg px-3 py-2">
                        <p class="text-white text-xs arabic-font mb-1">الوقت المتبقي</p>
                        <h2 class="text-lg sm:text-xl font-bold text-white arabic-font-bold">02:14:34</h2>
                    </div>

                    <!-- Follow Button -->
                    <button
                        class="absolute bottom-4 right-4 bg-white/95 hover:bg-white text-brwazi-dark px-4 py-2.5 rounded-lg shadow-lg hover:shadow-xl flex items-center gap-2 transition-all duration-300 hover:scale-105">
                        <span class="arabic-font font-medium">متابعة</span>
                        <i class="fa-solid fa-arrow-left text-sm"></i>
                    </button>
                </div>

                <!-- Horizontal Scrolling Cards -->
                <div class="relative">
                    <h3 class="text-sm sm:text-base font-bold text-gray-700 arabic-font-bold mb-3 text-right">مزادات
                        أخرى</h3>
                    <div class="flex gap-3 overflow-x-auto scrollbar-hide pb-2 snap-x-mandatory">
                        <!-- Card 1 -->
                        <div
                            class="flex-shrink-0 w-28 sm:w-32 h-40 sm:h-48 rounded-xl overflow-hidden relative shadow-md group snap-start">
                            <img src="{{ asset('imgs/pic/img.png') }}" loading="lazy" alt="مزاد قادم 1"
                                class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300">
                            <span
                                class="absolute top-2 right-2 bg-auction-soon text-brwazi-dark text-xs px-2 py-1 rounded-full font-medium shadow-sm">
                                <i class="fa-solid fa-hourglass-start text-xs"></i>
                                <span class="arabic-font ml-1">قريباً</span>
                            </span>
                        </div>

                        <!-- Card 2 -->
                        <div
                            class="flex-shrink-0 w-32 sm:w-36 h-40 sm:h-48 rounded-xl overflow-hidden relative shadow-md group snap-start">
                            <img src="{{ asset('imgs/pic/img2.png') }}" loading="lazy" alt="مزاد قادم 2"
                                class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300">
                            <span
                                class="absolute top-2 right-2 bg-auction-soon text-brwazi-dark text-xs px-2 py-1 rounded-full font-medium shadow-sm">
                                <i class="fa-solid fa-hourglass-start text-xs"></i>
                                <span class="arabic-font ml-1">قريباً</span>
                            </span>
                        </div>

                        <!-- Card 3 -->
                        <div
                            class="flex-shrink-0 w-32 sm:w-36 h-40 sm:h-48 rounded-xl overflow-hidden relative shadow-md group snap-start">
                            <img src="{{ asset('imgs/pic/img3.png') }}" loading="lazy" alt="مزاد مباشر"
                                class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300">
                            <span
                                class="absolute top-2 right-2 bg-auction-live text-white text-xs px-2 py-1 rounded-full font-medium shadow-sm flex items-center gap-1">
                                <i class="fa-solid fa-circle text-xs animate-pulse"></i>
                                <span class="arabic-font">مباشر</span>
                            </span>
                        </div>

                        <!-- Card 4 - Additional -->
                        <div
                            class="flex-shrink-0 w-28 sm:w-32 h-40 sm:h-48 rounded-xl overflow-hidden relative shadow-md group snap-start">
                            <img src="{{ asset('imgs/pic/img.png') }}" loading="lazy" alt="مزاد منتهٍ"
                                class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300">
                            <span
                                class="absolute top-2 right-2 bg-auction-ended text-white text-xs px-2 py-1 rounded-full font-medium shadow-sm">
                                <i class="fa-solid fa-clock text-xs"></i>
                                <span class="arabic-font ml-1">انتهى</span>
                            </span>
                        </div>
                    </div>

                    <!-- Scroll Indicator -->
                    <div class="flex justify-center mt-3 gap-1">
                        <div class="w-2 h-2 bg-brwazi-purple rounded-full"></div>
                        <div class="w-2 h-2 bg-gray-300 rounded-full"></div>
                        <div class="w-2 h-2 bg-gray-300 rounded-full"></div>
                    </div>
                </div>
            </div>

            <!-- Desktop Layout -->
            <div class="hidden lg:flex gap-6">
                <div class="flex gap-4">
                    <!-- Card 1 -->
                    <div
                        class="w-28 h-96 rounded-2xl overflow-hidden relative shadow-lg group hover:shadow-xl transition-all duration-300">
                        <img src="{{ asset('imgs/pic/img.png') }}"
                            class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300">
                        <span
                            class="absolute top-2 right-2 bg-auction-soon bg-yellow-400 text-brwazi-dark text-xs px-2 py-1 rounded-full font-medium shadow-sm">
                            <i class="fa-solid fa-hourglass-start text-xs"></i>
                            <span class="arabic-font ml-1">قريباً</span>
                        </span>
                    </div>
                    <!-- Card 2 -->
                    <div
                        class="w-40 h-96 rounded-2xl overflow-hidden relative shadow-lg group hover:shadow-xl transition-all duration-300">
                        <img src="{{ asset('imgs/pic/img2.png') }}"
                            class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300">
                        <span
                            class="absolute top-2 bg-yellow-400 right-2 bg-auction-soon text-brwazi-dark text-xs px-2 py-1 rounded-full font-medium shadow-sm">
                            <i class="fa-solid fa-hourglass-start text-xs"></i>
                            <span class="arabic-font ml-1">قريباً</span>
                        </span>
                    </div>
                    <!-- Card 3 -->
                    <div
                        class="w-40 h-96 rounded-2xl overflow-hidden relative shadow-lg group hover:shadow-xl transition-all duration-300">
                        <img src="{{ asset('imgs/pic/img3.png') }}"
                            class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300">
                        <span
                            class="absolute bg-red-600 top-2 right-2 bg-auction-live text-white text-xs px-3 py-1 rounded-full font-medium shadow-sm flex items-center gap-1">
                            <i class="fa-solid fa-circle text-xs animate-pulse"></i>
                            <span class="arabic-font">مباشر</span>
                        </span>
                    </div>
                </div>
                <!-- Large Main Auction -->
                <div
                    class="flex-1 h-96  rounded-2xl overflow-hidden relative shadow-lg bg-white group hover:shadow-xl transition-all duration-300">
                    <img src="{{ asset('imgs/pic/img4.png') }}"
                        class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300">
                    <!-- Live Badge -->
                    <span
                        class="absolute bg-red-600  top-4 right-4 bg-auction-live text-white text-sm px-4 py-2 rounded-full font-medium shadow-lg flex items-center gap-2">
                        <i class="fa-solid fa-circle text-xs animate-pulse"></i>
                        <span class="arabic-font">مباشر الآن</span>
                    </span>
                    <!-- Countdown -->
                    <div class="absolute bottom-6 left-6 text-right bg-black/60 backdrop-blur-sm rounded-lg px-4 py-3">
                        <p class="text-white text-lg arabic-font mb-1">الوقت المتبقي</p>
                        <h2 class="text-3xl font-bold text-gray-200 arabic-font-bold">02:14:34</h2>
                    </div>
                    <!-- Follow Button -->
                    <button
                        class="absolute bottom-6 right-6 bg-white/95 hover:bg-white text-brwazi-dark px-6 py-3 rounded-lg shadow-lg hover:shadow-xl flex items-center gap-3 transition-all duration-300 hover:scale-105">
                        <span class="arabic-font font-medium">متابعة</span>
                        <i class="fa-solid fa-arrow-left"></i>
                    </button>
                </div>
            </div>
        </div>
    </section>

    <!--قسم الفن Section -->
    <section class="bg-white font-sans flex items-center justify-center min-h-screen p-6" id="art-section">
        <div class="grid grid-cols-1 md:grid-cols-2 gap-10 max-w-6xl items-center">
            <!-- Image Slider Container -->
            <div class="relative">
                <!-- Image Slider -->
                <div id="art-carousel" class="relative overflow-hidden rounded-2xl" tabindex="0"
                    aria-roledescription="carousel" aria-label="عارض الأعمال الفنية" aria-live="off">
                    <div id="image-slider" class="relative select-none w-60 sm:w-72 md:w-80 mx-auto aspect-[3/4]">
                        <div class="absolute inset-0 rounded-2xl overflow-hidden shadow-lg bg-gray-100 transition-opacity duration-500 ease-in-out"
                            data-index="0" aria-hidden="false">
                            <img src="{{ asset('imgs/pic/img9.png') }}" alt="عمل فني 1" loading="eager"
                                fetchpriority="high" draggable="false"
                                class="w-full h-full object-cover pointer-events-none select-none">
                        </div>
                        <div class="absolute inset-0 rounded-2xl overflow-hidden shadow-lg bg-gray-100 opacity-0 pointer-events-none transition-opacity duration-500 ease-in-out"
                            data-index="1" aria-hidden="true">
                            <img src="{{ asset('imgs/pic/img8.png') }}" alt="عمل فني 2" loading="lazy" draggable="false"
                                class="w-full h-full object-cover pointer-events-none select-none">
                        </div>
                        <div class="absolute inset-0 rounded-2xl overflow-hidden shadow-lg bg-gray-100 opacity-0 pointer-events-none transition-opacity duration-500 ease-in-out"
                            data-index="2" aria-hidden="true">
                            <img src="{{ asset('imgs/pic/img10.png') }}" alt="عمل فني 3" loading="lazy"
                                draggable="false" class="w-full h-full object-cover pointer-events-none select-none">
                        </div>
                    </div>
                </div>

                <!-- Navigation Arrows -->
                <button id="prev-btn" type="button" aria-label="السابق" aria-controls="image-slider"
                    class="absolute left-4 top-1/2 transform -translate-y-1/2 bg-gray-300	 text-gray-700 hover:text-gray-900 w-10 h-10 rounded-full shadow-lg flex items-center justify-center transition-all duration-300 hover:scale-110 backdrop-blur-sm">
                    <i class="fas fa-chevron-left text-sm"></i>
                </button>
                <a id="next-btn" type="button" aria-label="التالي" aria-controls="image-slider"
                    class="absolute right-4 top-1/2 transform -translate-y-1/2 bg-gray-300 text-gray-700 hover:text-gray-900 w-10 h-10 rounded-full shadow-lg flex items-center justify-center transition-all duration-300 hover:scale-110 backdrop-blur-sm">
                    <i class="fas fa-chevron-right text-sm"></i>
                </a>
                <!-- Slide Indicators -->
                <div class="flex flex-col items-center mt-4" dir="ltr">
                    <div class="flex justify-center space-x-2" role="tablist" aria-label="الشرائح">
                        <button
                            class="slide-indicator w-3 h-3 rounded-full bg-gray-300 hover:bg-gray-400 transition-colors duration-300"
                            data-slide="0" role="tab" aria-label="الشريحة 1" aria-controls="image-slider"></button>
                        <button
                            class="slide-indicator w-3 h-3 rounded-full bg-gray-300 hover:bg-gray-400 transition-colors duration-300"
                            data-slide="1" role="tab" aria-label="الشريحة 2" aria-controls="image-slider"></button>
                        <button
                            class="slide-indicator w-3 h-3 rounded-full bg-gray-300 hover:bg-gray-400 transition-colors duration-300"
                            data-slide="2" role="tab" aria-label="الشريحة 3" aria-controls="image-slider"></button>
                    </div>
                    <div id="slide-counter" class="text-xs text-gray-500 mt-2">1 / 3</div>
                    <!-- Dynamic Thumbnails (generated by JS from slides) -->
                    <div id="art-thumbs" class="mt-3 flex justify-center gap-2"></div>
                </div>
            </div>

            <!-- Text Section -->
            <div class="slide-in text-right">
                <h2
                    class="text-2xl md:text-3xl font-bold text-category-art mb-4 flex items-center justify-start arabic-font-bold">
                    <span class="ml-3">
                        <img src="{{ asset('imgs/icons-color/idea.svg') }}" alt="فن" class="w-8 h-8">
                    </span>
                    فن
                </h2>
                <h3 id="artwork-title" class="text-xl md:text-2xl font-semibold text-gray-700 mb-3 arabic-font-bold">
                    بائعة الأكياس</h3>
                <p id="artwork-description" class="text-gray-600 leading-relaxed mb-6 arabic-font text-sm md:text-base">
                    لوحة فنية تشكيلية رائعة تجسد التراث العماني الأصيل، حيث تظهر امرأة عمانية تبيع الأكياس التقليدية في
                    سوق مطرح التاريخي. تعكس هذه اللوحة جمال الحياة اليومية والعمل النسائي في المجتمع العماني.
                </p>
                <div class="flex gap-3">
                    <button
                        class="px-6 py-3 rounded-full  bg-red-300 text-white font-semibold shadow-lg hover:bg-red-500 transition-all duration-200 hover:scale-105 arabic-font">
                        تفاصيل أكثر
                    </button>
                    <button
                        class="px-6 py-3 rounded-full bg-gray-100 text-gray-800 font-semibold shadow hover:bg-gray-200 transition-all duration-300 arabic-font">
                        إضافة للمفضلة <i class="fa-solid fa-bookmark ms-1"></i>
                    </button>
                </div>
            </div>
        </div>
    </section>
    <!-- معرض الأدب Section -->
    <section class="py-6 sm:py-8 md:py-12 lg:py-16 px-4 sm:px-6 md:px-8">
        <div class="container mx-auto max-w-7xl">
            <!-- Section Header -->
            <div class="text-center sm:text-right mb-6 sm:mb-8 md:mb-12">
                <h2
                    class="text-xl sm:text-2xl md:text-3xl lg:text-4xl font-bold text-gray-800 arabic-font-bold mb-2 flex items-center justify-center sm:justify-start">
                    <img class="w-8 h-8 sm:w-10 sm:h-10 md:w-12 md:h-12 lg:w-14 lg:h-14 ml-3"
                        src="{{ asset('imgs/icons-color/literature-icon.svg') }}" alt="الأدب">
                    <span>أدب</span>
                </h2>
                <p class="text-xs sm:text-sm md:text-base text-gray-600 arabic-font">
                    اكتشف مجموعة متنوعة من الكتب والأعمال الأدبية المميزة
                </p>
            </div>

            <!-- Books Grid -->
            <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-6">

                <!-- Book Card 1 (mobile-friendly) -->
                <div
                    class="bg-gray-100 rounded-2xl shadow-lg p-6 flex flex-col items-center group hover:shadow-xl transition-all duration-300">
                    <div class="bg-white rounded-lg p-2 mb-4 shadow-sm">
                        <img src="{{ asset('imgs/pic/Book.png') }}" alt="سيدات القمر"
                            class="w-36 h-44 sm:w-28 sm:h-36 object-cover rounded">
                    </div>

                    <div class="text-center mb-4">
                        <h3 class="text-lg font-bold text-gray-800 arabic-font-bold mb-1">سيدات القمر</h3>
                        <p class="text-gray-500 text-sm arabic-font">جوخة الحارثي</p>
                    </div>

                    <div class="flex items-center justify-center gap-1 mb-4">
                        <span class="text-lg font-bold text-gray-900 arabic-font-bold">130</span>
                        <span class="text-gray-600 text-sm arabic-font">ريال عماني</span>
                    </div>

                    <div class="flex gap-2 w-full flex-col sm:flex-row">
                        <button
                            class="w-full sm:flex-1 bg-blue-900 text-white px-4 py-3 rounded-lg text-sm arabic-font font-medium hover:bg-blue-800 transition-colors duration-300">
                            شراء
                        </button>
                        <button
                            class="w-full sm:w-auto border text-blue-900 px-3 py-3 rounded-lg hover:bg-blue-50 transition-colors duration-300">
                            <i class="fas fa-heart"></i>
                        </button>
                    </div>
                </div>
                <!-- Book Card 2 (mobile-friendly) -->
                <div
                    class="bg-gray-100 rounded-2xl shadow-lg p-6 flex flex-col items-center group hover:shadow-xl transition-all duration-300">
                    <div class="bg-white rounded-lg p-2 mb-4 shadow-sm">
                        <img src="{{ asset('imgs/pic/Book.png') }}" alt="سيدات القمر"
                            class="w-36 h-44 sm:w-28 sm:h-36 object-cover rounded">
                    </div>

                    <div class="text-center mb-4">
                        <h3 class="text-lg font-bold text-gray-800 arabic-font-bold mb-1">سيدات القمر</h3>
                        <p class="text-gray-500 text-sm arabic-font">جوخة الحارثي</p>
                    </div>

                    <div class="flex items-center justify-center gap-1 mb-4">
                        <span class="text-lg font-bold text-gray-900 arabic-font-bold">130</span>
                        <span class="text-gray-600 text-sm arabic-font">ريال عماني</span>
                    </div>
                    <div class="flex gap-2 w-full flex-col sm:flex-row">
                        <button
                            class="w-full sm:flex-1 bg-blue-900 text-white px-4 py-3 rounded-lg text-sm arabic-font font-medium hover:bg-blue-800 transition-colors duration-300">
                            شراء
                        </button>
                        <button
                            class="w-full sm:w-auto border text-blue-900 px-3 py-3 rounded-lg hover:bg-blue-50 transition-colors duration-300">
                            <i class="fas fa-heart"></i>
                        </button>
                    </div>
                </div>
                <!-- Book Card 3 (mobile-friendly) -->
                <div
                    class="bg-gray-100 rounded-2xl shadow-lg p-6 flex flex-col items-center group hover:shadow-xl transition-all duration-300">
                    <div class="bg-white rounded-lg p-2 mb-4 shadow-sm">
                        <img src="{{ asset('imgs/pic/Book.png') }}" alt="سيدات القمر"
                            class="w-36 h-44 sm:w-28 sm:h-36 object-cover rounded">
                    </div>
                    <div class="text-center mb-4">
                        <h3 class="text-lg font-bold text-gray-800 arabic-font-bold mb-1">سيدات القمر</h3>
                        <p class="text-gray-500 text-sm arabic-font">جوخة الحارثي</p>
                    </div>
                    <div class="flex items-center justify-center gap-1 mb-4">
                        <span class="text-lg font-bold text-gray-900 arabic-font-bold">130</span>
                        <span class="text-gray-600 text-sm arabic-font">ريال عماني</span>
                    </div>
                    <div class="flex gap-2 w-full flex-col sm:flex-row">
                        <button
                            class="w-full sm:flex-1 bg-blue-900 text-white px-4 py-3 rounded-lg text-sm arabic-font font-medium hover:bg-blue-800 transition-colors duration-300">
                            شراء
                        </button>
                        <button
                            class="w-full sm:w-auto border text-blue-900 px-3 py-3 rounded-lg hover:bg-blue-50 transition-colors duration-300">
                            <i class="fas fa-heart"></i>
                        </button>
                    </div>
                </div>
                <!-- Book Card 4 (mobile-friendly) -->
                <div
                    class="bg-gray-100 rounded-2xl shadow-lg p-6 flex flex-col items-center group hover:shadow-xl transition-all duration-300">
                    <div class="bg-white rounded-lg p-2 mb-4 shadow-sm">
                        <img src="{{ asset('imgs/pic/Book.png') }}" alt="سيدات القمر"
                            class="w-36 h-44 sm:w-28 sm:h-36 object-cover rounded">
                    </div>
                    <div class="text-center mb-4">
                        <h3 class="text-lg font-bold text-gray-800 arabic-font-bold mb-1">سيدات القمر</h3>
                        <p class="text-gray-500 text-sm arabic-font">جوخة الحارثي</p>
                    </div>
                    <div class="flex items-center justify-center gap-1 mb-4">
                        <span class="text-lg font-bold text-gray-900 arabic-font-bold">130</span>
                        <span class="text-gray-600 text-sm arabic-font">ريال عماني</span>
                    </div>
                    <div class="flex gap-2 w-full flex-col sm:flex-row">
                        <button
                            class="w-full sm:flex-1 bg-blue-900 text-white px-4 py-3 rounded-lg text-sm arabic-font font-medium hover:bg-blue-800 transition-colors duration-300">
                            شراء
                        </button>
                        <button
                            class="w-full sm:w-auto border text-blue-900 px-3 py-3 rounded-lg hover:bg-blue-50 transition-colors duration-300">
                            <i class="fas fa-heart"></i>
                        </button>
                    </div>
                </div>
            </div>
            <!-- Pagination -->
            <div class="flex justify-center mt-8 gap-3">
                <button
                    class="w-3 h-3 rounded-full bg-gray-300 hover:bg-gray-400 transition-colors duration-300"></button>
                <button class="w-3 h-3 rounded-full bg-blue-900"></button>
                <button
                    class="w-3 h-3 rounded-full bg-gray-300 hover:bg-gray-400 transition-colors duration-300"></button>
                <button
                    class="w-3 h-3 rounded-full bg-gray-300 hover:bg-gray-400 transition-colors duration-300"></button>
            </div>
        </div>
    </section>
    <section>
        <div class="max-w-6xl mx-auto p-2 my-8 px-4 sm:p-8 sm:px-24">

            <!-- Title -->
            <h2 class="text-2xl font-bold text-indigo-950 mb-6">معارض وفعاليات قادمة</h2>

            <!-- Events List -->
            <div class="space-y-6">

                <!-- Event Row -->
                <div class="flex items-center justify-between border-b pb-6">

                    <!-- Left Button -->
                    <button class="bg-indigo-950 text-white px-6 py-2 rounded-md text-sm hover:bg-indigo-800">
                        التفاصيل والتسجيل
                    </button>

                    <!-- Event Details -->
                    <div class="flex-1 text-right pr-6">
                        <h3 class="font-bold text-lg text-indigo-950">معرض الفن التشكيلي السنوي</h3>
                        <p class="text-gray-600 text-sm">معرض يضم أعمال نخبة من الفنانين التشكيليين في المملكة</p>
                    </div>

                    <!-- Date Box -->
                    <div class="bg-cyan-300 text-center px-6 py-3 rounded-md">
                        <p class="text-xl font-bold text-indigo-950">١٥</p>
                        <p class="text-sm text-indigo-950">أبريل</p>
                    </div>
                </div>

                <!-- Event Row -->
                <div class="flex items-center justify-between">

                    <!-- Left Button -->
                    <button class="bg-indigo-950 text-white px-6 py-2 rounded-md text-sm hover:bg-indigo-800">
                        التفاصيل والتسجيل
                    </button>

                    <!-- Event Details -->
                    <div class="flex-1 text-right pr-6">
                        <h3 class="font-bold text-lg text-indigo-950">أسبوع الخط العربي</h3>
                        <p class="text-gray-600 text-sm">فعالية تحتفي بفن الخط العربي وتطوره مع معرض لأعمال الخطاطين
                        </p>
                    </div>

                    <!-- Date Box -->
                    <div class="bg-cyan-300 text-center px-6 py-3 rounded-md">
                        <p class="text-xl font-bold text-indigo-950">٢٣</p>
                        <p class="text-sm text-indigo-950">مايو</p>
                    </div>
                </div>

            </div>
    </section>
    <section>
        <script>
            // Art Section Slider Functionality
            document.addEventListener('DOMContentLoaded', function () {
                const slider = document.getElementById('image-slider');
                const carousel = document.getElementById('art-carousel');
                const prevBtn = document.getElementById('prev-btn');
                const nextBtn = document.getElementById('next-btn');
                const thumbsWrap = document.getElementById('art-thumbs');
                const indicators = document.querySelectorAll('.slide-indicator');
                const title = document.getElementById('artwork-title');
                const description = document.getElementById('artwork-description');
                const slideCounter = document.getElementById('slide-counter');

                let currentSlide = 0;
                const slides = Array.from(slider.children);
                const totalSlides = slides.length;
                let autoTimer = null;
                let isPaused = false;
                let startX = 0;
                let deltaX = 0;

                // Artwork data
                const artworks = [{
                    title: "بائعة الأكياس",
                    description: "لوحة فنية تشكيلية رائعة تجسد التراث العماني الأصيل، حيث تظهر امرأة عمانية تبيع الأكياس التقليدية في سوق مطرح التاريخي. تعكس هذه اللوحة جمال الحياة اليومية والعمل النسائي في المجتمع العماني."
                },
                {
                    title: "ليلة النجوم العربية",
                    description: "لوحة فنية معاصرة مستوحاة من السماء العربية الصافية، تصور ليلة مرصعة بالنجوم فوق الصحراء العربية. تجمع بين الفن الحديث والتراث العربي في تناغم بديع يعبر عن عمق الحضارة العربية."
                },
                {
                    title: "صرخة الحرية",
                    description: "عمل فني تعبيري قوي يجسد روح النضال والكفاح من أجل الحرية والكرامة. تعبر هذه اللوحة عن المشاعر الإنسانية العميقة والتطلع نحو مستقبل أفضل، مستخدمة الألوان الجريئة والخطوط المعبرة."
                }
                ];

                // Preload helper
                function ensureLoaded(i) {
                    if (i < 0 || i >= totalSlides) return;
                    const img = slides[i].querySelector('img');
                    const src = img ? img.getAttribute('src') : null;
                    if (src) {
                        const pre = new Image();
                        pre.src = src;
                    }
                }

                function applySizes() {
                    // فقط التحميل المسبق للصور المجاورة
                    ensureLoaded(currentSlide);
                    ensureLoaded((currentSlide + 1) % totalSlides);
                    ensureLoaded((currentSlide - 1 + totalSlides) % totalSlides);
                }

                function updateIndicators() {
                    indicators.forEach((indicator, index) => {
                        indicator.classList.toggle('bg-category-art', index === currentSlide);
                        indicator.classList.toggle('bg-gray-300', index !== currentSlide);
                        indicator.setAttribute('aria-selected', index === currentSlide ? 'true' : 'false');
                    });
                    if (slideCounter) slideCounter.textContent = `${currentSlide + 1} / ${totalSlides}`;
                    // Update active thumbnail
                    if (thumbsWrap) {
                        const thumbs = thumbsWrap.querySelectorAll('button');
                        thumbs.forEach((t, i) => {
                            t.classList.toggle('ring-2', i === currentSlide);
                            t.classList.toggle('ring-category-art', i === currentSlide);
                        });
                    }
                }

                function updateContent() {
                    title.style.opacity = '0';
                    description.style.opacity = '0';
                    setTimeout(() => {
                        title.textContent = artworks[currentSlide].title;
                        description.textContent = artworks[currentSlide].description;
                        title.style.opacity = '1';
                        description.style.opacity = '1';
                    }, 200);
                }

                function updateSlider() {
                    slides.forEach((s, i) => {
                        if (i === currentSlide) {
                            s.classList.remove('opacity-0', 'pointer-events-none');
                            s.setAttribute('aria-hidden', 'false');
                        } else {
                            if (!s.classList.contains('opacity-0')) s.classList.add('opacity-0');
                            if (!s.classList.contains('pointer-events-none')) s.classList.add('pointer-events-none');
                            s.setAttribute('aria-hidden', 'true');
                        }
                    });
                    updateIndicators();
                    updateContent();
                    ensureLoaded(currentSlide);
                    ensureLoaded((currentSlide + 1) % totalSlides);
                }

                // تهيئة أولية
                // تهيئة البداية
                updateSlider();

                function nextSlide() {
                    currentSlide = (currentSlide + 1) % totalSlides;
                    updateSlider();
                }

                function prevSlide() {
                    currentSlide = (currentSlide - 1 + totalSlides) % totalSlides;
                    updateSlider();
                }

                // Event listeners
                nextBtn.addEventListener('click', nextSlide);
                prevBtn.addEventListener('click', prevSlide);

                // Indicator clicks
                indicators.forEach((indicator, index) => {
                    indicator.addEventListener('click', () => {
                        currentSlide = index;
                        updateSlider();
                    });
                });

                function startAuto() {
                    stopAuto();
                    autoTimer = setInterval(() => {
                        if (!isPaused) nextSlide();
                    }, 6000);
                }

                function stopAuto() {
                    if (autoTimer) clearInterval(autoTimer);
                    autoTimer = null;
                }

                // Pause on hover/focus, resume on leave/blur
                [carousel, prevBtn, nextBtn, ...indicators].forEach(el => {
                    el.addEventListener('mouseenter', () => isPaused = true);
                    el.addEventListener('mouseleave', () => isPaused = false);
                    el.addEventListener('focus', () => isPaused = true);
                    el.addEventListener('blur', () => isPaused = false);
                });

                // Keyboard navigation
                carousel.addEventListener('keydown', (e) => {
                    if (e.key === 'ArrowLeft') {
                        prevSlide();
                        e.preventDefault();
                    } else if (e.key === 'ArrowRight') {
                        nextSlide();
                        e.preventDefault();
                    }
                });

                // Swipe gestures (touch)
                carousel.addEventListener('touchstart', (e) => {
                    if (!e.touches || e.touches.length === 0) return;
                    startX = e.touches[0].clientX;
                    deltaX = 0;
                }, {
                    passive: true
                });

                carousel.addEventListener('touchmove', (e) => {
                    if (!e.touches || e.touches.length === 0) return;
                    deltaX = e.touches[0].clientX - startX;
                }, {
                    passive: true
                });

                carousel.addEventListener('touchend', () => {
                    const threshold = 40; // px
                    if (Math.abs(deltaX) > threshold) {
                        if (deltaX < 0) nextSlide();
                        else prevSlide();
                    }
                    startX = 0;
                    deltaX = 0;
                });

                // Build thumbnails from slide images
                if (thumbsWrap) {
                    const imgs = slides.map(s => s.querySelector('img'));
                    imgs.forEach((img, i) => {
                        const b = document.createElement('button');
                        b.type = 'button';
                        b.setAttribute('aria-label', `عرض الشريحة ${i + 1}`);
                        b.className =
                            'w-10 h-14 rounded-md overflow-hidden shadow focus:outline-none focus:ring-2 focus:ring-category-art';
                        const t = document.createElement('img');
                        t.src = img?.getAttribute('src') || '';
                        t.alt = img?.getAttribute('alt') || `معاينة ${i + 1}`;
                        t.className = 'w-full h-full object-cover';
                        b.appendChild(t);
                        b.addEventListener('click', () => {
                            currentSlide = i;
                            updateSlider();
                        });
                        thumbsWrap.appendChild(b);
                    });
                }

                // Initialize and handle resizing
                applySizes();
                updateIndicators();
                updateContent();
                startAuto();
                window.addEventListener('resize', () => {
                    applySizes();
                });

                // Add smooth transitions to text
                title.style.transition = 'opacity 0.3s ease';
                description.style.transition = 'opacity 0.3s ease';
            });
        </script>

</x-layout>