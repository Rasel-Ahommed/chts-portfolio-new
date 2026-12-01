<?php

namespace App\Http\Controllers\Admin;

use App\Constants\Status;
use App\Http\Controllers\Controller;
use App\Lib\HtmlSanitizer;
use App\Models\Blog;
use App\Models\BlogCategory;
use App\Rules\FileTypeValidate;
use Carbon\Carbon;
use Illuminate\Http\Request;

class BlogController extends Controller
{
    public function index()
    {
        $pageTitle = 'All Blogs';
        $blogs = $this->blogData();
        return view('admin.blog.index', compact('pageTitle', 'blogs') + $this->summary());
    }

    public function published()
    {
        $pageTitle = 'Published Blogs';
        $blogs = $this->blogData('published');
        return view('admin.blog.index', compact('pageTitle', 'blogs') + $this->summary());
    }

    public function draft()
    {
        $pageTitle = 'Draft Blogs';
        $blogs = $this->blogData('draft');
        return view('admin.blog.index', compact('pageTitle', 'blogs') + $this->summary());
    }

    protected function blogData($scope = null)
    {
        if ($scope) {
            $blogs = Blog::$scope();
        } else {
            $blogs = Blog::query();
        }

        return $blogs->searchable(['title', 'author', 'category:name'])
            ->filter(['blog_category_id'])
            ->dateFilter()
            ->orderBy('id', 'desc')
            ->with('category')
            ->paginate(getPaginate());
    }

    protected function summary()
    {
        $query = Blog::query();

        return [
            'totalBlogs'     => (clone $query)->count(),
            'publishedBlogs' => (clone $query)->published()->count(),
            'draftBlogs'     => (clone $query)->draft()->count(),
            'totalViews'     => (clone $query)->sum('views'),
            'categories'     => BlogCategory::orderBy('name')->get(),
        ];
    }

    public function create()
    {
        $pageTitle = 'Add New Blog';
        $categories = BlogCategory::active()->orderBy('name')->get();
        return view('admin.blog.form', compact('pageTitle', 'categories'));
    }

    public function edit($id)
    {
        $blog = Blog::findOrFail($id);
        $pageTitle = 'Edit Blog';
        $categories = BlogCategory::where(function ($query) use ($blog) {
            $query->active()->orWhere('id', $blog->blog_category_id);
        })->orderBy('name')->get();
        return view('admin.blog.form', compact('pageTitle', 'blog', 'categories'));
    }

    public function store(Request $request, $id = 0)
    {
        $imageRule = $id ? 'nullable' : 'required';

        $request->validate([
            'title'             => 'required|string|max:255',
            'slug'              => 'nullable|string|max:255',
            'blog_category_id'  => 'required|integer|exists:blog_categories,id',
            'short_description' => 'required|string|max:500',
            'description'       => 'required|string|max:200000',
            'image'             => [$imageRule, 'image', 'max:4096', new FileTypeValidate(['jpg', 'jpeg', 'png', 'JPG', 'JPEG', 'PNG'])],
            'tags'              => 'nullable|array|max:15',
            'tags.*'            => 'nullable|string|max:40',
            'author'            => 'nullable|string|max:40',
            'status'            => 'required|in:' . Status::BLOG_DRAFT . ',' . Status::BLOG_PUBLISHED,
            'is_pinned'         => 'nullable|in:' . Status::YES,
            'published_at'      => 'nullable|date',
            'meta_title'        => 'nullable|string|max:255',
            'meta_description'  => 'nullable|string|max:500',
            'meta_keywords'     => 'nullable|array|max:20',
            'meta_keywords.*'   => 'nullable|string|max:40',
        ], [
            'image.required' => 'Please upload a featured image for the blog',
        ]);

        $description = HtmlSanitizer::clean($request->description);
        if (trim(strip_tags($description)) === '' && !str_contains($description, '<img')) {
            $notify[] = ['error', 'The blog content can not be empty'];
            return back()->withNotify($notify)->withInput();
        }

        if ($id) {
            $blog = Blog::findOrFail($id);
            $message = 'Blog updated successfully';
        } else {
            $blog = new Blog();
            $message = 'Blog created successfully';
        }

        if ($request->hasFile('image')) {
            try {
                $old = $blog->image;
                $blog->image = fileUploader($request->image, getFilePath('blog'), null, $old);
            } catch (\Exception $exp) {
                $notify[] = ['error', 'Couldn\'t upload the blog image'];
                return back()->withNotify($notify)->withInput();
            }
        }

        $title = $this->cleanText($request->title);

        $blog->title             = $title;
        $blog->slug              = $this->uniqueSlug($request->slug ?: $title, $blog->id ?? 0);
        $blog->blog_category_id  = $request->blog_category_id;
        $blog->short_description = $this->cleanText($request->short_description);
        $blog->description       = $description;
        $blog->tags              = $this->cleanList($request->tags);
        $blog->author            = $this->cleanText($request->author) ?: auth('admin')->user()->name;
        $blog->meta_title        = $this->cleanText($request->meta_title);
        $blog->meta_description  = $this->cleanText($request->meta_description);
        $blog->meta_keywords     = $this->cleanList($request->meta_keywords);
        $blog->status            = $request->status;
        $blog->is_pinned         = $request->is_pinned ? Status::YES : Status::NO;

        if ($request->published_at) {
            $blog->published_at = Carbon::parse($request->published_at);
        } elseif ($request->status == Status::BLOG_PUBLISHED && !$blog->published_at) {
            $blog->published_at = now();
        }

        $blog->save();

        $notify[] = ['success', $message];
        return to_route('admin.blog.edit', $blog->id)->withNotify($notify);
    }

