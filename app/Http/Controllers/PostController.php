<?php
namespace App\Http\Controllers;
use App\Models\Post;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\Validation\Rule;
use Illuminate\View\View;
use App\Models\Category;

class PostController extends Controller
{
    public function index(): View
    {
        return view('posts.index', [
            'heading' => 'Tous les articles',
            'posts' => Post::with('user', 'category', 'tags')
                ->latest('id')
                ->paginate(4),
          
        ]);
    }

    public function archive(string $year): View
    {
        return view('posts.index', [
            'heading' => 'Articles de ' . $year,
                       'posts' => Post::published()->with('user', 'category', 'tags')->whereYear('published_at', $year)->latest('id')->paginate(4),
        ]);
    }

       public function create(): View
    {
        return view('posts.create', [
            'categories' => Category::orderBy('name')->get(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'excerpt' => ['nullable', 'string', 'max:255'],
            'slug' => [
                'required',
                'string',
                'max:255',
                'regex:/^[a-z0-9-]+$/',
                'unique:posts,slug',
            ],
            'body' => ['required', 'string', 'min:30'],
            'is_published' => ['nullable', 'boolean'],
        ]);

        $validated['is_published'] =
            $request->boolean('is_published');

        $validated['published_at'] =
            $validated['is_published'] ? now() : null;

        Post::create($validated);

        return redirect()
            ->route('posts.index')
            ->with('success', 'Article ajouté avec succès !');
    }

       public function show(Post $post): View
    {
        $post->load('user', 'category', 'tags');

        return view('posts.show', compact('post'));
    }

       public function edit(Post $post): View
    {
        return view('posts.edit', [
            'post' => $post,
            'categories' => Category::orderBy('name')->get(),
        ]);
    }
    public function update(
        Request $request,
        Post $post
    ): RedirectResponse {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'excerpt' => ['nullable', 'string', 'max:255'],
            'slug' => [
                'required',
                'string',
                'max:255',
                'regex:/^[a-z0-9-]+$/',
                Rule::unique('posts', 'slug')->ignore($post),
            ],
            'body' => ['required', 'string', 'min:30'],
            'is_published' => ['nullable', 'boolean'],
            'category_id' => ['nullable', 'integer', 'exists:categories,id'],
        ]);

        $validated['is_published'] =
            $request->boolean('is_published');

        $validated['published_at'] =
            $validated['is_published']
                ? ($post->published_at ?? now())
                : null;

        $post->update($validated);

        return redirect()
            ->route('posts.show', $post)
            ->with('success', 'Article modifié avec succès !');
    }

    public function destroy(Post $post): RedirectResponse
    {
        $post->delete();

        return redirect()
            ->route('posts.index')
            ->with('success', 'Article supprimé avec succès !');
    }
}
