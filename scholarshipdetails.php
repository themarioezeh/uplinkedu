    <!DOCTYPE html>
    <html lang="en">
        <head>
            <meta charset="UTF-8" />
            <meta name="viewport" content="width=device-width, initial-scale=1.0" />
            <title>Learn & Earn Scholarship</title>
            <style>
                html {
                    height: auto;
                    overflow-x: hidden;
                    font-size: clamp(10px, 1vw, 15px);
                }
                * {
                    margin: 0;
                    padding: 0;
                    box-sizing: border-box;
                }

                body {
                    font-family: Arial, sans-serif;
                    background: white;
                    margin: 0;
                    padding: 0;
                    overflow-x: hidden;
                }

                .container {
                    max-width: 210mm;
                    padding: 10px;
                    background: transparent;
                    margin: auto;
                    box-sizing: border-box;
                }

                /* Desktop PDF Layout override */
                .force-desktop-layout {
                    width: 210mm !important;
                    min-height: 297mm !important;
                    height: auto !important;
                    max-width: none !important;
                    overflow: visible !important;
                    background: white !important;
                    box-sizing: border-box !important;
                }

                .header {
                    display: flex;
                    flex-wrap: wrap;
                    align-items: center;
                    justify-content: space-between;
                }

                .hleft-box, .hright-box {
                    flex: 1 1 300px;
                    padding: 15px;
                    box-sizing: border-box;
                }

                .logo {
                    width: 100%;
                    max-width: 350px;
                    height: auto;
                    display: block;
                    margin: 0;
                    margin-left: auto;
                    margin-right: auto;
                }

                .banner {
                    width: 100%;
                    height: 160px;
                    border: 3px solid #f05e23;
                    min-width: 300px;
                    box-sizing: border-box;
                }

                .congrats {
                    color: #f25c2b;
                    font-size: 20px;
                    text-align: center;
                    font-weight: bold;
                }

                .highlight {
                    color: #f25c2b;
                    font-weight: normal;
                }

                .section-title {
                    color: #0056c7;
                    font-weight: bold;
                    margin-top: 20px;
                    text-align: center;
                    font-size: 20px;
                }

                .scholar {
                    font-size: 15px;
                    margin: 8px 0;
                    text-align: center;
                    margin-top: 30px;
                    margin-bottom: 50px;
                }

                .scholargrade {
                    font-size: 17px;
                    text-align: center;
                    margin-top: 10px;
                    margin-bottom: 10px;
                    color: #0056c7;
                    font-weight: 900;
                }

                .save-button {
                    background: #bdbdbd;
                    margin: 20px 0 0 auto;
                    padding: 10px 20px;
                    font-weight: bold;
                    border: 1px solid #999;
                    border-radius: 4px;
                    cursor: pointer;
                    display: block;
                }

                .bottom-section {
                    display: flex;
                    flex-wrap: wrap;
                    gap: 10px;
                    margin-top: 20px;
                }

                .left-box, .right-box {
                    flex: 1 1 300px;
                    padding: 15px;
                    box-sizing: border-box;
                }

                .orange-box {
                    background-color: #f26328;
                    color: white;
                    padding: 15px;
                    border-radius: 10px;
                }

                .app-btn {
                    margin-top: 10px;
                    display: inline-block;
                    background: #fff;
                    color: #f26328;
                    padding: 8px 14px;
                    border-radius: 4px;
                    font-weight: bold;
                    text-decoration: none;
                }

                .blue-btn {
                    margin-top: 20px;
                    background-color: #004da8;
                    color: #fff;
                    padding: 15px;
                    text-align: center;
                    border-radius: 6px;
                    font-weight: bold;
                    text-decoration: none;
                }

                .footer {
                    font-size: 12px;
                    text-align: center;
                    margin-top: 25px;
                }

                .app-download {
                    width: 30%;
                    display: flex;
                    align-items: center;
                    justify-content: center;
                    height: 120px;
                    border-radius: 50%;
                    background: white;
                    border: 2px dashed #fff;
                    width: 120px;
                    margin: 10px auto;
                    color: #f37021;
                    font-weight: bold;
                }

                .orag-box{
                    display: flex;
                    flex-wrap: wrap;
                    align-items: center;
                    justify-content: space-between;
                }

                .app-download-text{
                    width: 40%;
                }

                @media screen and (max-width: 600px) {
                    .container {
                        width: 100% !important;
                        min-height: auto !important;
                        padding: 10px !important;
                    }

                    .banner {
                        width: 100%;
                    }

                    .left-box, .right-box {
                        flex: 1 1 100%;
                    }

                    .hleft-box, .hright-box {
                        flex: 1 1 100%;
                    }
                    .header {
                        flex-direction: column;
                        align-items: center;
                    }

                    .logo {
                        margin: 0 auto;
                        display: block;
                    }

                    .save-button {
                        margin-left: auto;
                        margin-right: 0;
                    }
                }

                @media print {
                    .body, .container {
                        width: 210mm !important;
                        height: 297mm !important;
                        zoom: 1;
                    }

                    * {
                        -webkit-print-color-adjust: exact !important;
                        print-color-adjust: exact !important;
                    }
                }
            </style>
            <script src="https://cdnjs.cloudflare.com/ajax/libs/html2pdf.js/0.10.1/html2pdf.bundle.min.js" defer></script>
            <script src="https://cdn.jsdelivr.net/npm/canvas-confetti@1.6.0/dist/confetti.browser.min.js"></script>
            <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
            <script>
                function downloadPDF() {
                    window.scrollTo(0, 0);

                    const container = document.getElementById("container");
                    container.classList.add("force-desktop-layout");

                    setTimeout(() => {
                        const opt = {
                            margin: 0,
                            filename: 'scholarship_statement.pdf',
                            image: {type: 'jpeg', quality: 1},
                            html2canvas: {
                                scale: 2,
                                useCORS: true,
                                scrollY: 0
                            },
                            jsPDF: {
                                unit: 'mm',
                                format: 'a4',
                                orientation: 'portrait'
                            }
                        };

                        html2pdf().set(opt).from(container).save().then(() => {
                            container.classList.remove("force-desktop-layout");
                        });
                    }, 300);
                }
            </script>
        </head>
        <body>
        <style>
    .navbar-dv,
    .mob-view {
        display: none;
    }

    .navbar {
        display: flex;
        justify-content: space-between;
        align-items: flex-start;
        flex-wrap: wrap;
        padding: 1rem;
        background-color: white;
        gap: clamp(0.3rem, 1vw, 1.5rem);
        box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1);
        height: clamp(4.2rem, 10vw, 6.3rem);
    }

    .logo img {
        height: 3rem;
        max-width: 100%;
    }

    .menu {
        display: flex;
        flex-wrap: wrap;
        gap: clamp(1rem, 2vw, 2rem);
        flex: 1 1 300px;
        min-width: 200px;
        height: 50px;
        justify-content: center; /* horizontally center */
        align-items: center;
    }

    .menu-item {
        position: relative;
    }

    .menu-item a {
        text-decoration: none;
        color: #005baa;
        font-weight: bold;
        font-size: 1.1rem;
    }

    .dropdown {
        display: none;
        position: absolute;
        box-shadow: 0 2px 8px rgba(0,0,0,0.1);
        z-index: 100;
        min-width: 15rem;
        background-color: white;
    }

    .dropdown a {
        background-color: #006cb9;
        display: block;
        padding: 0.6rem 1rem;
        color: white;
        text-decoration: none;
        font-size: 0.95rem;
        font-weight: normal;
        margin-bottom: .06rem;
    }

    .dropdown a:last-child {
        margin-bottom: 0;
    }

    .menu-item .dropdown a:hover {
        background-color: #f0f0f0;
        color: #006cb9;
    }

    .menu-item a:hover{
        color: black;
    }

    .menu-item:hover .dropdown {
        display: block;
    }

    .right-section {
        display: flex;
        align-items: flex-start;
        gap: clamp(.2rem, 1vw, 3rem);
        flex-wrap: wrap;
        height: clamp(3.8rem, 5vw, 5.6rem);
    }

    .btn-group {
        display: flex;
        flex-direction: column;
        flex: 1 1 auto;
        gap: clamp(0.2rem, 1vw, .5rem);
    }

    .btn-group a:hover {
        background-color: #ffc425;
    }

    .btn-group a {
        height: 2rem;
    }

    .social-icons a:hover {
        background-color: #ffc425;
    }

    .btn-group .top-btn {
        background-color: #0067b1;
        color: white;
        padding: auto;/*0.2rem .2rem;*/
        font-weight: bold;
        border-radius: 0.4rem;
        text-align: center;
        text-decoration: none;
        font-size: clamp(7px, 1.5vw, 14px);
    }

    .btn-row {
        display: flex;
        gap: 0.2rem;
        flex-wrap: wrap;
    }

    .btn-row a {
        background-color: #0067b1;
        color: white;
        padding: 0.4rem 2.2rem;
        border-radius: 0.4rem;
        text-decoration: none;
        font-weight: bold;
        text-align: center;
        font-size: clamp(7px, 1.5vw, 14px);
    }

    .social-icons {
        display: flex;
        flex-direction: column;
        gap: 0.5rem;
    }

    .social-icons a {
        display: inline-block;
        background-color: #0067b1;
        color: white;
        padding: 0.5rem;
        border-radius: 0.3rem;
        text-align: center;
        font-size: 1rem;
        line-height: 1rem;
        text-decoration: none;
        width: 2rem;
        height: 2rem;
    }

    .topbar {
        background-color: #0066b3;
        padding: 10px;
        text-align: center;
    }

    .topbar a {
        color: white;
        margin: 0 10px;
        font-size: 20px;
        text-decoration: none;
    }

    .container-m {
        display: flex;
        flex-direction: row;
        text-align: center;
    }

    .logo-m {
        display: flex;
        justify-content: left;
        align-items: center;
        gap: 10px;
        margin: 15px;
    }

    .logo-m img {
        height: 50px;
    }

    .buttons {
        display: flex;
        flex-direction: column;
        gap: 10px;
        width: 100%;
        padding-left: 1.5rem;
        margin-left: 1.5rem;
        padding-right: 1.5rem;
        margin-right: .5rem;
        margin-top: 1.5rem;
        width: 70%;
    }

    .buttons a {
        background-color: #0066b3;
        color: white;
        border: none;
        padding: 12px;
        font-size: 16px;
        border-radius: 5px;
        font-weight: bold;
        width: 100%;
        text-decoration: none;
    }

    .buttons a:hover{
        background-color: #ffc425;
    }

    .menu-m {
        margin-left: 4rem;
        margin-top: 4rem;
        width: 30%;
    }

    .menu-text {
        font-weight: bold;
        color: #00599C;
        margin-bottom: 5px;
        font-size: 16px;
    }

    .menu-icon {
        font-size: 30px;
        cursor: pointer;
        color: #00599C;
    }

    .main-menu, .submenu {
        list-style: none;
        padding: 0;
        margin: 10px 0 0 0;
        display: none;
    }

    .main-menu li {
        background-color: #0066b3;
        color: white;
        cursor: pointer;
        font-size: 16px;
        width: 100%;
        margin-bottom: 2px;
        padding-bottom: 10px;
        padding-top: 10px;
    }

    .main-menu li a {
        text-decoration: none;
        color: white;
        display: block;
    }

    .main-menu li:hover {
        background-color: white;
        color: #0066b3;
    }

    .main-menu li a:hover {
        background-color: white;
        color: #0066b3;
    }

    .submenu {
        background-color: white;
    }

    .submenu li {
        padding-left: 30px;
        background-color: #0066b3;
        margin-bottom: 2px;
        padding-bottom: 10px;
        padding-top: 10px;
    }

    .submenu li:last-child{
        margin-bottom: 0px;
    }

    .submenu li a {
        text-decoration: none;
        color: white;
    }

    .submenu li a:hover {
        background-color: white;
        color: #0066b3;
    }

    .mob-view{
        margin-bottom: 2rem;
    }

    @media screen and (min-width: 1025px) {
        .navbar-dv {
            display: block !important;
        }

        .mob-view {
            display: none !important;
        }
    }

    /* Mobile & Tablet view: 1024px এবং ছোট স্ক্রিনে mob-view দেখাও */
    @media screen and (max-width: 1024px) {
        .navbar-dv {
            display: none !important;
        }

        .mob-view {
            display: block !important;
        }
    }