    public function status($id)
    {
        $blog = Blog::findOrFail($id);

        if ($blog->status == Status::BLOG_PUBLISHED) {
            $blog->status = Status::BLOG_DRAFT;
            $message = 'Blog moved to draft';
        } else {
            $blog->status = Status::BLOG_PUBLISHED;
            if (!$blog->published_at) {
                $blog->published_at = now();
            }
            $message = 'Blog published successfully';
        }
        $blog->save();

        $notify[] = ['success', $message];
        return back()->withNotify($notify);
    }

    public function pin($id)
    {
        $blog = Blog::findOrFail($id);

        if ($blog->is_pinned == Status::YES) {
            $blog->is_pinned = Status::NO;
            $message = 'Blog unpinned successfully';
        } else {
            $blog->is_pinned = Status::YES;
            $message = 'Blog pinned to the top successfully';
        }
        $blog->save();

        $notify[] = ['success', $message];
        return back()->withNotify($notify);
    }

    public function delete($id)
    {
        $blog = Blog::findOrFail($id);
        fileManager()->removeFile(getFilePath('blog') . '/' . $blog->image);
        $blog->delete();

        $notify[] = ['success', 'Blog deleted successfully'];
        return to_route('admin.blog.index')->withNotify($notify);
    }

    public function checkSlug(Request $request, $id = 0)
    {
        $slug = slug((string) $request->slug);
        $exists = $slug ? Blog::where('slug', $slug)->where('id', '!=', $id)->exists() : false;
        return response()->json(['slug' => $slug, 'exists' => $exists]);
    }

    protected function uniqueSlug($value, $id = 0)
    {
        $base = mb_substr(slug($value), 0, 200) ?: 'blog';
        $slug = $base;
        $count = 2;
        while (Blog::where('slug', $slug)->where('id', '!=', $id)->exists()) {
            $slug = $base . '-' . $count++;
        }
        return $slug;
    }

    protected function cleanText($value)
    {
        if ($value === null) {
            return null;
        }
        $value = strip_tags(html_entity_decode(strip_tags((string) $value), ENT_QUOTES | ENT_HTML5, 'UTF-8'));
        return trim(preg_replace('/\s+/u', ' ', preg_replace('/\p{C}/u', '', $value)));
    }

    protected function cleanList($items)
    {
        $list = [];
        foreach ((array) $items as $item) {
            $item = mb_substr($this->cleanText($item), 0, 40);
            if ($item !== '' && !in_array(mb_strtolower($item), array_map('mb_strtolower', $list), true)) {
                $list[] = $item;
            }
        }
        return $list ?: null;
    }
}
