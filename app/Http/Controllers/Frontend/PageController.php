<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class PageController extends Controller
{
    public function aboutUs()
    {
        $testimonials = \App\Models\Testimonial::where('status', 'Active')->get();
        $partners = \Illuminate\Support\Facades\File::exists(public_path('frontend/images/partner_logos'))
            ? \Illuminate\Support\Facades\File::files(public_path('frontend/images/partner_logos'))
            : [];
        $teamMembers = \App\Models\TeamPartner::where('type', 'Member')->where('status', 'Active')->get();
        $pageBannerImage = asset('frontend/images/bg/titlebar-bg.jpg');

        $aboutUs = \App\Models\HomePage::where('section_type', 'about_us')->first();
        $mission  = \App\Models\AboutUs::find(1);
        $vision   = \App\Models\AboutUs::find(2);
        $goal     = \App\Models\AboutUs::find(3);

        return view('frontend.about-us', compact(
            'testimonials', 'partners', 'teamMembers', 'pageBannerImage',
            'aboutUs', 'mission', 'vision', 'goal'
        ));
    }

    public function ourHistory()
    {
        return view('frontend.our-history');
    }

    public function certificates()
    {
        return view('frontend.certificates');
    }

    public function gallery()
    {
        $galleries = \App\Models\Gallery::where('status', 'active')->get();
        return view('frontend.gallery', compact('galleries'));
    }

    public function blogs()
    {
        $blogs = \App\Models\Blog::where('status', 'Active')->orderBy('date', 'desc')->get();
        return view('frontend.blogs', compact('blogs'));
    }

    public function blogDetail($slug)
    {
        $blog     = \App\Models\Blog::where('slug', $slug)->firstOrFail();
        $previous = \App\Models\Blog::where('id', '<', $blog->id)->where('status', 'Active')->orderBy('id', 'desc')->first();
        $next     = \App\Models\Blog::where('id', '>', $blog->id)->where('status', 'Active')->orderBy('id', 'asc')->first();
        return view('frontend.blog-detail', compact('blog', 'previous', 'next'));
    }

    public function contactUs()
    {
        $generalSetting = \App\Models\GeneralSetting::first();
        $footerSetting = \Illuminate\Support\Facades\DB::table('footer_settings')->first();
        $countryContacts = \App\Models\CountryContact::where('status', 'Active')->orderBy('sort_order', 'asc')->get();

        return view('frontend.contact-us', [
            'generalSetting' => $generalSetting,
            'footerSetting' => $footerSetting,
            'countryContacts' => $countryContacts,
        ]);
    }

    public function contactSubmit(\Illuminate\Http\Request $request)
    {
        if ($request->filled('website_url')) {
            return redirect()->back()->with('success', 'Thank you for filling the form. Our team will contact you soon !!!');
        }

        $validated = $request->validate([
            'name' => 'required|string|min:2|max:120',
            'email' => 'required|email:rfc|max:255',
            'phone' => ['required', 'string', 'max:20', 'regex:/^[0-9+\-\s()]{7,20}$/'],
            'subject' => 'required|string|min:2|max:200',
            'message' => 'required|string|min:5|max:3000',
            'captcha_answer' => 'required|numeric',
        ], [
            'phone.regex' => 'Please enter a valid phone number (7 to 20 digits).',
        ]);

        if (!\App\Support\MathCaptcha::verify('contact', $request->input('captcha_answer'))) {
            return redirect()->back()
                ->withErrors(['captcha_answer' => 'Incorrect security answer. Please solve the math question again.'])
                ->withInput();
        }

        \App\Models\Contact::create([
            'name' => trim($validated['name']),
            'email' => trim($validated['email']),
            'phone' => trim($validated['phone']),
            'subject' => trim($validated['subject']),
            'message' => trim($validated['message']),
            'status' => 'New',
        ]);

        return redirect()->back()->with('success', 'Thank you for filling the form. Our team will contact you soon !!!');
    }

    public function jobApplicationSubmit(\Illuminate\Http\Request $request)
    {
        if ($request->filled('website_url')) {
            return redirect()->back()->with('success', 'Your application has been submitted successfully.');
        }

        $validated = $request->validate([
            'career_id' => 'required|integer|exists:careers,id',
            'name' => 'required|string|min:2|max:120',
            'email' => 'required|email:rfc|max:255',
            'phone' => ['required', 'string', 'max:20', 'regex:/^[0-9+\-\s()]{7,20}$/'],
            'resume' => 'required|file|mimes:pdf,doc,docx|max:2048',
            'captcha_answer' => 'required|numeric',
        ], [
            'phone.regex' => 'Please enter a valid phone number (7 to 20 digits).',
        ]);

        if (!\App\Support\MathCaptcha::verify('career', $request->input('captcha_answer'))) {
            return redirect()->back()
                ->withErrors(['captcha_answer' => 'Incorrect security answer. Please solve the math question again.'])
                ->withInput();
        }

        $data = [
            'career_id' => $validated['career_id'],
            'name' => trim($validated['name']),
            'email' => trim($validated['email']),
            'phone' => trim($validated['phone']),
            'status' => 'New',
        ];
        
        if ($request->hasFile('resume')) {
            $data['resume'] = $request->file('resume')->store('resumes', 'public');
        }
        
        \App\Models\JobApplication::create($data);

        return redirect()->back()->with('success', 'Your application has been submitted successfully.');
    }

    public function career()
    {
        $careers = \App\Models\Career::where('status', 'Active')->latest()->get();
        return view('frontend.career', compact('careers'));
    }

    public function exhibition()
    {
        $exhibitions = \App\Models\Exhibition::where('status', 'Active')->latest()->get();
        return view('frontend.exhibition', compact('exhibitions'));
    }

    public function exhibitionDetails($id)
    {
        $exhibition = \App\Models\Exhibition::findOrFail($id);
        return view('frontend.exhibition-details', compact('exhibition'));
    }
}