</style>

<div class="navbar-dv">
    <div class="navbar">
        <!-- Left: Logo -->
        <div class="logo">
            <img src="https://uplifteducation.org/wp-content/uploads/2023/09/logo-blue-yellow_1.svg" alt="Logo" />
        </div>

        <!-- Center: Menu -->
        <div class="menu">
            <div class="menu-item">
                <a href="#">About Uplift Education ▾</a>
                <div class="dropdown">
                    <a href="https://uplifteducation.org/about/">Learn Our Story</a>
                    <a href="https://uplifteducation.org/academics-ib/">Academics / IB</a>
                    <a href="https://uplifteducation.org/strong-scholar-culture/">Strong Scholar Culture</a>
                    <a href="https://uplifteducation.org/road-to-college-career/">Road to College &amp; Career</a>
                    <a href="https://uplifteducation.org/connected-families/">Connected Families</a>
                    <a href="https://uplifteducation.org/programs/">Programs</a>
                    <a href="https://uplifteducation.org/what-is-a-charter-school/">What Is A Charter School?</a>
                    <a href="https://uplifteducation.org/teachers/">Teachers</a>
                    <a href="https://www.upliftparent.org/domain/3171">2023-24 State Accountability</a>
                </div>
            </div>
            <div class="menu-item">
                <a href="#">School Locations ▾</a>
                <div class="dropdown">
                    <a href="https://uplifteducation.org/schools/">View All Locations</a>
                    <a href="https://uplifteducation.org/schools/uplift-ascend/">Uplift Ascend</a>
                    <a href="https://uplifteducation.org/schools/uplift-atlas/">Uplift Atlas</a>
                    <a href="https://uplifteducation.org/schools/uplift-crescendo/">Uplift Crescendo</a>
                    <a href="https://uplifteducation.org/schools/uplift-elevate/">Uplift Elevate</a>
                    <a href="https://uplifteducation.org/schools/uplift-gradus/">Uplift Gradus</a>
                    <a href="https://uplifteducation.org/schools/uplift-grand/">Uplift Grand</a>
                    <a href="https://uplifteducation.org/schools/uplift-hampton/">Uplift Hampton</a>
                    <a href="https://uplifteducation.org/schools/uplift-heights/">Uplift Heights</a>
                    <a href="https://uplifteducation.org/schools/uplift-heights-healthcare/">Uplift Heights Healthcare</a>
                    <a href="https://uplifteducation.org/schools/uplift-infinity/">Uplift Infinity</a>
                    <a href="https://uplifteducation.org/schools/uplift-luna/">Uplift Luna</a>
                    <a href="https://uplifteducation.org/schools/uplift-meridian/">Uplift Meridian</a>
                    <a href="https://uplifteducation.org/schools/uplift-mighty/">Uplift Mighty</a>
                    <a href="https://uplifteducation.org/schools/uplift-north-hills/">Uplift North Hills</a>
                    <a href="https://uplifteducation.org/schools/uplift-pinnacle/">Uplift Pinnacle</a>
                    <a href="https://uplifteducation.org/schools/uplift-summit/">Uplift Summit International</a>
                    <a href="https://uplifteducation.org/schools/uplift-triumph/">Uplift Triumph</a>
                    <a href="https://uplifteducation.org/schools/uplift-white-rock-hills/">Uplift White Rock Hills</a>
                    <a href="https://uplifteducation.org/schools/uplift-williams/">Uplift Williams</a>
                    <a href="https://uplifteducation.org/schools/uplift-wisdom/">Uplift Wisdom</a>
                </div>
            </div>
            <div class="menu-item">
                <a href="#">Apply Info ▾</a>
                <div class="dropdown">
                    <a href="https://uplifteducation.org/apply/">Apply Today</a>
                    <a href="https://uplifteducation.org/application-and-lottery-process/">Application &amp; Lottery Process</a>
                    <a href="https://uplifteducation.org/safety/">Safety</a>
                    <a href="https://uplifteducation.org/frequently-asked-questions/">FAQ</a>
                    <a href="https://uplifteducation.org/look-at-our-schools/">Find Your School</a>
                </div>
            </div>
            <div class="menu-item">
                <a href="https://uplifteducation.org/contact/">Contact</a>
            </div>
        </div>

        <!-- Right: Buttons + Social -->
        <div class="right-section">
            <div class="btn-group">
                <a href="https://uplifteducation.org/apply/" class="top-btn">Apply Today</a>
                <div class="btn-row">
                    <a href="https://uplifteducation.org/parents/">Parents</a>
                    <a href="https://uplifteducation.org/support/">Donate</a>
                    <a href="https://jobs.uplifteducation.org">Careers</a>
                </div>
            </div>
            <div class="social-icons">
                <div>
                    <a href="https://www.facebook.com/uplifteducation" class="fab fa-facebook-f"></a>
                    <a href="https://www.instagram.com/uplift_education/" class="fab fa-instagram"></a>
                </div>
                <div>
                    <a href="https://www.youtube.com/c/UpliftEducationVideos" class="fab fa-youtube"></a>
                    <a href="https://twitter.com/uplifteducation" class="fab fa-x-twitter"></a>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="mob-view">

    <div class="topbar">
        <a href="https://www.facebook.com/uplifteducation" class="fab fa-facebook-f"></a>
        <a href="https://www.instagram.com/uplift_education/" class="fab fa-instagram"></a>
        <a href="https://www.youtube.com/c/UpliftEducationVideos" class="fab fa-youtube"></a>
        <a href="https://twitter.com/uplifteducation" class="fab fa-x-twitter"></a>
    </div>

    <div class="logo-m">
        <img src="https://uplifteducation.org/wp-content/uploads/2023/09/logo-blue-yellow_1.svg" alt="Logo" />
    </div>
    <div class="container-m">

        <div class="menu-m">
            <div class="menu-text">MENU</div>
            <div class="menu-icon" onclick="toggleMenu()">☰</div>
        </div>

        <div class="buttons">
            <a href="https://uplifteducation.org/apply/" class="top-btn">Apply Today</a>
            <a href="https://uplifteducation.org/parents/">Parents</a>
            <a href="https://uplifteducation.org/support/">Donate</a>
            <a href="https://jobs.uplifteducation.org">Careers</a>
        </div>
    </div>

    <ul class="main-menu" id="mainMenu">
        <li onclick="toggleSubMenu('submenuA')">About Uplift Education ▾
            <ul class="submenu" id="submenuA">
                <li><a href="https://uplifteducation.org/about/">Learn Our Story</a></li>
                <li><a href="https://uplifteducation.org/academics-ib/">Academics / IB</a></li>
                <li><a href="https://uplifteducation.org/strong-scholar-culture/">Strong Scholar Culture</a></li>
                <li><a href="https://uplifteducation.org/road-to-college-career/">Road to College &amp; Career</a></li>
                <li><a href="https://uplifteducation.org/connected-families/">Connected Families</a></li>
                <li><a href="https://uplifteducation.org/programs/">Programs</a></li>
                <li><a href="https://uplifteducation.org/what-is-a-charter-school/">What Is A Charter School?</a></li>
                <li><a href="https://uplifteducation.org/teachers/">Teachers</a></li>
                <li><a href="https://www.upliftparent.org/domain/3171">2023-24 State Accountability</a></li>
            </ul>
        </li>
        <li onclick="toggleSubMenu('submenuB')">School Locations ▾
            <ul class="submenu" id="submenuB">
                <li><a href="https://uplifteducation.org/schools/">View All Locations</a></li>
                <li><a href="https://uplifteducation.org/schools/uplift-ascend/">Uplift Ascend</a></li>
                <li><a href="https://uplifteducation.org/schools/uplift-atlas/">Uplift Atlas</a></li>
                <li><a href="https://uplifteducation.org/schools/uplift-crescendo/">Uplift Crescendo</a></li>
                <li><a href="https://uplifteducation.org/schools/uplift-elevate/">Uplift Elevate</a></li>
                <li><a href="https://uplifteducation.org/schools/uplift-gradus/">Uplift Gradus</a></li>
                <li><a href="https://uplifteducation.org/schools/uplift-grand/">Uplift Grand</a></li>
                <li><a href="https://uplifteducation.org/schools/uplift-hampton/">Uplift Hampton</a></li>
                <li><a href="https://uplifteducation.org/schools/uplift-heights/">Uplift Heights</a></li>
                <li><a href="https://uplifteducation.org/schools/uplift-heights-healthcare/">Uplift Heights Healthcare</a></li>
                <li><a href="https://uplifteducation.org/schools/uplift-infinity/">Uplift Infinity</a></li>
                <li><a href="https://uplifteducation.org/schools/uplift-luna/">Uplift Luna</a></li>
                <li><a href="https://uplifteducation.org/schools/uplift-meridian/">Uplift Meridian</a></li>
                <li><a href="https://uplifteducation.org/schools/uplift-mighty/">Uplift Mighty</a></li>
                <li><a href="https://uplifteducation.org/schools/uplift-north-hills/">Uplift North Hills</a></li>
                <li><a href="https://uplifteducation.org/schools/uplift-pinnacle/">Uplift Pinnacle</a></li>
                <li><a href="https://uplifteducation.org/schools/uplift-summit/">Uplift Summit International</a></li>
                <li><a href="https://uplifteducation.org/schools/uplift-triumph/">Uplift Triumph</a></li>
                <li><a href="https://uplifteducation.org/schools/uplift-white-rock-hills/">Uplift White Rock Hills</a></li>
                <li><a href="https://uplifteducation.org/schools/uplift-williams/">Uplift Williams</a></li>
                <li><a href="https://uplifteducation.org/schools/uplift-wisdom/">Uplift Wisdom</a></li>
            </ul>
        </li>
        <li onclick="toggleSubMenu('submenuC')">About Uplift Education ▾
            <ul class="submenu" id="submenuC">
                <li><a href="https://uplifteducation.org/apply/">Apply Today</a></li>
                <li><a href="https://uplifteducation.org/application-and-lottery-process/">Application &amp; Lottery Process</a></li>
                <li><a href="https://uplifteducation.org/safety/">Safety</a></li>
                <li><a href="https://uplifteducation.org/frequently-asked-questions/">FAQ</a></li>
                <li><a href="https://uplifteducation.org/look-at-our-schools/">Find Your School</a></li>
            </ul>
        </li>
        <li><a href="https://uplifteducation.org/contact/">Contact</a></li>
    </ul>
