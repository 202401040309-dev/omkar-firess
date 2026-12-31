<!doctype html>
<html lang="en"><head>
<meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1">
<meta name="theme-color" content="#b91620"><meta name="description" content="@yield('description','Omkar Fire & Safety Solution — engineered fire protection, audits, installations and maintenance.')">
<title>@yield('title','Omkar Fire & Safety Solution') | Omkar Fire & Safety</title>
<link rel="preconnect" href="https://fonts.googleapis.com"><link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Manrope:wght@400;500;600;700;800&display=swap" rel="stylesheet">
<link rel="icon" type="image/jpeg" href="{{ asset('assets/img/omkar-fire-logo.jpg') }}">\n<link rel="stylesheet" href="{{ asset('assets/css/style.css') }}"><link rel="stylesheet" href="{{ asset('assets/css/experience.css') }}">
</head><body>
<div class="topbar"><div class="wrap topbar-inner"><span>Fire prevention. Engineered protection. Trusted service.</span><div><a href="tel:+918411097878">+91 84110 97878</a><i></i><a href="mailto:pandurang.sawant@omkarfiresafety.com">Email our team</a></div></div></div>
<header class="header"><div class="wrap nav">
<a class="brand" href="{{ route('home') }}"><img class="brand-logo" src="{{ asset('assets/img/omkar-fire-logo.jpg') }}" alt="Omkar Fire logo"><span class="brand-text"><strong>OMKAR</strong><small>FIRE & SAFETY SOLUTION</small></span></a>
<button class="menu-toggle" aria-label="Toggle navigation" aria-expanded="false">☰</button>
<nav>
<a class="{{ request()->routeIs('home')?'active':'' }}" href="{{ route('home') }}">Home</a>
<a class="{{ request()->routeIs('about')?'active':'' }}" href="{{ route('about') }}">Company</a>
<a class="{{ request()->routeIs('services')?'active':'' }}" href="{{ route('services') }}">Solutions</a>
<a class="{{ request()->routeIs('systems')?'active':'' }}" href="{{ route('systems') }}">Systems</a>
<a class="{{ request()->routeIs('experience')?'active':'' }}" href="{{ route('experience') }}">Experience</a>
<a class="nav-cta" href="{{ route('contact') }}">Request a site visit <span>↗</span></a>
</nav></div></header>
@if(session('status'))<div class="flash wrap">{{ session('status') }}</div>@endif
<main>@yield('content')</main>
<footer class="footer"><div class="wrap footer-grid"><div><a class="brand footer-brand" href="{{ route('home') }}"><img class="brand-logo" src="{{ asset('assets/img/omkar-fire-logo.jpg') }}" alt="Omkar Fire logo"><span class="brand-text"><strong>OMKAR</strong><small>FIRE & SAFETY SOLUTION</small></span></a><p>Engineered fire protection for safer people, facilities and operations.</p></div><div><b>Explore</b><a href="{{ route('about') }}">Company</a><a href="{{ route('services') }}">Services</a><a href="{{ route('systems') }}">Systems</a><a href="{{ route('experience') }}">Experience</a></div><div><b>Contact</b><a href="tel:+918411097878">+91 84110 97878</a><a href="tel:+919049322067">+91 90493 22067</a><a href="mailto:pandurang.sawant@omkarfiresafety.com">Email us</a><a href="{{ route('contact') }}">Send an enquiry</a></div></div><div class="wrap footer-bottom">© {{ date('Y') }} Omkar Fire & Safety Solution. All rights reserved. <a href="{{ asset('assets/omkar-fire-license.pdf') }}" target="_blank">View licence ↗</a></div></footer>
<a class="floating-call" href="tel:+918411097878" aria-label="Call Omkar">☎</a>
<script src="{{ asset('assets/js/main.js') }}"></script><script src="{{ asset('assets/js/experience.js') }}"></script>
</body></html>