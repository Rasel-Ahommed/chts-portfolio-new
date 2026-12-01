<?php

namespace App\Http\Controllers;

use App\Constants\Status;
use App\Lib\VisitorRecorder;
use App\Models\AdminNotification;
use App\Models\Blog;
use App\Models\BlogCategory;
use App\Models\Contact;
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
        return view('frontend.home', compact('latestBlogs'));
    }

    public function work()
    {
        VisitorRecorder::record();

        $pageTitle = 'Works';
        return view('frontend.work', compact('pageTitle'));
    }

    public function team()
    {
        VisitorRecorder::record();

        $pageTitle = 'Team';
        return view('frontend.team', compact('pageTitle'));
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

        return view('frontend.blog', compact('pageTitle', 'blogs', 'categories', 'activeCategory'));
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
            'description' => $blog->meta_description ?: $blog->short_description,
            'keywords'    => $blog->meta_keywords ? (array) $blog->meta_keywords : ($blog->tags ? (array) $blog->tags : []),
            'title'       => $pageTitle,
            'image'       => $blog->image_url,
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
        return view('frontend.contact', compact('pageTitle'));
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