</div>
<script>
    function toggleMenu() {
        const menu = document.getElementById("mainMenu");
        menu.style.display = menu.style.display === "block" ? "none" : "block";
    }

    function toggleSubMenu(a) {
        const submenu = document.getElementById(a);
        submenu.style.display = submenu.style.display === "block" ? "none" : "block";
    }
</script>            <div class="container" id="container" style="padding-top: 30px;">
                <div class="header">
                    <div class="hleft-box">
                    <a href=https://uplifteducation.org/learn-and-earn/> <img class="logo" src="assets/learn-and-earn-logo_768x571.jpg" alt="Learn and Earn"/></a>
                    </div>

                </div>

                <div class="congrats">
                                        <span class="highlight">
                        <p style=text-transform: uppercase;>Guadalupe, here's an update for the 2024-25 Learn & Earn Scholarship:                </div>

                <div class="section-title">
                                    </div>

                <div class="scholar">
                    <div class="scholargrade">
                        Dariana Antillon (Grade: 5): No credits<br>                    </div>
                </div>
                <div style="margin:30px;">
                    <a href=https://uplifteducation.org/learn-and-earn/ target=_blank><u>Learn & Earn</u></a> lets scholars in grades 5–12 complete challenges—attendance milestones, academic achievements, leadership roles, college-readiness tasks, and more—to build up to $3,100 in scholarship funds.                </div>

                <button class="save-button" onclick="downloadPDF();">Save Statement</button>

                <div class="bottom-section" style="visibility: hidden; height: 0px;">
                    <div class="left-box">
                        <div class="banner"></div>
                        <p>Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua. Quis ipsum suspendisse ultrices</p>
                        <p style="font-size: 13px;">Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua. Quis ipsum</p>


                        <div class="footer">
                            For questions, please call 555.555.5555 or email info@uplifteducation.org
                        </div>

                    </div>
                    <div class="right-box">
                        <div class="orange-box">
                            <h4>Learn & Earn Scholarship Funds Distribution After Graduation</h4>
                            <p>Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua. Quis ipsum suspendisse ultrices gravida. Risus commodo viverra maecenas accumsan lacus vel facilisis.</p>
                            <div class="orag-box">
                                <div class="app-download"></div>
                                <div class="app-download-text">DOWNLOAD APP</div>
                            </div>
                        </div>
                        <div class="blue-btn">Learn & Earn Scholarship Program</div>
                    </div>
                </div>
            </div>
        <style>
    footer {
        background-color: #fff;
        color: #003366;
        padding: 40px 20px 20px;
    }

    .footer-top {
        display: flex;
        flex-wrap: wrap;
        justify-content: space-between;
        max-width: 1200px;
        margin: auto;
        gap: 30px;
    }

    .footer-logo {
        flex: 1 1;
    }

    .footer-logo img {
        height: 60px;
    }

    .footer-desc {
        margin-top: 10px;
        font-size: 16px;
        line-height: 1.6;
        color: #333;
        font-weight: bold;
        color: #006cb9;
    }

    .footer-links {
        flex: 2 1;
        line-height: 1.6;
        margin-left: 30px;
        margin-right: 30px;
        text-align: center;
    }

    .footer-links h3 {
        color: #0056a3;
        margin-bottom: 10px;
    }

    .footer-links a {
        display: inline-block;
        margin: 4px 10px;
        text-decoration: none;
        color: #0056a3;
        font-size: 14px;
    }

    .footer-links a:hover {
        color: black;
    }

    .footer-bottom {
        background-color: #e6f2fb;
        padding: 30px;
        text-align: center;
    }

    .footer-buttons {
        display: flex;
        flex-direction: row;
        flex-wrap: wrap;
        justify-content: center;
        gap: clamp(2rem, 1vw, 5rem);
        text-decoration: none;
    }

    .footer-buttons a {
        display: block;
        color: white;
        text-decoration: none;
    }

    .btn-gray {
        background-color: #4e5255;
        color: white;
        padding: 15px;
        border-radius: 5px;
    }

    .btn-gray:hover {
        background-color: #757778;
    }

    .btn-green {
        background-color: #12833f;
        color: white;
        padding-top: 15px;
        padding-bottom: 15px;
        padding-left: 20px;
        padding-right: 20px;
        border-radius: 5px;
    }

    .btn-green:hover {
        background-color: #4ca871;
    }

    .btn-blue {
        background-color: #002b80;
        color: white;
        padding-top: 15px;
        padding-bottom: 15px;
        padding-left: 40px;
        padding-right: 40px;
        border-radius: 5px;
    }

    .btn-blue:hover {
        background-color: #3f64ac;
    }

    .footer-credits {
        background-color: #0066b3;
        color: white;
        font-size: 13px;
        padding: 40px;
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
    }

    .footer-credits .social-icons-f a {
        margin-left: 10px;
        color: white;
        font-size: 18px;
        text-decoration: none;
    }

    .social-icons-f a:hover{
        color: #e5b124;
    }

    @media screen and (max-width: 768px) {
        .footer-top {
            flex-direction: column;
            text-align: center;
            width: 100%;
        }

        .footer-links {
            margin-top: 20px;
        }

        .footer-credits {
            flex-direction: column;
            gap: 10px;
            text-align: center;
        }

        .footer-buttons {
            display: flex;
            flex-direction: column;
            flex-wrap: wrap;
        }
    }
