
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Accueil - Mini CMS</title>
</head>
<body>
    <h1>Bienvenue sur Mini CMS</h1>

    <nav>
        <a href="{{ route('home') }}">Accueil</a> |
        <a href="{{ route('about') }}">À propos</a> |
        <a href="{{ route('time') }}">Heure</a> |
        <a href="{{ route('posts.index') }}">Articles</a>
    </nav>
    <h2 class="text-2xl font-bold mb-4">Parcourir par catégorie</h2>
    <ul class="mb-10 flex flex-wrap gap-3" aria-label="Catégories">
        @foreach ($categories as $category)
            <li>
                <a href="{{ route('posts.category', $category) }}" class="inline-block rounded-md border border-gray-300 bg-white px-3 py-1.5 text-sm text-gray-700 hover:border-indigo-600 hover:text-indigo-600">{{ $category->name }} ({{ $category->posts_count }})</a>
            </li>
        @endforeach
    </ul>
    <h2>Derniers articles</h2>

    @forelse ($posts as $post)
        <article>
            <h3>
                <a href="{{ route('posts.show', $post) }}">
                    {{ $post->title }}
                </a>
            </h3>

            <p>{{ $post->excerpt }}</p>
        </article>
    @empty
        <p>Aucun article publié pour le moment.</p>
    @endforelse
</body>
</html>
