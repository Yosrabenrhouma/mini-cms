<x-layout>
    <x-slot:title>Catégorie introuvable - Mini-CMS</x-slot:title>

    <x-page-header title="Catégorie introuvable" subtitle="Cette catégorie n'existe pas ou a été supprimée." />

    <x-alert type="info" title="Que faire ?" class="max-w-2xl">
        Choisissez l'une des catégories existantes ci-dessous.
    </x-alert>

    @if ($categories->isNotEmpty())
        <ul class="mt-6 list-inside list-disc space-y-1">
            @foreach ($categories as $category)
                <li>
                    <a href="{{ route('posts.category', $category) }}" class="font-medium text-indigo-600 hover:underline">{{ $category->name }}</a>
                </li>
            @endforeach
        </ul>
    @endif
</x-layout>