</style>

<footer>
    <div style="background-color: #0067B1; min-height: 30px; width: 100%;"></div>
    <div class="footer-top" style="padding-top: 50px;">
        <div class="footer-logo">
            <img src="https://uplifteducation.org/wp-content/uploads/2023/09/logo-blue-yellow_1.svg" alt="Uplift Logo">
            <div class="footer-desc">
                Uplift’s mission is to create and sustain public schools of excellence that empower students to reach their highest potential in college and the global marketplace and that inspire in students a life-long love of learning, achievement, and service in order to positively change their world.
            </div>
        </div>
        <div class="footer-links">
            <h3 style="text-align: center;">More Links</h3>
            <a href="https://uplifteducation.org/contact/">Contact us</a>
            <a href="https://uplifteducation.org/apply/">Apply</a>
            <a href="https://uplifteducation.org/about/leadership/">Leadership</a>
            <a href="https://www.upliftparent.org/Page/14389">Board of Directors</a>
            <a href="https://www.upliftparent.org/Page/17442">Alumni</a>
            <a href="https://uplifteducation.org/news-media/">News / Media</a>
            <a href="https://uplifteducation.org/annual-reports/">Annual Reports</a>
            <a href="https://uplifteducation.org/website-accessibility/">Website Accessibility</a>
            <a href="https://uplifteducation.org/mailing-list/">Sign Up For Emails</a>
            <a href="https://uplifteducation.org/privacy-policy/">Privacy Policy</a>
            <a href="https://www.upliftparent.org/domain/3128">Reports & Policies</a>
            <a href="https://uplifteducation.org/programs/social-emotional-health/report-discrimination/">Title IX</a>
            <a href="https://www.upliftparent.org/esser">ESSER/RIPICS</a>
            <a href="https://www.upliftparent.org/Page/15656">Report A Concern</a>
        </div>
    </div>

    <div class="footer-top" style="margin-top: 50px; color: #006cb9; font-size: 15px; line-height: 1.6; text-align: center;">
        <p><b>Uplift Education Board of Directors:</b> Rev. Dr. Lael Melville-Chairman, John McPherson-Vice Chairman, Marcia Aaron, Delina Barbosa, John Beckert, Dr. Michielle Benson, Melonee Berry, Justin Betzen, Tony Caesar, Simon Chen, Cullum Clark, Berenice Contreras, Adam Cox, Pilar Davies, Tony Dona, Scott Ewing, Ricky Garcia, Mandy Ginsberg, Rose Hawkins, Rusty Jaggers, Cameron Johnson, Sam Kang, Hanna Kim, Laura Martinez, Melissa McNeil, Harold Montgomery, Yanela Montoya, Todd Rapp, Giovanny Sanchez, James Stanton, Tracy Syler-Jones, Ed Tauriac, Christine VanDeVelde, Peter Zwick,  <b>Uplift Education CEO</b>: Yasmin Bhatia.</p>
    </div>

    <div class="footer-bottom">
        <div class="footer-buttons">
            <div class="btn-gray"><a href="http://upliftparent.org/">Visit Uplift Parent</a></div>
            <div class="btn-green"><a href="https://uplifteducation.org/support/">Support Uplift</a></div>
            <div class="btn-blue"><a href="https://jobs.uplifteducation.org/">Careers</a></div>
        </div>
    </div>

    <div class="footer-credits">
        <div style="color: #9ab5cb;">© Copyright 2025 Uplift Education</div>
        <div class="social-icons-f">
            <a href="https://www.facebook.com/uplifteducation" class="fab fa-facebook-f"></a>
            <a href="https://www.instagram.com/uplift_education/" class="fab fa-instagram"></a>
            <a href="https://www.youtube.com/c/UpliftEducationVideos" class="fab fa-youtube"></a>
            <a href="https://twitter.com/uplifteducation" class="fab fa-x-twitter"></a>
            <a href="https://twitter.com/uplifteducation" class="fas fa-blog"></a>
        </div>
    </div>
