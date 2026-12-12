<?php

namespace App\Http\Controllers;

use App\Models\HeroSection;
use App\Models\AboutContent;
use App\Models\WebsiteGallery;
use App\Models\Testimonial;
use App\Models\Partner;
use App\Models\Service;
use App\Models\Teams;
use App\Models\ContactRequest;
use App\Mail\ContactRequestMail;
use App\Support\SpamGuard;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\RateLimiter;

class WebsiteController extends Controller
{
    /**
     * Display the homepage
     */
    public function home()
    {
        $heroSection = HeroSection::active()->ordered()->first();
        $aboutContents = AboutContent::active()->ordered()->get();
        $services = Service::active()->ordered()->take(6)->get();
        $galleries = WebsiteGallery::active()->ordered()->take(6)->get();
        $testimonials = Testimonial::active()->ordered()->get();
        $partners = Partner::active()->ordered()->get();

        return view('website.home', compact(
            'heroSection',
            'aboutContents',
            'services',
            'galleries',
            'testimonials',
            'partners'
        ));
    }

    /**
     * Display the about page
     */
    public function about()
    {
        $aboutContents = AboutContent::active()->ordered()->get();
        $team = Teams::all();

        return view('website.about', compact('aboutContents', 'team'));
    }

    /**
     * Display the services page
     */
    public function services()
    {
        $services = Service::active()->ordered()->get();
        $featuredServices = Service::active()->featured()->ordered()->get();

        return view('website.services', compact('services', 'featuredServices'));
    }

    /**
     * Display the portfolio/gallery page
     */
    public function portfolio()
    {
        $galleries = WebsiteGallery::active()->ordered()->paginate(12);

        // Get categories for filtering
        $categories = [
            'projects' => 'Projects',
            'team' => 'Team',
            'office' => 'Office',
            'events' => 'Events',
        ];

        return view('website.portfolio', compact('galleries', 'categories'));
    }

    /**
     * Display the contact page
     */
    public function contact()
    {
        return view('website.contact');
    }

    /**
     * Handle contact form submission
     */
    public function contactSubmit(Request $request)
    {
        $thanks = 'Thank you for your message! We will get back to you within 24 hours.';

        // Rate limit: at most 3 messages per IP address every 10 minutes.
        $rateKey = 'contact-form:' . $request->ip();
        if (RateLimiter::tooManyAttempts($rateKey, 3)) {
            $minutes = (int) ceil(RateLimiter::availableIn($rateKey) / 60);

            return redirect()->back()->withInput()->withErrors([
                'message' => "You've sent several messages recently. Please try again in {$minutes} minute(s).",
            ]);
        }
        RateLimiter::hit($rateKey, 600);

        // Bot checks: honeypot, timing, gibberish names, dot-stuffed Gmail, link spam.
        if ($reason = SpamGuard::check($request)) {
            if ($reason === SpamGuard::REASON_EXPIRED) {
                return redirect()->back()->withInput()->withErrors([
                    'message' => 'This form was open for too long. Please press Send again.',
                ]);
            }

            Log::info('Contact form spam blocked', [
                'reason' => $reason,
                'ip' => $request->ip(),
                'email' => $request->input('email'),
            ]);

            // Pretend it worked so bots get no signal to adapt.
            return redirect()->back()->with('success', $thanks);
        }

        $validated = $request->validate([
            'name' => 'required|string|min:2|max:100',
            'email' => 'required|email:rfc,dns|max:255',
            'phone' => 'nullable|string|max:20',
            'company' => 'nullable|string|max:255',
            'subject' => 'required|string|max:255',
            'message' => 'required|string|min:10|max:5000',
        ]);

        // Ignore exact repeats of a message already received in the last 24 hours.
        $isDuplicate = ContactRequest::where('email', $validated['email'])
            ->where('message', $validated['message'])
            ->where('created_at', '>=', now()->subDay())
            ->exists();

        if ($isDuplicate) {
            return redirect()->back()->with('success', $thanks);
        }

        // Save to database
        $contactRequest = ContactRequest::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'phone' => $validated['phone'] ?? null,
            'company' => $validated['company'] ?? null,
            'subject' => $validated['subject'],
            'message' => $validated['message'],
            'ip_address' => $request->ip(),
            'user_agent' => $request->userAgent(),
        ]);

        // Send email notification. The message is already saved, so a mail
        // outage must not show the visitor an error page.
        try {
        Mail::to('meshackstev@gmail.com')->send(new ContactRequestMail($contactRequest));
        } catch (\Throwable $e) {
            Log::error('Contact form notification email failed', ['error' => $e->getMessage()]);
        }

        return redirect()->back()->with('success', $thanks);
    }
}
