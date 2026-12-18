<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>A+ Studio</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Manrope:wght@400;600;700;800&display=swap">
    <link rel="stylesheet" href="{{ template_asset('css/ziza.css') }}">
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
        </div>
    </header>

    <main id="top">
        <section class="hero">
            <div class="wrap hero">
                <div class="hero-copy">
                    <h1>A Digital Product Agency</h1>
                    <p class="lede">Leading digital agency with solid design and development expertise. We build readymade websites, mobile applications, and elaborate online business services.</p>
                    <a class="btn" href="#contact">Contact Now</a>
                </div>
                <img class="hero-photo" src="{{ template_asset('img/office.jpg') }}" alt="">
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
                    <h2>How can we help your Business ?</h2>
                    <p class="lede">We build readymade websites, mobile applications, and elaborate online business services.</p>
                </div>
                <div class="cards">
                    <article class="card">
                        <div class="icon icon-blue" aria-hidden="true">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><rect x="3" y="4" width="18" height="12" rx="2"/><path d="M8 20h8M12 16v4"/></svg>
                        </div>
                        <h3>Business Idea Planning</h3>
                        <p>We present you a proposal and discuss niffty-gritty like</p>
                    </article>
                    <article class="card">
                        <div class="icon icon-gold" aria-hidden="true">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><rect x="3" y="6" width="18" height="13" rx="2"/><path d="M3 10h18"/></svg>
                        </div>
                        <h3>Financial Planning System</h3>
                        <p>Protocols apart from aengage models, pricing billing</p>
                    </article>
                    <article class="card">
                        <div class="icon icon-pink" aria-hidden="true">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M8 8l-4 4 4 4M16 8l4 4-4 4"/></svg>
                        </div>
                        <h3>Development Website and App</h3>
                        <p>Communication protocols apart from engagement models</p>
                    </article>
                    <article class="card">
                        <div class="icon icon-green" aria-hidden="true">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M4 19V9M10 19V5M16 19v-7M22 19H2"/></svg>
                        </div>
                        <h3>Market Analysis Project</h3>
                        <p>Protocols apart from aengage models, pricing billing</p>
                    </article>
                </div>
            </div>
        </section>

        <section class="story" id="project">
            <div class="wrap story">
                <div class="video">
                    <img src="{{ template_asset('img/video.jpg') }}" alt="">
                    <span class="play" aria-hidden="true"></span>
                </div>
                <div>
                    <h2>Great Digital Product Agency since 2016</h2>
                    <p class="lede">Our Business Plan is a written document describing a company's core business activites, Objectives, and how it plans to achieve its goals. Our goal is to provide our client high quality Product with modern idea accordingly their budgets and according thir reuirements.</p>
                </div>
            </div>
        </section>

        <section class="say" id="blog">
            <div class="wrap">
                <h2>What our happy client say</h2>
                <p class="muted">Several selected clients, who already believe in our service.</p>
            </div>
            <div class="wrap quote-row">
                <img class="portrait" src="{{ template_asset('img/matthew.jpg') }}" alt="">
                <div class="quote">
                    <h3>Matthew Paul</h3>
                    <p>Perfect, very good job! Thank you for the amazing design and work. Really impressed with the high quality and quick turnaround time. Highly recommend.</p>
                </div>
                <div class="faces" aria-hidden="true">
                    <img src="{{ template_asset('img/faces/1.jpg') }}" alt="">
                    <img src="{{ template_asset('img/faces/2.jpg') }}" alt="">
                    <img src="{{ template_asset('img/faces/3.jpg') }}" alt="">
                    <img src="{{ template_asset('img/faces/4.jpg') }}" alt="">
                    <img src="{{ template_asset('img/faces/5.jpg') }}" alt="">
                    <img src="{{ template_asset('img/faces/6.jpg') }}" alt="">
                </div>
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
    </footer>
</body>
</html>