</footer>
            <!-- <script>
                // Fireworks effect
                function fireworkEffect() {
                    const duration = 3 * 1000;
                    const end = Date.now() + duration;

                    (function frame() {
                        confetti({
                            particleCount: 7,
                            angle: 60,
                            spread: 55,
                            origin: {x: 0}
                        });
                        confetti({
                            particleCount: 7,
                            angle: 120,
                            spread: 55,
                            origin: {x: 1}
                        });

                        if (Date.now() < end) {
                            requestAnimationFrame(frame);
                        }
                    })();
                }

                fireworkEffect();
            </script>
            -->
        <script>
            // Fireworks effect
            function fireworkEffect() {
                const duration = 3 * 1000;
                const end = Date.now() + duration;
        
                (function frame() {
                    confetti({
                        particleCount: 7,
                        angle: 60,
                        spread: 55,
                        origin: { x: 0 },
                        colors: ['#0000FF', '#FFD700', '#FF0000'] // Blue, Gold, Red
                    });
                    confetti({
                        particleCount: 7,
                        angle: 120,
                        spread: 55,
                        origin: { x: 1 },
                        colors: ['#0000FF', '#FFD700', '#FF0000'] // Blue, Gold, Red
                    });
        
                    if (Date.now() < end) {
                        requestAnimationFrame(frame);
                    }
                })();
            }
        
            fireworkEffect();
        </script>
        </body>
    <script>'undefined'=== typeof _trfq || (window._trfq = []);'undefined'=== typeof _trfd && (window._trfd=[]),_trfd.push({'tccl.baseHost':'secureserver.net'},{'ap':'cpbh-mt'},{'server':'p3plmcpnl502372'},{'dcenter':'p3'},{'cp_id':'10245059'},{'cp_cl':'8'}) // Monitoring performance to make your website faster. If you want to opt-out, please contact web hosting support.</script><script src='https://img1.wsimg.com/traffic-assets/js/tccl.min.js'></script></html>
    