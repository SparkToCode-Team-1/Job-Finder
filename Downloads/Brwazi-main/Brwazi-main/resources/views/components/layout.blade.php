<!DOCTYPE html>
<html lang="ar">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title ?? 'Brwazi - Your Digital Platform' }}</title>

    <!-- Favicon -->
    <link rel="icon" type="image/x-icon" href="{{ asset('logo-color.ico') }}">
    <link rel="shortcut icon" href="{{ asset('logo-color.ico') }}">

    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
    <!-- Alpine.js -->
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <!-- Font Awesome CDN -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css"
        integrity="sha512-iecdLmaskl7CVkqkXNQ/ZH/XLlvWZOJyj7Yy7tcenmpD1ypASozpmT/E0iPtmFIB46ZmdtAc9eNBvH0H/ZpiBw=="
        crossorigin="anonymous" referrerpolicy="no-referrer" />
</head>

<body class="bg-gray-50 min-h-screen">

    <x-header>
    </x-header>
    @php
        $isHome = request()->is('/');
        $segments = request()->segments();
        $breadcrumbItems = [];
        if (!$isHome && count($segments)) {
            $accum = '';
            foreach ($segments as $idx => $seg) {
                $accum .= '/' . $seg;
                $label = match ($seg) {
                    'art' => 'الفن',
                    'literary' => 'الأعمال الأدبية',
                    'mazad' => 'المزادات',
                    'gallery' => 'المعرض',
                    'book' => 'كتاب',
                    default => preg_replace('/[-_]/', ' ', $seg),
                };
                $breadcrumbItems[] = [
                    'label' => $label,
                    'url' => $idx === array_key_last($segments) ? null : url($accum),
                    'current' => $idx === array_key_last($segments)
                ];
            }
            // Add home link at start
            array_unshift($breadcrumbItems, ['label' => 'الرئيسية', 'url' => url('/'), 'current' => false]);
        }
    @endphp
    @if(!$isHome && !empty($breadcrumbItems))
        <x-breadcrumb :items="$breadcrumbItems" />
    @endif
    <main>
        {{ $slot }}
    </main>
    <x-footer>
    </x-footer>
</body>

</html>
<script src="https://cdn.jsdelivr.net/npm/@tailwindplus/elements@1" type="module"></script>