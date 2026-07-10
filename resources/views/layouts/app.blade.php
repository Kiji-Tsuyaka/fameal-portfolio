<!DOCTYPE html>
<html lang="ja" class="h-full">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Fameal</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
</head>
<body class="min-h-screen bg-[#fbf5ec] font-sans text-[#3f342b] antialiased">

    @php($isSignedIn = auth()->check() || auth('admin')->check())

    @if ($isSignedIn)
        @include('components.header-login')
    @else
        @include('components.header')
    @endif

    <main>
        @yield('content')
    </main>

    @if ($isSignedIn)
        @include('components.footer-login')
    @else
        @include('components.footer')
    @endif

    <script>
        document.addEventListener('DOMContentLoaded', () => {
            document.querySelectorAll('.favorite-btn').forEach(button => {
                button.addEventListener('click', async (event) => {
                    event.stopPropagation();

                    const spotId = button.dataset.spotId;

                    try {
                        const response = await fetch(`/favorites/toggle/ajax/${spotId}`, {
                            method: 'POST',
                            headers: {
                                'Content-Type': 'application/json',
                                'X-CSRF-TOKEN': '{{ csrf_token() }}',
                                'Accept': 'application/json'
                            },
                        });

                        if (!response.ok) throw new Error('通信に失敗しました');

                        const data = await response.json();

                        button.innerHTML = data.favorited
                            ? '<i class="fas fa-heart text-red-500"></i>'
                            : '<i class="far fa-heart text-gray-400"></i>';

                        button.dataset.favorited = data.favorited ? 'true' : 'false';

                        const countElem = button.parentElement.querySelector('.favorite-count');
                        if (countElem) countElem.textContent = data.favoritesCount;

                    } catch (error) {
                        console.error(error);
                        alert('お気に入り処理に失敗しました');
                    }
                });
            });

            document.querySelectorAll('.like-btn').forEach(button => {
                button.addEventListener('click', async (event) => {
                    event.preventDefault();

                    const reviewId = button.dataset.reviewId;

                    try {
                        const response = await fetch(`/reviews/${reviewId}/like/ajax`, {
                            method: 'POST',
                            headers: {
                                'Content-Type': 'application/json',
                                'X-CSRF-TOKEN': '{{ csrf_token() }}',
                                'Accept': 'application/json'
                            },
                        });

                        if (!response.ok) throw new Error('通信エラー');

                        const data = await response.json();

                        const icon = button.querySelector('i');
                        if (icon) {
                            icon.className = data.liked
                                ? 'fas fa-thumbs-up text-[#BFC9BD]'
                                : 'far fa-thumbs-up';
                        }

                        const countSpan = button.querySelector('.like-count');
                        if (countSpan) {
                            countSpan.textContent = data.likeCount;
                        }

                    } catch (error) {
                        console.error(error);
                        alert('いいね処理に失敗しました');
                    }
                });
            });
        });
    </script>

</body>
</html>
