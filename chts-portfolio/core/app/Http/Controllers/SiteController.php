<?php

namespace App\Http\Controllers;

use App\Constants\Status;
use App\Lib\VisitorRecorder;
use App\Models\AdminNotification;
use App\Models\Blog;
use App\Models\BlogCategory;
use App\Models\Contact;
use App\Models\Page;
use App\Models\Subscriber;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Facades\Validator;

class SiteController extends Controller
{
    public function index()
    {
        VisitorRecorder::record();

        $latestBlogs = Blog::published()->with('category')->orderBy('is_pinned', 'desc')->orderBy('published_at', 'desc')->take(7)->get();
        $seoContents = $this->pageSeo('/', 'Classical Hunter Tech Solutions (CHTS) builds custom software, AI automation, web applications and network architecture for businesses in Bangladesh and worldwide.');
        return view('frontend.home', compact('latestBlogs', 'seoContents'));
    }

    public function work()
    {
        VisitorRecorder::record();

        $pageTitle = 'Works';
        $seoContents = $this->pageSeo('work', 'Explore CHTS projects: AI chat automation, restaurant POS, PTE/IELTS learning platform, e-commerce and pharmacy management software built for real businesses.');
        return view('frontend.work', compact('pageTitle', 'seoContents'));
    }

    public function team()
    {
        VisitorRecorder::record();

        $pageTitle = 'Team';
        $seoContents = $this->pageSeo('team', 'Meet the CHTS team — the leadership, engineers and partners behind Classical Hunter Tech Solutions\' custom software and AI automation projects.');
        return view('frontend.team', compact('pageTitle', 'seoContents'));
    }

    public function blog(Request $request)
    {
        VisitorRecorder::record();

        $pageTitle = 'Blog';
        $activeCategory = null;

        $blogs = Blog::published()->with('category');

        if ($request->category) {
            $activeCategory = BlogCategory::active()->where('slug', (string) $request->category)->firstOrFail();
            $blogs->where('blog_category_id', $activeCategory->id);
            $pageTitle = $activeCategory->name . ' - Blog';
        }

        if ($request->tag) {
            $tag = mb_substr(strip_tags((string) $request->tag), 0, 40);
            $blogs->where('tags', 'like', '%' . addcslashes(json_encode($tag), '%_\\') . '%');
        }

        if ($request->search) {
            $search = mb_substr(strip_tags((string) $request->search), 0, 100);
            $blogs->where(function ($query) use ($search) {
                $query->where('title', 'like', '%' . $search . '%')
                    ->orWhere('short_description', 'like', '%' . $search . '%');
            });
        }

        $blogs = $blogs->orderBy('is_pinned', 'desc')->orderBy('published_at', 'desc')->paginate(9)->withQueryString();

        $categories = BlogCategory::active()
            ->whereHas('blogs', function ($query) {
                $query->published();
            })
            ->orderBy('name')
            ->get();

        $seoContents = $this->pageSeo('blog', 'Insights from CHTS on AI automation, custom software, digital transformation and technology trends for growing businesses.');
        return view('frontend.blog', compact('pageTitle', 'blogs', 'categories', 'activeCategory', 'seoContents'));
    }

    public function blogDetails($slug)
    {
        VisitorRecorder::record();

        $blog = Blog::published()->with('category')->where('slug', $slug)->firstOrFail();

        $viewedKey = 'blog_viewed_' . $blog->id;
        if (!session()->has($viewedKey)) {
            $blog->increment('views');
            session()->put($viewedKey, true);
        }

        $pageTitle = $blog->meta_title ?: $blog->title;

        $previousBlog = Blog::published()->where('published_at', '<', $blog->published_at)->orderBy('published_at', 'desc')->first();
        $nextBlog = Blog::published()->where('published_at', '>', $blog->published_at)->orderBy('published_at', 'asc')->first();

        $relatedBlogs = Blog::published()
            ->where('id', '!=', $blog->id)
            ->where('blog_category_id', $blog->blog_category_id)
            ->with('category')
            ->orderBy('published_at', 'desc')
            ->take(3)
            ->get();

        $seoContents = (object) [
            'description'        => $blog->meta_description ?: $blog->short_description,
            'keywords'           => $blog->meta_keywords ? (array) $blog->meta_keywords : ($blog->tags ? (array) $blog->tags : []),
            'title'              => $pageTitle,
            'social_title'       => $blog->meta_title ?: $blog->title,
            'social_description' => $blog->meta_description ?: $blog->short_description,
            'image'              => $blog->image_url,
            'og_type'            => 'article',
            'author'             => $blog->author ?: 'CHTS Team',
            'published_time'     => $blog->published_at->toAtomString(),
            'modified_time'      => $blog->updated_at->toAtomString(),
            'section'            => $blog->category?->name,
        ];

        return view('frontend.blog_details', compact('pageTitle', 'blog', 'previousBlog', 'nextBlog', 'relatedBlogs', 'seoContents'));
    }

