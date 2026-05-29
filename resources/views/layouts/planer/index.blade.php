<!DOCTYPE html>
<html lang="fa" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>قالب تیپ</title>

    <link rel="stylesheet" href="{{url('css/style.css')}}">
    <link rel="stylesheet" href="{{url('css/header.css')}}">
    <link rel="stylesheet" href="{{url('css/footer.css')}}">
    <link rel="stylesheet" href="{{url('css/calendar.css')}}">
    <link rel="stylesheet" href="{{url('css/iliya.css')}}">
</head>
<body>
<!-- Header -->
@include('layouts.planer.header')
<!-- main -->
@yield('main')
<!-- Footer -->
@include('layouts.planer.footer')

<script>
    const profileBtn = document.getElementById("profileBtn");
    const title = document.getElementById("name-user");
    const dropdown = document.getElementById("dropdownMenu");

    profileBtn.addEventListener("click", () => {
        dropdown.classList.toggle("show");
    });
    title.addEventListener("click", () => {
        dropdown.classList.toggle("show");
    });

    // بستن منو با کلیک بیرون
    document.addEventListener("click", (e) => {
        if (!profileBtn.contains(e.target) && !dropdown.contains(e.target ) && !title.contains(e.target)) {
            dropdown.classList.remove("show");
        }
    });

</script>
<script src="https://seo90.ir"></script>
</body>
</html>
