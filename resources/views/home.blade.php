<x-layout>
    <x-slot:title>Mini-CMS - Accueil</x-slot:title>

    <x-page-header title="Bienvenue sur Mini CMS" />

    <h2 class="text-2xl font-bold mb-4">Parcourir par catégorie</h2>
    <ul class="mb-10 flex flex-wrap gap-3" aria-label="Catégories">
        @foreach ($categories as $category)
            <li>
                <a href="{{ route('posts.category', $category) }}" class="rounded-full bg-indigo-50 px-3 py-1 text-sm font-medium text-indigo-700 hover:bg-indigo-100">
                    {{ $category->name }} ({{ $category->posts_count }})
                </a>
            </li>
        @endforeach
    </ul>

    <h2 class="text-2xl font-bold mb-4">Derniers articles</h2>

    <div class="grid gap-6 md:grid-cols-2">
        @forelse ($latestPosts as $post)
            <x-post-card :post="$post" />
        @empty
            <x-alert type="warning" title="Aucun article" class="md:col-span-2">
                Aucun article pour le moment.
            </x-alert>
        @endforelse
    </div>
</x-layout>
