<?php

namespace App\Http\Controllers\Admin;

use App\Constants\Status;
use App\Http\Controllers\Controller;
use App\Models\Blog;
use App\Models\BlogCategory;
use Illuminate\Http\Request;

class BlogCategoryController extends Controller
{
    public function index()
    {
        $pageTitle = 'Blog Categories';
        $categories = BlogCategory::searchable(['name'])
            ->withCount('blogs')
            ->orderBy('id', 'desc')
            ->paginate(getPaginate());
        return view('admin.blog.category', compact('pageTitle', 'categories'));
    }

    public function store(Request $request, $id = 0)
    {
        $request->validate([
            'name' => 'required|string|max:40|unique:blog_categories,name,' . $id,
        ]);

        if ($id) {
            $category = BlogCategory::findOrFail($id);
            $message = 'Category updated successfully';
        } else {
            $category = new BlogCategory();
            $category->status = Status::ENABLE;
            $message = 'Category added successfully';
        }

        $name = trim(strip_tags($request->name));
        $category->name = $name;
        $category->slug = $this->uniqueSlug($name, $id);
        $category->save();

        $notify[] = ['success', $message];
        return back()->withNotify($notify);
    }

    public function status($id)
    {
        return BlogCategory::changeStatus($id);
    }

    public function delete($id)
    {
        $category = BlogCategory::findOrFail($id);

        if (Blog::where('blog_category_id', $category->id)->exists()) {
            $notify[] = ['error', 'This category has blog posts. Move or delete them first'];
            return back()->withNotify($notify);
        }

        $category->delete();

        $notify[] = ['success', 'Category deleted successfully'];
        return back()->withNotify($notify);
    }

    protected function uniqueSlug($name, $id = 0)
    {
        $base = slug($name) ?: 'category';
        $slug = $base;
        $count = 2;
        while (BlogCategory::where('slug', $slug)->where('id', '!=', $id)->exists()) {
            $slug = $base . '-' . $count++;
        }
        return $slug;
    }
}
