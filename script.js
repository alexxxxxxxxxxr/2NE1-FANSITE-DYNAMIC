document.addEventListener('DOMContentLoaded', function () {

    // nAVIGATION (para sticky)
    const nav    = document.querySelector('.header_nav');
    const banner = document.querySelector('.banner_head');

    if (nav && banner) {
        let bannerHeight = banner.offsetHeight;

        window.addEventListener('resize', function () {
            bannerHeight = banner.offsetHeight;
        });

        window.addEventListener('scroll', function () {
            if (window.scrollY > bannerHeight) {
                nav.classList.add('sticky');
            } else {
                nav.classList.remove('sticky');
            }
        });
    }

    // Reveal on Scroll
    const revealElements = document.querySelectorAll('.reveal');
    if (revealElements.length > 0) {
        const revealObserver = new IntersectionObserver(function (entries) {
            entries.forEach(function (entry) {
                if (entry.isIntersecting) {
                    entry.target.classList.add('active');
                }
            });
        }, { threshold: 0.1 });

        revealElements.forEach(function (el) {
            revealObserver.observe(el);
        });
    }

    // Fun Facts (Home page)
    const isSubfolder = window.location.pathname.includes('/display_page/');
    const pathPrefix = isSubfolder ? '' : 'display_page/';

    const facts = [
        { text: "2NE1 debuted on May 6, 2009 with 'Fire', instantly making them K-pop icons.", cta: "Watch the MV", url: "https://www.youtube.com/watch?v=49AfuuRbgGo" },
        { text: "2NE1 won the MTV EMA for Best Worldwide Act in 2011.", cta: "See their awards", url: "https://yg-life.com/archives/73299?lang=en" },
        { text: "'I Am the Best' was used in the Guardians of the Galaxy Vol. 2 trailer.", cta: "Watch the MV", url: "https://www.youtube.com/watch?v=j7_lSP8Vc3o" },
        { text: "2NE1 had a surprise reunion performance at Coachella 2022 after 6 years apart.", cta: "Watch the reunion", url: "https://www.youtube.com/watch?v=5HqHGYqyFLc" },
        { text: "Minzy was only 15 years old when 2NE1 debuted in 2009.", cta: "Watch their debut", url: "https://www.youtube.com/watch?v=49AfuuRbgGo" },
        { text: "The group name '2NE1' means 'New Evolution of the 21st Century'.", cta: "Meet the Members", url: pathPrefix + "members_pub.php" },
        { text: "2NE1 was the first K-pop girl group to perform at Coachella in 2022.", cta: "Check Events", url: pathPrefix + "events_pub.php" },
    ];

    const textEl = document.getElementById('funfact_text');
    const ctaEl  = document.getElementById('funfact_cta');

    if (textEl && ctaEl) {
        function showFact() {
            const random = facts[Math.floor(Math.random() * facts.length)];
            textEl.style.animation = 'none';
            setTimeout(function () {
                textEl.textContent = random.text;
                ctaEl.textContent  = random.cta;
                ctaEl.href         = random.url;
                ctaEl.target       = '_blank';
                ctaEl.rel          = 'noopener noreferrer';
                textEl.style.animation = 'fadeIn 0.6s ease-in-out';
            }, 50);
        }

        showFact();
        setInterval(showFact, 8000);
    }

    // Members Page - Photocards (Flip on hover)
    const memberWrappers = document.querySelectorAll('.member_card_wrapper');
    memberWrappers.forEach(function (wrapper) {
        wrapper.addEventListener('click', function () {
            const card = wrapper.querySelector('.member_card');
            if (card) card.classList.toggle('flipped');
        });
    });

});