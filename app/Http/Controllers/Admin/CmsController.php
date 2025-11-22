<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Article;
use App\Models\Page;
use App\Models\Faq;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class CmsController extends Controller
{
    public function articles(Request $request)
    {
        $query = Article::with('author');

        // Search
        if ($request->has('search')) {
            $search = $request->search;
            $query->where('title', 'like', "%{$search}%");
        }

        // Filter by status
        if ($request->has('status')) {
            if ($request->status === 'published') {
                $query->published();
            } elseif ($request->status === 'draft') {
                $query->draft();
            }
        }

        $articles = $query->latest()->paginate(20);

        return view('admin.cms.articles.index', compact('articles'));
    }

    public function createArticle()
    {
        return view('admin.cms.articles.create');
    }

    public function storeArticle(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'excerpt' => 'nullable|string',
            'content' => 'required|string',
            'featured_image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'is_published' => 'boolean',
            'meta' => 'nullable|array'
        ]);

        $validated['slug'] = Str::slug($validated['title']);
        $validated['author_id'] = auth()->id();

        // Handle featured image upload
        if ($request->hasFile('featured_image')) {
            $path = $request->file('featured_image')->store('articles', 'public');
            $validated['featured_image'] = $path;
        }

        // Set published_at if publishing
        if ($validated['is_published']) {
            $validated['published_at'] = now();
        }

        Article::create($validated);

        return redirect()->route('admin.cms.articles')
            ->with('success', 'Article created successfully.');
    }

    public function editArticle(Article $article)
    {
        return view('admin.cms.articles.edit', compact('article'));
    }

    public function updateArticle(Request $request, Article $article)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'excerpt' => 'nullable|string',
            'content' => 'required|string',
            'featured_image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'is_published' => 'boolean',
            'meta' => 'nullable|array'
        ]);

        $validated['slug'] = Str::slug($validated['title']);

        // Handle featured image upload
        if ($request->hasFile('featured_image')) {
            // Delete old image
            if ($article->featured_image) {
                \Storage::disk('public')->delete($article->featured_image);
            }

            $path = $request->file('featured_image')->store('articles', 'public');
            $validated['featured_image'] = $path;
        }

        // Update published_at if publishing for the first time
        if ($validated['is_published'] && !$article->is_published) {
            $validated['published_at'] = now();
        }

        $article->update($validated);

        return redirect()->route('admin.cms.articles')
            ->with('success', 'Article updated successfully.');
    }

    public function destroyArticle(Article $article)
    {
        // Delete featured image
        if ($article->featured_image) {
            \Storage::disk('public')->delete($article->featured_image);
        }

        $article->delete();

        return redirect()->back()
            ->with('success', 'Article deleted successfully.');
    }

    public function publishArticle(Article $article)
    {
        $article->publish();

        return redirect()->back()
            ->with('success', 'Article published successfully.');
    }

    public function pages(Request $request)
    {
        $query = Page::query();

        // Search
        if ($request->has('search')) {
            $search = $request->search;
            $query->where('title', 'like', "%{$search}%");
        }

        $pages = $query->orderBy('sort_order')->paginate(20);

        return view('admin.cms.pages.index', compact('pages'));
    }

    public function editPage(Page $page)
    {
        return view('admin.cms.pages.edit', compact('page'));
    }

    public function updatePage(Request $request, Page $page)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'content' => 'required|string',
            'template' => 'required|string',
            'is_active' => 'boolean',
            'show_in_footer' => 'boolean',
            'show_in_header' => 'boolean',
            'sort_order' => 'nullable|integer',
            'meta' => 'nullable|array'
        ]);

        $validated['slug'] = Str::slug($validated['title']);

        $page->update($validated);

        return redirect()->route('admin.cms.pages')
            ->with('success', 'Page updated successfully.');
    }

    public function faqs(Request $request)
    {
        $query = Faq::query();

        // Filter by category
        if ($request->has('category') && $request->category !== 'all') {
            $query->where('category', $request->category);
        }

        $faqs = $query->ordered()->paginate(20);

        return view('admin.cms.faqs', compact('faqs'));
    }

    public function storeFaq(Request $request)
    {
        $validated = $request->validate([
            'question' => 'required|string|max:255',
            'answer' => 'required|string',
            'category' => 'required|string',
            'sort_order' => 'nullable|integer',
            'is_active' => 'boolean'
        ]);

        Faq::create($validated);

        return redirect()->back()
            ->with('success', 'FAQ created successfully.');
    }

    public function updateFaq(Request $request, Faq $faq)
    {
        $validated = $request->validate([
            'question' => 'required|string|max:255',
            'answer' => 'required|string',
            'category' => 'required|string',
            'sort_order' => 'nullable|integer',
            'is_active' => 'boolean'
        ]);

        $faq->update($validated);

        return redirect()->back()
            ->with('success', 'FAQ updated successfully.');
    }

    public function destroyFaq(Faq $faq)
    {
        $faq->delete();

        return redirect()->back()
            ->with('success', 'FAQ deleted successfully.');
    }
}
