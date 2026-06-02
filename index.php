<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Neighbour Donation System</title>
        <link rel="stylesheet" href="assets/css/home.css?v=20260519-legal">
    <link rel="stylesheet" href="assets/css/footer.css?v=20260519">
    <link rel="stylesheet" href="assets/css/header.css?v=20260520-responsiveaudit">
</head>
<body>
    <?php $basePath = ''; $activePage = 'home'; include __DIR__ . '/includes/header.php'; ?>

    <main id="home">
        <section class="hero">
            <div class="container">
                <div class="hero-content">
                    <h1>Share What You Can,<br>Care For Your Neighbour</h1>
                    <p>Join our community to donate useful items or request what you need. Together, we can help each other.</p>
                    <div class="hero-actions">
                        <a class="btn btn-primary" href="login.php">Donate Now</a>
                        <a class="btn btn-secondary" href="login.php">Request Item</a>
                    </div>
                </div>
            </div>
        </section>

        <section class="section" aria-label="Donation options">
            <div class="container feature-grid">
                <article class="feature-card">
                    <div class="icon-circle" aria-hidden="true">
                        <svg viewBox="0 0 24 24"><path d="M7 11v8"></path><path d="M17 11v8"></path><path d="M7 13h10"></path><path d="M5 10c0-2 1.5-3.5 3.5-3.5 1.3 0 2.4.7 3 1.8.6-1.1 1.7-1.8 3-1.8C16.5 6.5 18 8 18 10c0 3.5-6.5 7-6.5 7S5 13.5 5 10Z"></path></svg>
                    </div>
                    <div>
                        <h3>Donate Items</h3>
                        <p>Donate items you no longer need and help someone in your community.</p>
                        <div class="small-line"></div>
                    </div>
                </article>

                <article class="feature-card">
                    <div class="icon-circle" aria-hidden="true">
                        <svg viewBox="0 0 24 24"><path d="M6 8h12l-1 11H7L6 8Z"></path><path d="M9 8a3 3 0 0 1 6 0"></path><path d="M9 13h6"></path></svg>
                    </div>
                    <div>
                        <h3>Request Items</h3>
                        <p>Request items you need from generous donors in your neighbourhood.</p>
                        <div class="small-line"></div>
                    </div>
                </article>

                <article class="feature-card">
                    <div class="icon-circle" aria-hidden="true">
                        <svg viewBox="0 0 24 24"><path d="M16 11a4 4 0 1 0-8 0"></path><path d="M4 20a6 6 0 0 1 16 0"></path><path d="M18 8a3 3 0 0 1 3 3"></path><path d="M3 11a3 3 0 0 1 3-3"></path></svg>
                    </div>
                    <div>
                        <h3>Help Community</h3>
                        <p>Be a part of a kind and supportive community that cares for each other.</p>
                        <div class="small-line"></div>
                    </div>
                </article>
            </div>
        </section>

        <section id="about" class="section section-soft">
            <div class="container split">
                <div class="split-copy">
                    <p class="eyebrow">About Us</p>
                    <h2>A simple platform for neighbours who want to help.</h2>
                    <p>Neighbour Donation System connects people who have useful items with people who need them. It keeps donation and request activity easy to manage for donors, receivers and admins.</p>
                </div>
                <div class="about-panel" aria-label="Community highlights">
                    <div class="mini-card">
                        <strong>Easy</strong>
                        <span>Register, add donations and manage requests without confusion.</span>
                    </div>
                    <div class="mini-card">
                        <strong>Local</strong>
                        <span>Focused on helping people around your own neighbourhood.</span>
                    </div>
                    <div class="mini-card">
                        <strong>Useful</strong>
                        <span>Clothes, books, household items and more can find a new home.</span>
                    </div>
                    <div class="mini-card">
                        <strong>Trusted</strong>
                        <span>Admin controls help keep users, donations and requests organized.</span>
                    </div>
                </div>
            </div>
        </section>

        <section id="how-it-works" class="section">
            <div class="container">
                <div class="section-head">
                    <p class="eyebrow">How It Works</p>
                    <h2>Give or receive support in three clear steps.</h2>
                    <p>The homepage guides users directly toward donation and request flows while keeping the process friendly and simple.</p>
                </div>
                <div class="steps">
                    <article class="step-card">
                        <h3>Create Account</h3>
                        <p>Register as a user and login to access your dashboard.</p>
                    </article>
                    <article class="step-card">
                        <h3>Add or Request</h3>
                        <p>Donors can list available items, and receivers can send item requests.</p>
                    </article>
                    <article class="step-card">
                        <h3>Connect Locally</h3>
                        <p>Approved requests help the right items reach the right people faster.</p>
                    </article>
                </div>
            </div>
        </section>

        <section id="get-involved" class="section section-soft">
            <div class="container">
                <div class="contact-band">
                    <div class="contact-copy">
                        <p class="eyebrow">Get Involved</p>
                        <h2>Ready to share something useful today?</h2>
                        <p>Start by donating an item or requesting what you need. Every small act can make life easier for someone nearby.</p>
                    </div>
                    <div class="contact-actions">
                        <a class="btn btn-secondary" href="login.php">Donate Now</a>
                        <a class="btn btn-primary" href="register.php">Join Community</a>
                    </div>
                </div>
            </div>
        </section>

        <section class="section faq-section" aria-label="Frequently asked questions">
            <div class="container faq-wrap">
                <div class="section-head">
                    <p class="eyebrow">FAQ</p>
                    <h2>Frequently Asked Questions</h2>
                    <p>Find quick answers about how NDS works for donors, receivers and admins.</p>
                </div>

                <div class="faq-list">
                    <article class="faq-item is-open">
                        <button class="faq-question" type="button" aria-expanded="true">
                            <span>What is the Neighbour Donation System?</span>
                            <span class="faq-icon" aria-hidden="true"></span>
                        </button>
                        <div class="faq-answer" style="max-height: 220px;">
                            <div class="faq-answer-inner">
                                <p>The Neighbour Donation System is a platform where people can donate unused items to others nearby who may need them. It helps communities share useful items easily while reducing waste and promoting helping behavior.</p>
                            </div>
                        </div>
                    </article>

                    <article class="faq-item">
                        <button class="faq-question" type="button" aria-expanded="false">
                            <span>Who can use this platform?</span>
                            <span class="faq-icon" aria-hidden="true"></span>
                        </button>
                        <div class="faq-answer">
                            <div class="faq-answer-inner">
                                <p>The platform is designed for two main users: Donors and Receivers. Donors can upload unused items for donation, while receivers can browse and request available items easily. Every activity is monitored by the admin to reduce fake listings, scams, and misuse, making the platform safer and more trustworthy.</p>
                            </div>
                        </div>
                    </article>

                    <article class="faq-item">
                        <button class="faq-question" type="button" aria-expanded="false">
                            <span>How can I request a donation item?</span>
                            <span class="faq-icon" aria-hidden="true"></span>
                        </button>
                        <div class="faq-answer">
                            <div class="faq-answer-inner">
                                <p>Simply browse the available donation items, choose the item you need, and send a request through the platform. Once your request is reviewed and approved, you can safely connect for item pickup in a simple and secure way.</p>
                            </div>
                        </div>
                    </article>

                    <article class="faq-item">
                        <button class="faq-question" type="button" aria-expanded="false">
                            <span>Is this platform safe to use?</span>
                            <span class="faq-icon" aria-hidden="true"></span>
                        </button>
                        <div class="faq-answer">
                            <div class="faq-answer-inner">
                                <p>Yes, the platform is designed to provide a safe and transparent donation experience. All donation activities and requests are reviewed by the admin to help prevent fake users, spam, and suspicious activity.</p>
                            </div>
                        </div>
                    </article>

                    <article class="faq-item">
                        <button class="faq-question" type="button" aria-expanded="false">
                            <span>Why should I use this platform instead of social media or OLX?</span>
                            <span class="faq-icon" aria-hidden="true"></span>
                        </button>
                        <div class="faq-answer">
                            <div class="faq-answer-inner">
                                <p>Unlike random social media groups or selling platforms, this system is specially created for genuine donations. It provides a more organized, secure, and trustworthy experience where people can help others without worrying about scams or fake listings.</p>
                            </div>
                        </div>
                    </article>
                </div>
            </div>
        </section>
    </main>
    <?php $basePath = ''; include __DIR__ . '/includes/footer.php'; ?>
    <script src="assets/js/home.js?v=20260519-faq"></script>
    <script src="assets/js/header.js?v=20260519"></script>
</body>
</html>

