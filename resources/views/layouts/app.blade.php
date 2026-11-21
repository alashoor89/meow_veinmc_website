@props(
[
 "class" => "bg-[#0A0F1C] text-[#E6ECF5] font-['Space_Grotesk',ui-sans-serif,system-ui,sans-serif] antialiased min-h-screen",
 "title" => config("app.name"),
]
)
<!DOCTYPE html>
<html dir="{{ app()->getLocale() === 'ar' ? 'rtl' : 'ltr' }}" lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="icon" type="image/png" href="{{asset("assets/logo.png")}}">
    <title>VeinMC · {{$title}}</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @livewireStyles
</head>
<body class="{{$class}}">
@yield("contents")
@stack("scripts")
</body>
</html>