    public function privacyPolicy()
    {
        VisitorRecorder::record();

        $pageTitle = 'Privacy Policy';
        $seoContents = (object) [
            'description' => 'Learn how Classical Hunter Tech Solutions (CHTS) collects, uses and protects the information you share through our website.',
        ];
        return view('frontend.privacy_policy', compact('pageTitle', 'seoContents'));
    }

    public function contact()
    {
        VisitorRecorder::record();

        $pageTitle = 'Contact';
        $seoContents = $this->pageSeo('contact', 'Contact Classical Hunter Tech Solutions in Dhaka. Tell us about your project — we reply within 24 hours. Call +880 1791-433064 or email contact@chtsltd.com.');
        return view('frontend.contact', compact('pageTitle', 'seoContents'));
    }

    public function contactSubmit(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name'    => ['required', 'string', 'max:40', 'regex:/^[\pL\s\.\'\-]+$/u'],
            'email'   => 'required|string|email:rfc|max:255',
            'subject' => 'required|string|max:255',
            'budget'  => 'nullable|string|max:40',
            'message' => 'required|string|min:10|max:5000',
            'website' => 'nullable|string|max:255',
        ], [
            'name.regex' => 'The name may only contain letters, spaces, dots, apostrophes and hyphens.',
        ]);

        if ($validator->fails()) {
            if ($request->expectsJson()) {
                return response()->json([
                    'type'    => 'error',
                    'message' => $validator->errors()->first(),
                    'errors'  => $validator->errors(),
                ], 422);
            }
            return back()->withErrors($validator)->withInput();
        }

        // Honeypot: real visitors never see or fill this field
        if ($request->website) {
            return $this->contactResponse($request, 'success', 'Thank you! Your message has been sent. We will get back to you within 24 hours.');
        }

        $throttleKey = 'contact-submit:' . getRealIP();
        if (RateLimiter::tooManyAttempts($throttleKey, 5)) {
            $minutes = ceil(RateLimiter::availableIn($throttleKey) / 60);
            return $this->contactResponse($request, 'error', 'Too many messages sent. Please try again after ' . $minutes . ' minute(s).', 429);
        }

        $name    = $this->cleanInput($request->name);
        $email   = strtolower($this->cleanInput($request->email));
        $subject = $this->cleanInput($request->subject);
        $budget  = $this->cleanInput($request->budget);
        $message = $this->cleanInput($request->message, true);

        if (!$name || !$subject || mb_strlen($message) < 10) {
            return $this->contactResponse($request, 'error', 'Please provide a valid name, subject and message.', 422);
        }

        RateLimiter::hit($throttleKey, 600);

        $contact             = new Contact();
        $contact->name       = $name;
        $contact->email      = $email;
        $contact->subject    = $subject;
        $contact->budget     = $budget ?: null;
        $contact->message    = $message;
        $contact->ip         = getRealIP();
        $contact->user_agent = mb_substr($this->cleanInput($request->userAgent()), 0, 255);
        $contact->status     = Status::CONTACT_UNREAD;
        $contact->save();

        $adminNotification            = new AdminNotification();
        $adminNotification->user_id   = 0;
        $adminNotification->title     = 'New contact message from ' . $contact->name;
        $adminNotification->click_url = route('admin.contact.details', $contact->id);
        $adminNotification->save();

        return $this->contactResponse($request, 'success', 'Thank you! Your message has been sent. We will get back to you within 24 hours.');
    }

    public function subscribe(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'email'   => 'required|string|email:rfc|max:255',
            'website' => 'nullable|string|max:255',
        ]);

        if ($validator->fails()) {
            if ($request->expectsJson()) {
                return response()->json([
                    'type'    => 'error',
                    'message' => $validator->errors()->first(),
                    'errors'  => $validator->errors(),
                ], 422);
            }
            return back()->withErrors($validator)->withInput();
        }

        $successMessage = 'Thank you for subscribing! You will receive our latest updates.';

        // Honeypot: bots fill the hidden field, real visitors never see it
        if ($request->website) {
            return $this->contactResponse($request, 'success', $successMessage);
        }

        $throttleKey = 'newsletter-subscribe:' . getRealIP();
        if (RateLimiter::tooManyAttempts($throttleKey, 5)) {
            $minutes = ceil(RateLimiter::availableIn($throttleKey) / 60);
            return $this->contactResponse($request, 'error', 'Too many attempts. Please try again after ' . $minutes . ' minute(s).', 429);
        }
        RateLimiter::hit($throttleKey, 600);

        $email = strtolower($this->cleanInput($request->email));

        if (Subscriber::where('email', $email)->exists()) {
            return $this->contactResponse($request, 'success', 'You are already subscribed to our newsletter.');
        }

        $subscriber        = new Subscriber();
        $subscriber->email = $email;
        $subscriber->ip    = getRealIP();
        $subscriber->save();

        return $this->contactResponse($request, 'success', $successMessage);
    }

    public function sitemap()
    {
        $urls = [
            ['loc' => route('home'), 'priority' => '1.0', 'changefreq' => 'weekly'],
            ['loc' => route('work'), 'priority' => '0.8', 'changefreq' => 'monthly'],
            ['loc' => route('team'), 'priority' => '0.6', 'changefreq' => 'monthly'],
            ['loc' => route('blog'), 'priority' => '0.8', 'changefreq' => 'weekly'],
            ['loc' => route('contact'), 'priority' => '0.7', 'changefreq' => 'yearly'],
            ['loc' => route('privacy.policy'), 'priority' => '0.3', 'changefreq' => 'yearly'],
        ];

        $categories = BlogCategory::active()->whereHas('blogs', function ($query) {
            $query->published();
        })->get();
        foreach ($categories as $category) {
            $urls[] = ['loc' => route('blog', ['category' => $category->slug]), 'priority' => '0.5', 'changefreq' => 'weekly'];
        }

        $blogs = Blog::published()->orderBy('published_at', 'desc')->get(['slug', 'updated_at', 'published_at']);
        foreach ($blogs as $blog) {
            $urls[] = [
                'loc'        => route('blog.details', $blog->slug),
                'lastmod'    => ($blog->updated_at ?? $blog->published_at)->toAtomString(),
                'priority'   => '0.7',
                'changefreq' => 'monthly',
            ];
        }

        return response()->view('frontend.sitemap', compact('urls'))->header('Content-Type', 'application/xml; charset=UTF-8');
    }

    public function robots()
    {
        // Admin → Settings → Robots writes a robots.txt file to the web root; that file is served
        // directly and overrides this default.
        $content = "User-agent: *\nAllow: /\nDisallow: /admin\n\nSitemap: " . route('sitemap') . "\n";
        return response($content, 200)->header('Content-Type', 'text/plain; charset=UTF-8');
    }

    protected function pageSeo($slug, $defaultDescription = null)
    {
        // Per-page SEO saved in Admin → Frontend → Manage Pages → SEO.
        // Empty fields fall back to a page-specific default description.
        $seo = (object) (array) (Page::where('slug', $slug)->first()?->seo_content ?? []);
        if (empty($seo->description) && $defaultDescription) {
            $seo->description = $defaultDescription;
        }
        return $seo;
    }

    protected function contactResponse($request, $type, $message, $status = 200)
    {
        // Background (fetch) submissions get JSON so the page never reloads
        if ($request->expectsJson()) {
            return response()->json(['type' => $type, 'message' => $message], $status);
        }

        $notify[] = [$type, $message];
        if ($type == 'error') {
            return back()->withNotify($notify)->withInput();
        }
        return back()->withNotify($notify);
    }

    protected function cleanInput($value, $multiline = false)
    {
        if ($value === null) {
            return null;
        }

        $value = strip_tags((string) $value);
        $value = html_entity_decode($value, ENT_QUOTES | ENT_HTML5, 'UTF-8');
        $value = strip_tags($value);

        if ($multiline) {
            $value = str_replace(["\r\n", "\r"], "\n", $value);
            $value = preg_replace('/[^\P{C}\n\t]/u', '', $value);
            $value = preg_replace("/\n{3,}/", "\n\n", $value);
        } else {
            $value = preg_replace('/\p{C}/u', '', $value);
            $value = preg_replace('/\s+/u', ' ', $value);
        }

        return trim($value);
    }

    public function placeholderImage($size = null)
    {
        $imgWidth = explode('x', $size)[0];
        $imgHeight = explode('x', $size)[1];
        $text = $imgWidth . '×' . $imgHeight;
        $fontFile = realpath('assets/font/solaimanLipi_bold.ttf');
        $fontSize = round(($imgWidth - 50) / 8);
        if ($fontSize <= 9) {
            $fontSize = 9;
        }
        if ($imgHeight < 100 && $fontSize > 30) {
            $fontSize = 30;
        }

        $image     = imagecreatetruecolor($imgWidth, $imgHeight);
        $colorFill = imagecolorallocate($image, 100, 100, 100);
        $bgFill    = imagecolorallocate($image, 255, 255, 255);
        imagefill($image, 0, 0, $bgFill);
        $textBox = imagettfbbox($fontSize, 0, $fontFile, $text);
        $textWidth  = abs($textBox[4] - $textBox[0]);
        $textHeight = abs($textBox[5] - $textBox[1]);
        $textX      = ($imgWidth - $textWidth) / 2;
        $textY      = ($imgHeight + $textHeight) / 2;
        header('Content-Type: image/jpeg');
        imagettftext($image, $fontSize, 0, $textX, $textY, $colorFill, $fontFile, $text);
        imagejpeg($image);
        imagedestroy($image);
    }
}
