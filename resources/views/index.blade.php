<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>A+ Studio</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Manrope:wght@400;600;700;800&display=swap">
    <link rel="stylesheet" href="{{ template_asset('css/ziza.css') }}?v=3">
</head>
<body class="Ziza">
    <header class="site-header">
        <div class="wrap">
            <a class="wordmark" href="#top">A+ Studio</a>
            <nav class="nav" aria-label="Primary">
                <a href="#top">Home</a>
                <a href="#work">What We Do</a>
                <a href="#service">Service</a>
                <a href="#project">Project</a>
                <a href="#blog">Blog</a>
                <a href="#contact">Contact</a>
            </nav>
            <button class="nav-toggle" type="button" aria-label="Menu" aria-expanded="false"><span></span></button>
        </div>
    </header>

    <main id="top">
        <section class="hero">
            <div class="wrap hero">
                <div class="hero-copy">
                    <img class="hero-dots" src="{{ template_asset('img/dots-ornament.png') }}" alt="">
                    <h1>A Digital Product Agency</h1>
                    <p class="lede">Leading digital agency with solid design and development expertise. We build readymade websites, mobile applications, and elaborate online business services.</p>
                    <a class="btn" href="#contact">Contact Now</a>
                </div>
                <div class="hero-visual">
                    <span class="blue-disc" aria-hidden="true"></span>
                    <span class="cream hero-cream" aria-hidden="true"></span>
                    <span class="arc hero-arc" aria-hidden="true"><i></i></span>
                    <img class="hero-photo" src="{{ template_asset('img/hero-win.jpg') }}" alt="A man presenting to people on a leather couch beside a gold lamp, with a wall that reads WIN">
                </div>
            </div>
        </section>

        <section class="clients" id="work">
            <div class="wrap client-row">
                <div>
                    <h2>Our Client</h2>
                    <p class="muted">Several selected clients, who already believe in our service.</p>
                </div>
                <p class="logo logo-google" aria-label="Google"><span>G</span><span>o</span><span>o</span><span>g</span><span>l</span><span>e</span></p>
                <p class="logo logo-airbnb">airbnb</p>
                <p class="logo" aria-label="Uber Eats"><span>Uber</span> <span class="logo-eats">Eats</span></p>
                <p class="logo logo-amazon">amazon</p>
            </div>
        </section>

        <section class="services" id="service">
            <div class="wrap services">
                <div>
                    <h2>How can we help your Business?</h2>
                    <p class="lede">We build readymade websites, mobile applications, and elaborate online business services.</p>
                </div>
                <div class="cards">
                    <article class="card">
                        <div class="icon icon-blue" aria-hidden="true">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><rect x="3" y="4" width="18" height="12" rx="2"/><path d="M8 20h8M12 16v4"/></svg>
                        </div>
                        <h3>Business Idea Planning</h3>
                        <p>We present a clear proposal and work through the nitty-gritty of your idea together.</p>
                    </article>
                    <article class="card">
                        <div class="icon icon-gold" aria-hidden="true">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><rect x="3" y="6" width="18" height="13" rx="2"/><path d="M3 10h18"/></svg>
                        </div>
                        <h3>Financial Planning System</h3>
                        <p>Transparent pricing and billing models built around your budget.</p>
                    </article>
                    <article class="card">
                        <div class="icon icon-pink" aria-hidden="true">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M8 8l-4 4 4 4M16 8l4 4-4 4"/></svg>
                        </div>
                        <h3>Development Website and App</h3>
                        <p>We design and build fast, reliable websites and mobile apps.</p>
                    </article>
                    <article class="card">
                        <div class="icon icon-green" aria-hidden="true">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M4 19V9M10 19V5M16 19v-7M22 19H2"/></svg>
                        </div>
                        <h3>Market Analysis Project</h3>
                        <p>Research and insight to help you understand your market and competitors.</p>
                    </article>
                </div>
            </div>
        </section>

        <section class="story" id="project">
            <div class="wrap story">
                <div class="video">
                    <span class="cream video-cream" aria-hidden="true"></span>
                    <iframe title="Microweber CMS and Website Builder" src="https://www.youtube.com/embed/EKiaLcZkReM" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" allowfullscreen></iframe>
                </div>
                <div class="story-copy">
                    <h2>Great Digital Product Agency since 2016</h2>
                    <p class="lede">Our business plan is a written document describing a company's core business activities, objectives, and how it plans to achieve its goals. Our goal is to provide our clients high quality products with modern ideas that fit their budgets and meet their requirements.</p>
                </div>
            </div>
        </section>

        <section class="say" id="blog">
            <div class="wrap">
                <h2>What our happy clients say</h2>
                <p class="muted">Several selected clients, who already believe in our service.</p>
            </div>
            <div class="wrap quote-row">
                <div class="portrait-wrap">
                    <span class="cream portrait-cream" aria-hidden="true"></span>
                    <img class="portrait-dots" src="{{ template_asset('img/dots-field.png') }}" alt="">
                    <img class="portrait" src="{{ template_asset('img/matthew-hat.jpg') }}" alt="Matthew Paul wearing a black hat">
                    <span class="arc portrait-arc" aria-hidden="true"><i></i></span>
                </div>
                <div class="quote">
                    <h3>Matthew Paul</h3>
                    <p>Perfect, very good job! Thank you for the amazing design and work. Really impressed with the high quality and quick turnaround time. Highly recommend.</p>
                </div>
                <img class="faces" src="{{ template_asset('img/faces-cluster.png') }}" alt="Client portraits, with one large blue portrait and a pale yellow disc">
            </div>
        </section>

        <section class="newsletter" id="contact">
            <div class="wrap">
                <div class="news-panel">
                    <div class="news-copy">
                        <h2>Subscribe Newsletter</h2>
                        <p class="muted">I will update good news and promotion service not spam</p>
                    </div>
                    <form class="news-form" action="#" method="post">
                        <input type="email" name="email" placeholder="Enter your email address..." aria-label="Email address">
                        <button class="btn" type="button">Contact Now</button>
                    </form>
                </div>
            </div>
        </section>
    </main>

    <footer class="site-footer">
        <div class="wrap">
            <div>
                <h2>A+ Studio</h2>
                <p>Leading digital agency with solid design and development expertise. We build readymade websites, mobile applications, and elaborate online business services.</p>
                <div class="social">
                    <a href="https://facebook.com/" aria-label="Facebook" target="_blank" rel="noopener"><svg viewBox="0 0 24 24" aria-hidden="true"><path fill="currentColor" d="M15.1 8.5H13V7.1c0-.5.3-.6.6-.6H15V4h-2.1C10.7 4 10 5.4 10 7v1.5H8.5V11H10v9h3v-9h2l.1-2.5z"/></svg></a>
                    <a href="https://twitter.com/" aria-label="Twitter" target="_blank" rel="noopener"><svg viewBox="0 0 24 24" aria-hidden="true"><path fill="currentColor" d="M19.6 7.3c.5-.3.8-.8.9-1.3-.5.3-1 .5-1.6.6A2.3 2.3 0 0 0 14.6 9c0 .2 0 .4.1.5-1.9-.1-3.6-1-4.7-2.4-.2.3-.3.7-.3 1.1 0 .8.4 1.5 1 1.9-.4 0-.8-.1-1.1-.3v.1c0 1.1.8 2 1.8 2.3-.2.1-.4.1-.7.1-.1 0-.3 0-.4 0 .3.9 1.1 1.5 2.1 1.6A4.6 4.6 0 0 1 6 15.6 6.5 6.5 0 0 0 9.5 16.6c4.2 0 6.5-3.5 6.5-6.5v-.3c.4-.3.8-.7 1.1-1.2-.4.2-.9.3-1.5.4z"/></svg></a>
                    <a href="https://linkedin.com/" aria-label="LinkedIn" target="_blank" rel="noopener"><svg viewBox="0 0 24 24" aria-hidden="true"><path fill="currentColor" d="M6.5 9H4V20h2.5V9zM5.2 4C4.4 4 3.8 4.6 3.8 5.4s.6 1.4 1.4 1.4 1.4-.6 1.4-1.4S6 4 5.2 4zM20 20h-2.5v-5.6c0-1.6-.6-2.4-1.6-2.4-1.1 0-1.7.8-1.7 2.4V20H11.7V9h2.4v1.5c.4-.7 1.3-1.7 3.1-1.7 2.1 0 3.8 1.4 3.8 4.4V20z"/></svg></a>
                </div>
            </div>
            <div>
                <h3>What We Do</h3>
                <ul>
                    <li>Web Design</li>
                    <li>App Design</li>
                    <li>Social Media Manage</li>
                    <li>Market Analysis Project</li>
                </ul>
            </div>
            <div>
                <h3>Company</h3>
                <ul>
                    <li>About Us</li>
                    <li>Career</li>
                    <li>Team</li>
                    <li>Become Investor</li>
                </ul>
            </div>
            <div>
                <h3>Support</h3>
                <ul>
                    <li>FAQ</li>
                    <li>Policy</li>
                    <li>Business</li>
                    <li>Services</li>
                </ul>
            </div>
            <div>
                <h3>Contact</h3>
                <ul>
                    <li>WhatsApp</li>
                    <li>Support 24</li>
                    <li>Call Us</li>
                    <li>Questions</li>
                </ul>
            </div>
        </div>
        <div class="copy-row">
            <small>© All Rights Reserved. Your Website Design</small>
            <small><a href="https://microweber.org/" title="Website Builder">Website Builder</a> by <a href="https://microweber.org" target="_blank" rel="noopener">Microweber</a></small>
        </div>
    </footer>
    <script>
        document.querySelector('.nav-toggle').addEventListener('click', function () {
            var nav = document.querySelector('.nav');
            var open = nav.classList.toggle('open');
            this.setAttribute('aria-expanded', open ? 'true' : 'false');
        });
    </script>
<script>
/* mw-menu-close */
(function () {
    var root = document.querySelector('.site-header');
    var btn = document.querySelector('.nav-toggle');
    var nav = document.querySelector('.nav');
    if (!root || !nav) return;
    function isOpen() { return nav.classList.contains('open'); }
    function closeMenu() {
        nav.classList.remove('open');
        if (btn) {
            btn.setAttribute('aria-expanded', 'false');
            btn.setAttribute('aria-label', 'Menu');
        }
    }
    root.addEventListener('click', function (event) {
        if (event.target.closest('a')) closeMenu();
    });
    document.addEventListener('keydown', function (event) {
        if (event.key === 'Escape') closeMenu();
    });
    document.addEventListener('click', function (event) {
        if (!isOpen()) return;
        if (root.contains(event.target)) return;
        closeMenu();
    });
    if (btn) {
        btn.addEventListener('click', function () {
            var open = isOpen();
            btn.setAttribute('aria-expanded', open ? 'true' : 'false');
            btn.setAttribute('aria-label', open ? 'Close menu' : 'Menu');
        });
    }
})();
</script>

</body>
</html>
