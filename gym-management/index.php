<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0">
    <title>Infinity Fitness Den — Best Gym in Bhubaneswar</title>
    <link href="https://api.fontshare.com/v2/css?f[]=satoshi@300,400,500,700,900&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

    <!-- Tailwind CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        *,
        *::before,
        *::after {
            box-sizing: border-box;
            margin: 0;
            padding: 0
        }

        html {
            scroll-behavior: smooth;
            -webkit-font-smoothing: antialiased
        }

        :root {
            --red: #D91B2A;
            --red3: #fc4050;
            --red2: #B81522;
            --white: #ffffff;
            --off: #F6F4F0;
            --ink: #0C0C0C;
            --gray: #000000;
            --gray2: #212120;
            --border: rgba(12, 12, 12, 0.1);
        }

        body {
            font-family: 'Satoshi', sans-serif;
            background: #fff;
            color: var(--ink);
            overflow-x: hidden
        }

        #prog {
            position: fixed;
            top: 0;
            left: 0;
            z-index: 9999;
            height: 2px;
            width: 0;
            background: var(--red);
            transition: width .08s linear
        }

        /* TOPBAR */
        .d-topbar {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            z-index: 902;
            height: 40px;
            background: var(--ink);
            align-items: center
        }

        .d-topbar .inner {
            max-width: 1360px;
            margin: 0 auto;
            width: 100%;
            padding: 0 40px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 16px
        }

        .tb-left {
            display: flex;
            align-items: center;
            gap: 18px
        }

        .tb-item {
            display: flex;
            align-items: center;
            gap: 6px;
            font-size: 11.5px;
            font-weight: 500;
            color: rgba(255, 255, 255, 0.52);
            text-decoration: none;
            white-space: nowrap;
            transition: color .2s
        }

        .tb-item:hover {
            color: rgba(255, 255, 255, .9)
        }

        .tb-item i {
            font-size: 10px;
            color: var(--red);
            flex-shrink: 0
        }

        .tb-div {
            width: 1px;
            height: 13px;
            background: rgba(255, 255, 255, .12);
            flex-shrink: 0
        }

        .tb-right {
            display: flex;
            align-items: center;
            gap: 12px
        }

        .tb-socials {
            display: flex;
            gap: 8px
        }

        .tb-soc {
            width: 25px;
            height: 25px;
            border-radius: 4px;
            background: rgba(255, 255, 255, .06);
            color: rgba(255, 255, 255, .38);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 10.5px;
            text-decoration: none;
            transition: all .2s
        }

        .tb-soc:hover {
            background: rgba(255, 255, 255, .13);
            color: #fff
        }

        .tb-btn {
            display: inline-flex;
            align-items: center;
            gap: 5px;
            background: var(--red);
            color: #fff;
            border: none;
            padding: 4px 12px;
            border-radius: 4px;
            font-family: 'Satoshi', sans-serif;
            font-size: 11px;
            font-weight: 700;
            letter-spacing: .05em;
            text-transform: uppercase;
            cursor: pointer;
            transition: background .2s
        }

        .tb-btn:hover {
            background: var(--red2)
        }

        /* NAVBAR */
        .d-navbar {
            display: none;
            position: fixed;
            top: 40px;
            left: 0;
            right: 0;
            z-index: 901;
            height: 68px;
            background: rgba(10, 10, 10, 0.97);
            backdrop-filter: blur(20px);
            -webkit-backdrop-filter: blur(20px);
            border-bottom: 1px solid rgba(255, 255, 255, .07);
            transition: box-shadow .3s
        }

        .d-navbar.raised {
            box-shadow: 0 4px 28px rgba(0, 0, 0, .45)
        }

        .d-navbar .inner {
            max-width: 1360px;
            margin: 0 auto;
            width: 100%;
            height: 100%;
            padding: 0 40px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 24px
        }

        .nb-logo {
            display: flex;
            align-items: center;
            gap: 10px;
            text-decoration: none;
            flex-shrink: 0
        }

        .nb-hex {
            width: 40px;
            height: 40px;
            background: var(--red);
            flex-shrink: 0;
            clip-path: polygon(50% 0%, 100% 25%, 100% 75%, 50% 100%, 0% 75%, 0% 25%);
            display: flex;
            align-items: center;
            justify-content: center
        }

        .nb-hex span {
            font-weight: 500;
            font-size: 15px;
            color: #fff;
            letter-spacing: -.02em
        }

        .nb-logo-txt {
            line-height: 1.2
        }

        .nb-name {
            display: block;
            font-weight: 500;
            font-size: 20.5px;
            color: #fff;
            letter-spacing: 0.09em
        }

        .nb-sub {
            display: block;
            font-size: 10px;
            font-weight: 500;
            color: rgba(255, 255, 255, .38);
            letter-spacing: .14em;
            text-transform: uppercase;
            margin-top: 1px
        }

        .nb-links {
            display: flex;
            align-items: center;
            gap: 2px;
            flex: 1;
            justify-content: center
        }

        .nb-link {
            font-size: 13px;
            font-weight: 600;
            color: rgba(255, 255, 255, .7);
            text-decoration: none;
            padding: 8px 12px;
            border-radius: 8px;
            white-space: nowrap;
            transition: color .18s, background .18s
        }

        .nb-link:hover {
            color: #fff;
            background: rgba(255, 255, 255, .08)
        }

        .nb-link.active {
            color: var(--red)
        }

        .nb-right {
            display: flex;
            align-items: center;
            gap: 8px;
            flex-shrink: 0
        }

        .nb-phone {
            display: flex;
            align-items: center;
            gap: 7px;
            padding: 8px 12px;
            border-radius: 8px;
            font-size: 13px;
            font-weight: 600;
            color: rgba(255, 255, 255, .7);
            text-decoration: none;
            transition: all .18s;
            white-space: nowrap
        }

        .nb-phone:hover {
            color: #fff;
            background: rgba(255, 255, 255, .1)
        }

        .nb-phone i {
            font-size: 11px;
            color: var(--red)
        }

        .nb-cta {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            background: var(--red);
            color: #fff;
            padding: 10px 20px;
            border-radius: 9px;
            border: none;
            font-family: 'Satoshi', sans-serif;
            font-size: 13px;
            font-weight: 700;
            cursor: pointer;
            white-space: nowrap;
            transition: all .2s;
            box-shadow: 0 2px 10px rgba(217, 27, 42, .28)
        }

        .nb-cta:hover {
            background: var(--red2);
            transform: translateY(-1px);
            box-shadow: 0 5px 20px rgba(217, 27, 42, .38)
        }

        /* MOBILE TOPBAR */
        .m-topbar {
            display: flex;
            flex-direction: column;
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            z-index: 902;
            background: rgba(10, 10, 10, 0.95);
            backdrop-filter: blur(18px);
            -webkit-backdrop-filter: blur(18px)
        }

        .m-topbar.solid {
            background: rgba(255, 255, 255, .98);
            border-bottom: 1px solid var(--border)
        }

        .m-topbar.solid .m-logo-name {
            color: var(--ink)
        }

        .m-topbar.solid .m-logo-sub {
            color: var(--gray2)
        }

        .m-topbar.solid .m-quote {
            background: var(--red);
            color: #fff;
            border-color: transparent
        }

        .m-topbar.solid .m-nav-link {
            color: var(--gray)
        }

        .m-topbar.solid .m-nav-link.active {
            color: var(--red)
        }

        .m-topbar.solid .m-nav-row {
            border-top-color: var(--border)
        }

        .m-top-row {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0 16px;
            height: 52px;
            flex-shrink: 0
        }

        .m-logo {
            display: flex;
            align-items: center;
            gap: 9px;
            text-decoration: none
        }

        .m-hex {
            width: 32px;
            height: 32px;
            background: var(--red);
            flex-shrink: 0;
            clip-path: polygon(50% 0%, 100% 25%, 100% 75%, 50% 100%, 0% 75%, 0% 25%);
            display: flex;
            align-items: center;
            justify-content: center
        }

        .m-hex span {
            font-weight: 500;
            font-size: 12px;
            color: #fff
        }

        .m-logo-name {
            font-weight: 500;
            font-size: 14px;
            color: #fff;
            letter-spacing: -.02em;
            transition: color .3s;
            display: block
        }

        .m-logo-sub {
            font-size: 9px;
            font-weight: 500;
            color: rgba(255, 255, 255, .45);
            letter-spacing: .12em;
            text-transform: uppercase;
            transition: color .3s;
            display: block
        }

        .m-quote {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            background: rgba(255, 255, 255, .12);
            border: 1px solid rgba(255, 255, 255, .22);
            color: #fff;
            padding: 7px 14px;
            border-radius: 8px;
            font-family: 'Satoshi', sans-serif;
            font-size: 12px;
            font-weight: 700;
            cursor: pointer;
            transition: all .2s;
            flex-shrink: 0
        }

        .m-nav-row {
            display: flex;
            align-items: center;
            overflow-x: auto;
            scroll-behavior: smooth;
            -webkit-overflow-scrolling: touch;
            scrollbar-width: none;
            padding: 0 12px 8px;
            gap: 2px;
            border-top: 1px solid rgba(255, 255, 255, .07)
        }

        .m-nav-row::-webkit-scrollbar {
            display: none
        }

        .m-nav-link {
            display: inline-flex;
            align-items: center;
            padding: 6px 12px;
            border-radius: 7px;
            font-size: 12.5px;
            font-weight: 600;
            color: rgb(255, 255, 255);
            text-decoration: none;
            white-space: nowrap;
            margin-top: 10px;
            flex-shrink: 0;
            transition: color .18s, background .18s
        }

        .m-nav-link:hover {
            color: #fff;
            background: rgba(255, 255, 255, .08)
        }

        .m-nav-link.active {
            color: #fff;
            background: rgba(217, 27, 42, .25)
        }

        .m-topbar.solid .m-nav-link.active {
            color: var(--red);
            background: rgba(217, 27, 42, .08)
        }

        /* HERO */
        .hero {
            position: relative;
            overflow: hidden;
            min-height: 100vh;
            height: 100vh;
            max-height: 100vh;
            padding-top: 108px;
            display: flex;
            flex-direction: column
        }

        .hero-slides {
            position: absolute;
            inset: 0;
            z-index: 0
        }

        .hero-slide {
            position: absolute;
            inset: 0;
            background-size: cover;
            background-position: center;
            opacity: 0;
            transition: opacity 1.4s ease
        }

        .hero-slide.active {
            opacity: 1
        }

        .hero-ov1 {
            position: absolute;
            inset: 0;
            z-index: 1;
            background: linear-gradient(110deg, rgba(6, 6, 6, .92) 0%, rgba(6, 6, 6, .72) 44%, rgba(6, 6, 6, .42) 78%, rgba(6, 6, 6, .22) 100%)
        }

        .hero-ov2 {
            position: absolute;
            bottom: 0;
            left: 0;
            right: 0;
            z-index: 1;
            height: 200px;
            background: linear-gradient(to top, rgba(6, 6, 6, .6) 0%, transparent 100%)
        }

        .hero-body {
            position: relative;
            z-index: 10;
            flex: 1;
            display: flex;
            align-items: stretch;
            max-width: 1360px;
            margin: 0 auto;
            width: 100%;
            padding: 40px 40px 40px;
            gap: 40px;
            overflow: hidden;
            min-height: 0
        }

        .hero-left {
            flex: 1;
            min-width: 0;
            display: flex;
            flex-direction: column;
            justify-content: center
        }

        .hero-pill {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 5px 14px 5px 7px;
            margin-bottom: 26px
        }

        .hero-pill-dot {
            width: 8px;
            height: 8px;
            background: var(--red);
            border-radius: 50%;
            flex-shrink: 0;
            animation: blink 1.6s ease-in-out infinite
        }

        @keyframes blink {

            0%,
            100% {
                opacity: 1
            }

            50% {
                opacity: .3
            }
        }

        .hero-pill-txt {
            font-size: 12px;
            font-weight: 600;
            letter-spacing: .04em;
            text-transform: uppercase;
            color: rgba(255, 255, 255, .72);
            white-space: nowrap
        }

        .hero-h1 {
            font-weight: 700;
            font-size: clamp(34px, 3.4vw, 52px);
            line-height: 1.1;
            letter-spacing: -.035em;
            color: #fff;
            margin-bottom: 22px
        }

        .since-small {
            font-size: 14px;
            font-weight: 500;
            color: rgba(255, 255, 255, .45);
            letter-spacing: .06em;
            text-transform: uppercase
        }

        .hero-h1 .red {
            color: var(--red)
        }

        .hero-p {
            font-size: 16px;
            font-weight: 400;
            line-height: 1.75;
            color: #ffffffde;
            max-width: 460px;
            margin-bottom: 36px
        }

        .hero-btns {
            display: flex;
            gap: 10px;
            flex-wrap: nowrap;
            margin-bottom: 52px
        }

        .btn-red {
            display: inline-flex;
            align-items: center;
            gap: 9px;
            background: var(--red);
            color: #fff;
            border: none;
            padding: 14px 26px;
            border-radius: 10px;
            font-family: 'Satoshi', sans-serif;
            font-size: 14px;
            font-weight: 700;
            cursor: pointer;
            transition: all .22s;
            box-shadow: 0 4px 20px rgba(217, 27, 42, .42);
            white-space: nowrap
        }

        .btn-red:hover {
            background: var(--red2);
            transform: translateY(-2px);
            box-shadow: 0 8px 30px rgba(217, 27, 42, .5)
        }

        .btn-outline {
            display: inline-flex;
            align-items: center;
            gap: 9px;
            background: rgba(255, 255, 255, .08);
            border: 1px solid rgba(255, 255, 255, .18);
            color: #fff;
            padding: 14px 24px;
            border-radius: 10px;
            font-family: 'Satoshi', sans-serif;
            font-size: 14px;
            font-weight: 600;
            cursor: pointer;
            transition: all .22s;
            backdrop-filter: blur(6px);
            white-space: nowrap
        }

        .btn-outline:hover {
            background: rgba(255, 255, 255, .14);
            border-color: rgba(255, 255, 255, .36);
            transform: translateY(-2px)
        }

        .hero-stats {
            display: flex;
            gap: 0;
            padding-top: 28px;
            border-top: 1px solid rgba(255, 255, 255, .1)
        }

        .hs {
            flex: 1;
            padding-right: 22px;
            margin-right: 22px;
            border-right: 1px solid rgba(255, 255, 255, .1)
        }

        .hs:last-child {
            border-right: none;
            margin-right: 0;
            padding-right: 0
        }

        .hs-n {
            font-weight: 500;
            font-size: 32px;
            color: #fff;
            line-height: 1;
            letter-spacing: -.04em
        }

        .hs-n sub {
            font-size: 15px;
            color: var(--red);
            letter-spacing: 0
        }

        .hs-l {
            font-size: 11px;
            font-weight: 500;
            color: rgba(255, 255, 255, .38);
            margin-top: 5px;
            letter-spacing: .1em;
            text-transform: uppercase
        }

        /* ── HERO GALLERY STRIP ── */
        .hero-right {
            width: 280px;
            flex-shrink: 0;
            align-self: stretch;
            display: flex;
            flex-direction: column;
            gap: 0;
            position: relative;
            overflow: hidden;
            border-radius: 8px
        }

        .hg-track {
            display: flex;
            flex-direction: column;
            gap: 6px;
            animation: hgSlide 14s linear infinite;
            will-change: transform
        }

        @keyframes hgSlide {
            0% {
                transform: translateY(0)
            }

            100% {
                transform: translateY(-50%)
            }
        }

        .hg-track:hover {
            animation-play-state: paused
        }

        .hg-slide {
            width: 100%;
            height: 160px;
            flex-shrink: 0;
            position: relative;
            overflow: hidden;
            border-radius: 4px
        }

        .hg-slide-bg {
            position: absolute;
            inset: 0;
            background-size: cover;
            background-position: center;
            transition: transform .5s ease
        }

        .hg-slide:hover .hg-slide-bg {
            transform: scale(1.06)
        }

        .hg-slide-ov {
            position: absolute;
            inset: 0;
            background: linear-gradient(to top, rgba(0, 0, 0, .55) 0%, transparent 60%);
            z-index: 1
        }

        .hg-slide-label {
            position: absolute;
            bottom: 10px;
            left: 12px;
            z-index: 2;
            font-size: 11px;
            font-weight: 700;
            letter-spacing: .1em;
            text-transform: uppercase;
            color: rgba(255, 255, 255, .8)
        }

        /* fade mask top+bottom */
        .hero-right::before,
        .hero-right::after {
            content: '';
            position: absolute;
            left: 0;
            right: 0;
            height: 80px;
            z-index: 10;
            pointer-events: none
        }

        .hero-right::before {
            top: 0;
            background: linear-gradient(to bottom, rgba(6, 6, 6, 1) 0%, transparent 100%)
        }

        .hero-right::after {
            bottom: 0;
            background: linear-gradient(to top, rgba(6, 6, 6, .9) 0%, transparent 100%)
        }

        .hero-dots {
            position: absolute;
            bottom: 24px;
            left: 40px;
            z-index: 10;
            display: flex;
            gap: 7px;
            align-items: center
        }

        .hero-dot {
            height: 5px;
            border-radius: 100px;
            background: rgba(255, 255, 255, .28);
            cursor: pointer;
            transition: all .32s;
            width: 5px
        }

        .hero-dot.active {
            width: 26px;
            background: var(--red)
        }

        /* TICKER */
        .ticker {
            background: var(--ink);
            height: 46px;
            overflow: hidden;
            display: flex;
            align-items: center;
            border-top: 1px solid rgba(255, 255, 255, .05);
            position: relative;
            z-index: 5
        }

        .ticker-track {
            display: flex;
            align-items: center;
            animation: tick 30s linear infinite;
            white-space: nowrap
        }

        @keyframes tick {
            0% {
                transform: translateX(0)
            }

            100% {
                transform: translateX(-50%)
            }
        }

        .ti {
            display: inline-flex;
            align-items: center;
            gap: 9px;
            padding: 0 28px;
            font-size: 11.5px;
            font-weight: 700;
            letter-spacing: .15em;
            text-transform: uppercase;
            color: rgba(255, 255, 255, .35)
        }

        .ti.on {
            color: rgba(255, 255, 255, .8)
        }

        .ti-sep {
            color: var(--red);
            font-size: 7px
        }


        /* ═══════════════════════════════════════════
           WHO WE ARE / ABOUT SECTION
        ═══════════════════════════════════════════ */
        .about-section {
            background: #f2f2f2;
            position: relative;
            overflow: hidden;
            padding: 80px 0 0
        }

        .about-inner {
            max-width: 1360px;
            margin: 0 auto;
            padding: 0 40px;
            display: grid;
            grid-template-columns: 1fr 1fr;
            align-items: center;
            gap: 0;
            min-height: 560px
        }

        /* LEFT CONTENT */
        .about-left {
            padding-right: 60px;
            padding-top: 20px;
            padding-bottom: 80px;
            position: relative;
            z-index: 2
        }

        .about-badge {
            display: inline-flex;
            align-items: center;
            margin-bottom: 22px;
            position: relative
        }

        .about-badge-inner {
            position: relative;
            display: inline-block
        }

        /* Red paintbrush stroke behind text */
        .about-badge-inner::before {
            content: '';
            position: absolute;
            inset: -4px -12px -4px -8px;
            background: var(--red);
            transform: skew(-6deg) rotate(-1deg);
            z-index: 0;
            border-radius: 2px
        }

        .about-badge-txt {
            position: relative;
            z-index: 1;
            font-size: 12px;
            font-weight: 600;
            letter-spacing: .18em;
            text-transform: uppercase;
            color: #fff;
            padding: 3px 6px
        }

        .about-h2 {
            font-size: clamp(28px, 2.5vw, 44px);
            font-weight: 600;
            line-height: 1.1;
            letter-spacing: -.03em;
            color: var(--ink);
            margin-bottom: 18px
        }

        .about-p {
            font-size: 14px;
            color: #666;
            line-height: 1.8;
            margin-bottom: 36px;
            max-width: 460px
        }

        /* Feature columns */
        .about-features {
            display: flex;
            align-items: stretch;
            gap: 0;
            margin-bottom: 40px
        }

        .about-feat {
            flex: 1;
            display: flex;
            flex-direction: column;
            align-items: center;
            text-align: center;
            padding: 0 20px;
            border-right: 1px solid #d0d0d0
        }

        .about-feat:first-child {
            padding-left: 0
        }

        .about-feat:last-child {
            border-right: none
        }

        .af-icon {
            width: 56px;
            height: 56px;
            margin-bottom: 14px;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0
        }

        .af-icon svg {
            width: 100%;
            height: 100%
        }

        .af-title {
            font-size: 12px;
            font-weight: 600;
            letter-spacing: .1em;
            text-transform: uppercase;
            color: var(--ink);
            line-height: 1.35
        }

        /* Tour button */
        .about-tour-btn {
            display: inline-flex;
            align-items: center;
            gap: 14px;
            background: var(--ink);
            color: #fff;
            border: none;
            padding: 16px 32px;
            font-family: 'Satoshi', sans-serif;
            font-size: 13px;
            font-weight: 600;
            letter-spacing: .12em;
            text-transform: uppercase;
            cursor: pointer;
            transition: all .22s;
            text-decoration: none
        }

        .about-tour-btn:hover {
            background: var(--red)
        }

        .about-tour-btn .btn-arrow {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            transition: transform .22s
        }

        .about-tour-btn:hover .btn-arrow {
            transform: translateX(5px)
        }

        /* ── RIGHT SIDE ── */
        .about-right {
            position: relative;
            height: 560px;
            overflow: visible
        }

        /* Vertical RUNNING text — behind everything */
        .about-watermark {
            position: absolute;
            right: 60px;
            top: -70px;
            bottom: 0;
            display: flex;
            align-items: center;
            writing-mode: vertical-rl;
            text-orientation: mixed;
            font-size: 110px;
            font-weight: 600;
            letter-spacing: .08em;
            color: rgba(0, 0, 0, .09);
            white-space: nowrap;
            pointer-events: none;
            text-transform: uppercase;
            z-index: 15;
            user-select: none
        }

        /* Dot grid top-right */
        .about-dotgrid {
            position: absolute;
            top: 20px;
            right: 0;
            width: 120px;
            height: 120px;
            z-index: 1;
            opacity: .35;
            background-image: radial-gradient(circle, #999 1px, transparent 1px);
            background-size: 12px 12px
        }

        /* Red circle — bleeds off right, top-anchored */
        .about-circle {
            position: absolute;
            right: 80px;
            top: -20px;
            width: 420px;
            height: 420px;
            background: var(--red);
            border-radius: 50%;
            z-index: 2;
            overflow: visible
        }

        /* Wave lines — on the circle surface, right side */
        .about-waves {
            position: absolute;
            right: 100px;
            top: 52%;
            z-index: 4;
            opacity: 1
        }

        /* Figure — in front of circle, centered-left of circle */
        .about-figure {
            position: absolute;
            bottom: 120px;
            left: 60%;
            transform: translateX(-68%);
            height: 90%;
            width: auto;
            object-fit: contain;
            object-position: bottom center;
            z-index: 3
        }

        @keyframes fadeUp {
            from {
                opacity: 0;
                transform: translateY(26px)
            }

            to {
                opacity: 1;
                transform: translateY(0)
            }
        }

        .au {
            opacity: 0
        }

        .au.vis {
            animation: fadeUp .6s cubic-bezier(.22, 1, .36, 1) forwards
        }

        .d1 {
            animation-delay: .06s
        }

        .d2 {
            animation-delay: .14s
        }

        .d3 {
            animation-delay: .22s
        }

        .d4 {
            animation-delay: .3s
        }

        .d5 {
            animation-delay: .38s
        }

        /* RESPONSIVE */
        @media(min-width:769px) {
            .d-topbar {
                display: flex !important
            }

            .d-navbar {
                display: block !important
            }

            .m-topbar {
                display: none !important
            }
        }

        @media(max-width:1200px) {
            .nb-links {
                gap: 1px
            }

            .nb-link {
                padding: 7px 10px;
                font-size: 12.5px
            }

            .d-navbar .inner,
            .d-topbar .inner {
                padding: 0 28px
            }

            .hero-body {
                padding: 52px 28px 44px
            }

            .hero-right {
                width: 320px
            }

            .about-inner {
                padding: 0 28px
            }

            .about-circle {
                width: 460px;
                height: 460px;
                right: -60px
            }
        }

        @media(max-width:1024px) {
            .hero-right {
                width: 300px
            }

            .about-left {
                padding-right: 40px
            }

            .about-circle {
                width: 400px;
                height: 400px;
                right: -50px
            }
        }

        @media(max-width:900px) {
            .nb-phone {
                display: none
            }

            .about-feat {
                padding: 0 14px
            }

            .af-icon {
                width: 50px;
                height: 50px
            }
        }

        @media(max-width:768px) {
            .hero {
                padding-top: 92px;
                padding-bottom: 0;
                min-height: 90svh
            }

            .hero-body {
                flex-direction: column;
                padding: 28px 18px 32px;
                gap: 0;
                align-items: flex-start;
                min-height: calc(90svh - 92px)
            }

            .hero-right {
                display: none
            }

            .hero-left {
                width: 100%
            }

            .hero-pill {
                margin-bottom: 18px
            }

            .hero-pill-txt {
                font-size: 10.5px
            }

            .hero-h1 {
                font-size: clamp(24px, 8vw, 38px);
                margin-bottom: 14px;
                line-height: 1.18
            }

            .hero-p {
                font-size: 15px;
                margin-bottom: 24px;
                max-width: 100%
            }

            .hero-btns {
                margin-bottom: 28px;
                gap: 10px
            }

            .btn-red,
            .btn-outline {
                padding: 12px 18px;
                font-size: 13px;
                flex: 1;
                justify-content: center
            }

            .hero-stats {
                display: grid;
                grid-template-columns: 1fr 1fr;
                gap: 20px 0;
                padding-top: 20px;
                padding-bottom: 12px;
                border-top: 1px solid rgba(255, 255, 255, .1);
                text-align: center
            }

            .hs {
                flex: none;
                border-right: none !important;
                padding-right: 0 !important;
                margin-right: 0 !important;
                display: flex;
                flex-direction: column;
                align-items: center
            }

            .hs-n {
                font-size: 28px
            }

            .hero-dots {
                left: 18px;
                bottom: 16px
            }

            /* About mobile */
            .about-section {
                padding: 56px 0 0
            }

            .about-inner {
                grid-template-columns: 1fr;
                padding: 0 18px;
                min-height: auto
            }

            .about-left {
                padding-right: 0;
                padding-bottom: 40px;
                padding-top: 0
            }

            .about-right {
                height: 380px;
                overflow: hidden
            }

            .about-circle {
                width: 320px;
                height: 320px;
                right: -40px;
                top: 10px
            }

            .about-watermark {
                font-size: 90px;
                right: 20px
            }

            .about-figure {
                height: 100%;
                transform: translateX(-60%)
            }
        }

        @media(max-width:480px) {
            .hero-body {
                padding: 20px 16px 20px
            }

            .hero-h1 {
                font-size: 30px
            }

            .hs-n {
                font-size: 26px
            }

            .hs-l {
                font-size: 10px
            }

            .about-features {
                flex-direction: column;
                gap: 24px
            }

            .about-feat {
                border-right: none;
                border-bottom: 1px solid #d0d0d0;
                padding: 0 0 24px
            }

            .about-feat:last-child {
                border-bottom: none;
                padding-bottom: 0
            }

            .qc-row {
                grid-template-columns: 1fr
            }

            .about-right {
                height: 300px
            }

            .about-circle {
                width: 260px;
                height: 260px
            }
        }

        @media(max-width:360px) {
            .hero-body {
                padding: 18px 14px 18px
            }

            .hero-h1 {
                font-size: 32px
            }

            .hero-pill-txt {
                font-size: 9.5px
            }
        }

        /* ═══════════════════════════════════════════
           PRICING SECTION
        ═══════════════════════════════════════════ */
        .pricing-section {
            background: #0a0a0a;
            padding: 90px 40px
        }

        .pricing-max {
            max-width: 1160px;
            margin: 0 auto
        }

        .pricing-head {
            text-align: center;
            margin-bottom: 56px
        }

        .pricing-badge {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 18px
        }

        .pricing-badge-inner {
            position: relative;
            display: inline-block
        }

        .pricing-badge-inner::before {
            content: '';
            position: absolute;
            inset: -3px -10px;
            background: var(--red);
            transform: skew(-4deg) rotate(-1deg);
            z-index: 0;
            border-radius: 2px
        }

        .pricing-badge-txt {
            position: relative;
            z-index: 1;
            font-size: 11.5px;
            font-weight: 600;
            letter-spacing: .18em;
            text-transform: uppercase;
            color: #fff;
            padding: 3px 6px
        }

        .pricing-h2 {
            font-size: clamp(26px, 2.6vw, 38px);
            font-weight: 600;
            letter-spacing: -.03em;
            color: #fff;
            line-height: 1.15;
            margin-bottom: 12px
        }

        .pricing-sub {
            font-size: 15px;
            color: rgba(255, 255, 255, .42);
            font-weight: 400
        }

        /* Toggle */
        .pricing-toggle {
            display: inline-flex;
            align-items: center;
            gap: 12px;
            background: rgba(255, 255, 255, .06);
            border: 1px solid rgba(255, 255, 255, .1);
            border-radius: 100px;
            padding: 5px;
            margin: 0 auto 52px;
            display: flex;
            justify-content: center;
            width: fit-content
        }

        .pt-btn {
            padding: 8px 24px;
            border-radius: 100px;
            font-size: 13px;
            font-weight: 700;
            cursor: pointer;
            border: none;
            font-family: 'Satoshi', sans-serif;
            transition: all .22s;
            color: rgba(255, 255, 255, .45);
            background: transparent
        }

        .pt-btn.active {
            background: var(--red);
            color: #fff;
            box-shadow: 0 4px 16px rgba(217, 27, 42, .4)
        }

        /* Cards grid */
        .pricing-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 20px;
            align-items: start
        }

        .pc {
            border-radius: 20px;
            overflow: hidden;
            position: relative;
            transition: transform .3s
        }

        .pc:hover {
            transform: translateY(-6px)
        }

        .pc-basic {
            background: rgba(255, 255, 255, .04);
            border: 1px solid rgba(255, 255, 255, .08)
        }

        .pc-popular {
            background: var(--red);
            border: 1px solid var(--red2);
            transform: translateY(-12px)
        }

        .pc-popular:hover {
            transform: translateY(-18px)
        }

        .pc-elite {
            background: rgba(255, 255, 255, .04);
            border: 1px solid rgba(255, 255, 255, .08)
        }

        .pc-badge {
            position: absolute;
            top: 18px;
            right: 18px;
            background: #fff;
            color: var(--red);
            font-size: 10px;
            font-weight: 600;
            letter-spacing: .12em;
            text-transform: uppercase;
            padding: 4px 10px;
            border-radius: 100px
        }

        .pc-head {
            padding: 32px 32px 24px
        }

        .pc-name {
            font-size: 12px;
            font-weight: 600;
            letter-spacing: .18em;
            text-transform: uppercase;
            color: rgba(255, 255, 255, .5);
            margin-bottom: 14px
        }

        .pc-popular .pc-name {
            color: rgba(255, 255, 255, .75)
        }

        .pc-price {
            display: flex;
            align-items: flex-end;
            gap: 4px;
            margin-bottom: 6px
        }

        .pc-cur {
            font-size: 22px;
            font-weight: 700;
            color: rgba(255, 255, 255, .6);
            line-height: 1.6
        }

        .pc-amt {
            font-size: 52px;
            font-weight: 600;
            color: #fff;
            line-height: 1;
            letter-spacing: -.04em
        }

        .pc-per {
            font-size: 13px;
            color: rgba(255, 255, 255, .4);
            margin-bottom: 6px
        }

        .pc-popular .pc-per {
            color: rgba(255, 255, 255, .65)
        }

        .pc-desc {
            font-size: 13px;
            color: rgba(255, 255, 255, .4);
            line-height: 1.6
        }

        .pc-popular .pc-desc {
            color: rgba(255, 255, 255, .72)
        }

        .pc-divider {
            height: 1px;
            background: rgba(255, 255, 255, .08);
            margin: 0 32px
        }

        .pc-popular .pc-divider {
            background: rgba(255, 255, 255, .2)
        }

        .pc-body {
            padding: 24px 32px 32px
        }

        .pc-features {
            list-style: none;
            display: flex;
            flex-direction: column;
            gap: 13px;
            margin-bottom: 28px
        }

        .pc-feat {
            display: flex;
            align-items: center;
            gap: 11px;
            font-size: 13.5px;
            color: rgba(255, 255, 255, .7);
            font-weight: 500
        }

        .pc-popular .pc-feat {
            color: rgba(255, 255, 255, .9)
        }

        .pc-feat-icon {
            width: 20px;
            height: 20px;
            border-radius: 50%;
            background: rgba(255, 255, 255, .1);
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0
        }

        .pc-popular .pc-feat-icon {
            background: rgba(255, 255, 255, .22)
        }

        .pc-feat-icon i {
            font-size: 9px;
            color: #fff
        }

        .pc-feat.off {
            opacity: .3
        }

        .pc-cta {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 9px;
            width: 100%;
            padding: 14px 20px;
            border-radius: 10px;
            font-family: 'Satoshi', sans-serif;
            font-size: 14px;
            font-weight: 700;
            cursor: pointer;
            transition: all .22s;
            border: none;
            text-decoration: none
        }

        .pc-basic .pc-cta,
        .pc-elite .pc-cta {
            background: rgba(255, 255, 255, .07);
            color: #fff;
            border: 1px solid rgba(255, 255, 255, .12)
        }

        .pc-basic .pc-cta:hover,
        .pc-elite .pc-cta:hover {
            background: var(--red);
            border-color: var(--red)
        }

        .pc-popular .pc-cta {
            background: #fff;
            color: var(--red)
        }

        .pc-popular .pc-cta:hover {
            background: var(--ink);
            color: #fff
        }

        /* ═══════════════════════════════════════════
           BECOME A MEMBER CTA SECTION
        ═══════════════════════════════════════════ */
        .member-section {
            position: relative;
            overflow: hidden;
            padding: 100px 40px
        }

        .member-bg {
            position: absolute;
            inset: 0;
            background-image: url('https://images.unsplash.com/photo-1594737625785-a6cbdabd333c?w=1600&q=85');
            background-size: cover;
            background-position: center;
            filter: brightness(.25)
        }

        /* Red diagonal slash overlay */
        .member-slash {
            position: absolute;
            inset: 0;
            background: linear-gradient(105deg,
                    rgba(217, 27, 42, .72) 0%,
                    rgba(217, 27, 42, .45) 35%,
                    transparent 65%);
            z-index: 1
        }

        .member-inner {
            position: relative;
            z-index: 2;
            max-width: 1160px;
            margin: 0 auto;
            display: grid;
            grid-template-columns: 1fr 1fr;
            align-items: center;
            gap: 64px
        }

        .member-left {}

        .member-tag {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            background: rgba(255, 255, 255, .12);
            border: 1px solid rgba(255, 255, 255, .2);
            border-radius: 100px;
            padding: 6px 16px;
            font-size: 11px;
            font-weight: 700;
            letter-spacing: .16em;
            text-transform: uppercase;
            color: rgba(255, 255, 255, .8);
            margin-bottom: 24px
        }

        .member-tag i {
            font-size: 10px;
            color: #ffcc00
        }

        .member-h2 {
            font-size: clamp(32px, 3.8vw, 56px);
            font-weight: 600;
            line-height: 1.06;
            letter-spacing: -.04em;
            color: #fff;
            margin-bottom: 18px
        }

        .member-h2 span {
            color: #ffcc00
        }

        .member-p {
            font-size: 16px;
            color: rgba(255, 255, 255, .72);
            line-height: 1.75;
            margin-bottom: 36px;
            max-width: 440px
        }

        .member-btns {
            display: flex;
            gap: 12px;
            flex-wrap: wrap
        }

        .mb-primary {
            display: inline-flex;
            align-items: center;
            gap: 9px;
            background: #fff;
            color: var(--red);
            border: none;
            padding: 15px 30px;
            border-radius: 10px;
            font-family: 'Satoshi', sans-serif;
            font-size: 14px;
            font-weight: 600;
            cursor: pointer;
            transition: all .22s;
            box-shadow: 0 6px 24px rgba(0, 0, 0, .3);
            text-decoration: none
        }

        .mb-primary:hover {
            background: var(--ink);
            color: #fff;
            transform: translateY(-2px)
        }

        .mb-secondary {
            display: inline-flex;
            align-items: center;
            gap: 9px;
            background: transparent;
            border: 2px solid rgba(255, 255, 255, .45);
            color: #fff;
            padding: 15px 28px;
            border-radius: 10px;
            font-family: 'Satoshi', sans-serif;
            font-size: 14px;
            font-weight: 700;
            cursor: pointer;
            transition: all .22s;
            text-decoration: none
        }

        .mb-secondary:hover {
            border-color: #fff;
            background: rgba(255, 255, 255, .1)
        }

        /* Right: perks list */
        .member-right {}

        .member-perks {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 16px
        }

        .mp {
            background: rgba(255, 255, 255, .08);
            border: 1px solid rgba(255, 255, 255, .12);
            border-radius: 14px;
            padding: 20px 18px;
            backdrop-filter: blur(8px);
            transition: background .22s
        }

        .mp:hover {
            background: rgba(255, 255, 255, .13)
        }

        .mp-icon {
            width: 40px;
            height: 40px;
            background: var(--red);
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 12px
        }

        .mp-icon i {
            font-size: 16px;
            color: #fff
        }

        .mp-title {
            font-size: 14px;
            font-weight: 700;
            color: #fff;
            margin-bottom: 4px
        }

        .mp-desc {
            font-size: 12px;
            color: rgba(255, 255, 255, .5);
            line-height: 1.55
        }

        /* ─── Responsive: Pricing + Member ──────── */
        @media(max-width:1024px) {
            .pricing-grid {
                gap: 14px
            }

            .pc-head {
                padding: 24px 22px 18px
            }

            .pc-body {
                padding: 18px 22px 24px
            }

            .pc-divider {
                margin: 0 22px
            }

            .pc-amt {
                font-size: 44px
            }
        }

        @media(max-width:900px) {
            .pricing-section {
                padding: 70px 28px
            }

            .pricing-grid {
                grid-template-columns: 1fr;
                max-width: 420px;
                margin: 0 auto
            }

            .pc-popular {
                transform: none
            }

            .pc-popular:hover {
                transform: translateY(-6px)
            }

            .member-section {
                padding: 70px 28px
            }

            .member-inner {
                grid-template-columns: 1fr;
                gap: 44px
            }

            .member-perks {
                grid-template-columns: 1fr 1fr
            }
        }

        @media(max-width:600px) {
            .pricing-section {
                padding: 56px 16px
            }

            .pricing-grid {
                max-width: 100%
            }

            .member-section {
                padding: 56px 16px
            }

            .member-perks {
                grid-template-columns: 1fr 1fr
            }

            .member-h2 {
                font-size: 30px
            }

            .member-p {
                font-size: 14px
            }

            .mb-primary,
            .mb-secondary {
                flex: 1;
                justify-content: center;
                padding: 13px 16px;
                font-size: 13px
            }
        }

        @media(max-width:400px) {
            .member-perks {
                grid-template-columns: 1fr
            }
        }

        /* ═══════════════════════════════════════════
           GALLERY SECTION
        ═══════════════════════════════════════════ */
        .gallery-section {
            background: #0a0a0a;
            padding: 90px 40px
        }

        .gallery-max {
            max-width: 1260px;
            margin: 0 auto
        }

        .gallery-head {
            display: flex;
            align-items: flex-end;
            justify-content: space-between;
            margin-bottom: 40px;
            gap: 20px;
            flex-wrap: wrap
        }

        .gallery-badge-inner {
            position: relative;
            display: inline-block;
            margin-bottom: 14px
        }

        .gallery-badge-inner::before {
            content: '';
            position: absolute;
            inset: -3px -10px;
            background: var(--red);
            transform: skew(-4deg) rotate(-1deg);
            z-index: 0;
            border-radius: 2px
        }

        .gallery-badge-txt {
            position: relative;
            z-index: 1;
            font-size: 11.5px;
            font-weight: 600;
            letter-spacing: .18em;
            text-transform: uppercase;
            color: #fff;
            padding: 3px 6px
        }

        .gallery-h2 {
            font-size: clamp(24px, 2.4vw, 36px);
            font-weight: 600;
            letter-spacing: -.03em;
            color: #fff;
            line-height: 1.15
        }

        .gallery-view-all {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            background: transparent;
            border: 2px solid rgba(255, 255, 255, .2);
            color: rgba(255, 255, 255, .7);
            padding: 10px 22px;
            border-radius: 8px;
            font-family: 'Satoshi', sans-serif;
            font-size: 13px;
            font-weight: 700;
            cursor: pointer;
            transition: all .22s;
            text-decoration: none;
            white-space: nowrap;
            flex-shrink: 0
        }

        .gallery-view-all:hover {
            border-color: var(--red);
            color: #fff;
            background: rgba(217, 27, 42, .1)
        }

        /* Masonry-style grid */
        .gallery-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            grid-template-rows: 220px 220px;
            gap: 8px
        }

        .gi {
            position: relative;
            overflow: hidden;
            border-radius: 4px;
            cursor: pointer
        }

        .gi:nth-child(1) {
            grid-column: 1/3;
            grid-row: 1/2
        }

        .gi:nth-child(2) {
            grid-column: 3/4;
            grid-row: 1/2
        }

        .gi:nth-child(3) {
            grid-column: 4/5;
            grid-row: 1/3
        }

        .gi:nth-child(4) {
            grid-column: 1/2;
            grid-row: 2/3
        }

        .gi:nth-child(5) {
            grid-column: 2/4;
            grid-row: 2/3
        }

        .gi-bg {
            position: absolute;
            inset: 0;
            background-size: cover;
            background-position: center;
            transition: transform .5s ease, filter .5s ease;
            filter: brightness(.85)
        }

        .gi:hover .gi-bg {
            transform: scale(1.07);
            filter: brightness(1)
        }

        .gi-ov {
            position: absolute;
            inset: 0;
            background: linear-gradient(to top, rgba(0, 0, 0, .5) 0%, transparent 60%);
            z-index: 1;
            transition: opacity .3s
        }

        .gi:hover .gi-ov {
            opacity: 0
        }

        .gi-zoom {
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%) scale(0);
            width: 48px;
            height: 48px;
            background: var(--red);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            z-index: 2;
            transition: transform .3s cubic-bezier(.34, 1.56, .64, 1)
        }

        .gi:hover .gi-zoom {
            transform: translate(-50%, -50%) scale(1)
        }

        .gi-zoom i {
            font-size: 16px;
            color: #fff
        }

        @media(max-width:900px) {
            .gallery-section {
                padding: 70px 28px
            }

            .gallery-grid {
                grid-template-columns: repeat(2, 1fr);
                grid-template-rows: repeat(3, 200px)
            }

            .gi:nth-child(1) {
                grid-column: 1/3;
                grid-row: 1/2
            }

            .gi:nth-child(2) {
                grid-column: 1/2;
                grid-row: 2/3
            }

            .gi:nth-child(3) {
                grid-column: 2/3;
                grid-row: 2/4
            }

            .gi:nth-child(4) {
                grid-column: 1/2;
                grid-row: 3/4
            }

            .gi:nth-child(5) {
                grid-column: 1/2;
                grid-row: 4/5
            }

            .gallery-grid {
                grid-template-rows: 200px 200px 200px 200px
            }

            .gi:nth-child(5) {
                grid-column: 2/3;
                grid-row: 4/5
            }
        }

        @media(max-width:600px) {
            .gallery-section {
                padding: 56px 16px
            }

            .gallery-grid {
                grid-template-columns: 1fr 1fr;
                grid-template-rows: repeat(4, 160px)
            }

            .gi {
                grid-column: auto !important;
                grid-row: auto !important
            }
        }

        /* ═══════════════════════════════════════════
           BLOG SECTION
        ═══════════════════════════════════════════ */
        .blog-section {
            background: #fff;
            padding: 90px 40px
        }

        .blog-max {
            max-width: 1200px;
            margin: 0 auto
        }

        .blog-head {
            text-align: center;
            margin-bottom: 52px
        }

        .blog-badge-inner {
            position: relative;
            display: inline-block;
            margin-bottom: 16px
        }

        .blog-badge-inner::before {
            content: '';
            position: absolute;
            inset: -3px -10px;
            background: var(--red);
            transform: skew(-4deg) rotate(-1deg);
            z-index: 0;
            border-radius: 2px
        }

        .blog-badge-txt {
            position: relative;
            z-index: 1;
            font-size: 11.5px;
            font-weight: 600;
            letter-spacing: .18em;
            text-transform: uppercase;
            color: #fff;
            padding: 3px 6px
        }

        .blog-h2 {
            font-size: clamp(26px, 2.6vw, 38px);
            font-weight: 600;
            letter-spacing: -.03em;
            color: var(--ink);
            line-height: 1.15
        }

        .blog-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 28px
        }

        .blog-card {
            border-radius: 14px;
            overflow: hidden;
            border: 1px solid #eee;
            transition: transform .3s, box-shadow .3s;
            background: #fff
        }

        .blog-card:hover {
            transform: translateY(-6px);
            box-shadow: 0 16px 48px rgba(0, 0, 0, .1)
        }

        .blog-img {
            position: relative;
            height: 220px;
            overflow: hidden
        }

        .blog-img-bg {
            position: absolute;
            inset: 0;
            background-size: cover;
            background-position: center;
            transition: transform .5s ease;
            filter: grayscale(20%)
        }

        .blog-card:hover .blog-img-bg {
            transform: scale(1.06);
            filter: grayscale(0%)
        }

        .blog-cat {
            position: absolute;
            bottom: 14px;
            left: 14px;
            background: var(--red);
            color: #fff;
            font-size: 10px;
            font-weight: 600;
            letter-spacing: .12em;
            text-transform: uppercase;
            padding: 4px 12px;
            border-radius: 3px;
            z-index: 1
        }

        .blog-body {
            padding: 22px 22px 24px
        }

        .blog-meta {
            display: flex;
            align-items: center;
            gap: 14px;
            margin-bottom: 12px
        }

        .blog-meta-item {
            display: flex;
            align-items: center;
            gap: 5px;
            font-size: 11.5px;
            color: #999;
            font-weight: 500
        }

        .blog-meta-item i {
            font-size: 10px;
            color: var(--red)
        }

        .blog-title {
            font-size: 17px;
            font-weight: 600;
            letter-spacing: -.02em;
            color: var(--ink);
            line-height: 1.35;
            margin-bottom: 10px;
            transition: color .2s
        }

        .blog-card:hover .blog-title {
            color: var(--red)
        }

        .blog-excerpt {
            font-size: 13px;
            color: #777;
            line-height: 1.7;
            margin-bottom: 18px
        }

        .blog-read {
            display: inline-flex;
            align-items: center;
            gap: 7px;
            font-size: 12.5px;
            font-weight: 700;
            color: var(--red);
            text-decoration: none;
            letter-spacing: .04em;
            text-transform: uppercase;
            transition: gap .22s
        }

        .blog-read:hover {
            gap: 12px
        }

        .blog-read i {
            font-size: 11px
        }

        @media(max-width:900px) {
            .blog-section {
                padding: 70px 28px
            }

            .blog-grid {
                grid-template-columns: 1fr 1fr;
                gap: 20px
            }
        }

        @media(max-width:600px) {
            .blog-section {
                padding: 56px 16px
            }

            .blog-grid {
                grid-template-columns: 1fr;
                gap: 20px
            }
        }

        /* FOOTER */
        footer {
            background: #080808;
            padding: 64px 40px 0
        }

        .footer-max {
            max-width: 1360px;
            margin: 0 auto
        }

        .footer-top {
            display: grid;
            grid-template-columns: 2.2fr 1fr 1fr 1.6fr;
            gap: 52px;
            padding-bottom: 52px;
            border-bottom: 1px solid rgba(255, 255, 255, .07)
        }

        .footer-logo-wrap {
            display: inline-flex;
            align-items: center;
            gap: 10px;
            text-decoration: none;
            margin-bottom: 16px
        }

        .footer-logo-hex {
            width: 38px;
            height: 38px;
            background: var(--red);
            clip-path: polygon(50% 0%, 100% 25%, 100% 75%, 50% 100%, 0% 75%, 0% 25%);
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0
        }

        .footer-logo-hex span {
            font-weight: 500;
            font-size: 14px;
            color: #fff
        }

        .footer-logo-name {
            display: block;
            font-weight: 500;
            font-size: 15px;
            color: #fff;
            letter-spacing: -.02em
        }

        .footer-logo-sub {
            display: block;
            font-size: 9.5px;
            font-weight: 500;
            color: rgba(255, 255, 255, .3);
            letter-spacing: .14em;
            text-transform: uppercase
        }

        .footer-desc {
            font-size: 13px;
            color: rgba(255, 255, 255, 0.751);
            line-height: 1.8;
            margin-bottom: 22px;
            max-width: 280px
        }

        .footer-socials {
            display: flex;
            gap: 8px
        }

        .footer-soc {
            width: 36px;
            height: 36px;
            border-radius: 9px;
            background: rgba(255, 255, 255, .06);
            border: 1px solid rgba(255, 255, 255, .08);
            display: flex;
            align-items: center;
            justify-content: center;
            text-decoration: none;
            transition: all .2s
        }

        .footer-soc:hover {
            background: rgba(217, 27, 42, .2);
            border-color: rgba(217, 27, 42, .3)
        }

        .footer-soc i {
            font-size: 13px;
            color: rgb(255, 255, 255);
            transition: color .2s
        }

        .footer-col-title {
            font-size: 11px;
            font-weight: 700;
            letter-spacing: .18em;
            text-transform: uppercase;
            color: rgb(255, 255, 255);
            margin-bottom: 18px
        }

        .footer-links {
            list-style: none
        }

        .footer-links li {
            margin-bottom: 10px
        }

        .footer-links a {
            font-size: 13.5px;
            color: rgba(255, 255, 255, 0.893);
            text-decoration: none;
            font-weight: 400;
            transition: color .2s
        }

        .footer-links a:hover {
            color: rgba(255, 255, 255, .85)
        }

        .footer-ci {
            display: flex;
            gap: 11px;
            margin-bottom: 13px;
            align-items: flex-start
        }

        .footer-ci-icon {
            width: 30px;
            height: 30px;
            border-radius: 8px;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0
        }

        .footer-ci-icon i {
            font-size: 11px;
            color: white;
        }

        .footer-ci-text {
            font-size: 13px;
            color: rgba(255, 255, 255, 0.902);
            line-height: 1.65
        }

        .footer-bottom {
            padding: 22px 0;
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 12px
        }

        .footer-copy {
            font-size: 12px;
            color: rgba(255, 255, 255, 0.863)
        }

        .footer-certs {
            display: flex;
            gap: 8px;
            flex-wrap: wrap
        }

        .footer-cert {
            padding: 4px 12px;
            border: 1px solid rgba(255, 255, 255, .08);
            border-radius: 100px;
            font-size: 10px;
            font-weight: 700;
            color: rgba(255, 255, 255, .25);
            letter-spacing: .08em;
            text-transform: uppercase
        }

        .nb-logo-img {
            height: 42px;
            width: auto;
            object-fit: contain;
            display: block
        }

        .nb-logo-fallback {
            display: flex;
            align-items: center;
            gap: 10px
        }

        .m-logo-img {
            height: 34px;
            width: auto;
            object-fit: contain;
            display: block
        }

        .footer-logo-img {
            height: 38px;
            width: auto;
            object-fit: contain;
            display: block
        }

        /* ═══════════════════════════════════════════
           FEATURED SERVICES SECTION
        ═══════════════════════════════════════════ */
        .services-section {
            background: #fff;
            padding: 80px 40px 80px
        }

        .services-max {
            max-width: 1200px;
            margin: 0 auto
        }

        .services-head {
            text-align: center;
            margin-bottom: 48px
        }

        .services-badge {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 18px;
            position: relative
        }

        .services-badge-inner {
            position: relative;
            display: inline-block
        }

        .services-badge-inner::before {
            content: '';
            position: absolute;
            inset: -3px -10px;
            background: var(--red);
            transform: skew(-4deg) rotate(-1deg);
            z-index: 0;
            border-radius: 2px
        }

        .services-badge-txt {
            position: relative;
            z-index: 1;
            font-size: 11.5px;
            font-weight: 600;
            letter-spacing: .18em;
            text-transform: uppercase;
            color: #fff;
            padding: 3px 6px
        }

        .services-h2 {
            font-size: clamp(26px, 2.6vw, 38px);
            font-weight: 600;
            letter-spacing: -.03em;
            color: var(--ink);
            line-height: 1.15
        }

        /* Grid layout — matches reference exactly */
        /* ═══════════════════════════════════════════
           SERVICES GRID — exact match to reference
           4-column base:
           Row 1: [LARGE=col1-3] [small=col3] [small=col4]
           Row 2: [small=col1]   [small=col2] [LARGE=col3-5]
        ═══════════════════════════════════════════ */
        .services-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            grid-template-rows: 300px 310px;
            gap: 6px
        }

        /* Row 1: Large card takes cols 1-2 */
        .sc-large {
            grid-column: 1 / 3;
            grid-row: 1 / 2
        }

        /* Row 1: two small cards cols 3 & 4 */
        .sc-tr1 {
            grid-column: 3 / 4;
            grid-row: 1 / 2
        }

        .sc-tr2 {
            grid-column: 4 / 5;
            grid-row: 1 / 2
        }

        /* Row 2: two small cards cols 1 & 2 */
        .sc-b1 {
            grid-column: 1 / 2;
            grid-row: 2 / 3
        }

        .sc-b2 {
            grid-column: 2 / 3;
            grid-row: 2 / 3
        }

        /* Row 2: Large card takes cols 3-4 */
        .sc-b3 {
            grid-column: 3 / 5;
            grid-row: 2 / 3
        }

        /* Card base */
        .svc-card {
            position: relative;
            overflow: hidden;
            border-radius: 0;
            cursor: pointer
        }

        .svc-card-bg {
            position: absolute;
            inset: 0;
            background-size: cover;
            background-position: center;
            filter: grayscale(100%);
            transition: filter .45s ease, transform .45s ease
        }

        .svc-card:hover .svc-card-bg {
            filter: grayscale(0%);
            transform: scale(1.04)
        }

        /* Dark overlay */
        .svc-card-ov {
            position: absolute;
            inset: 0;
            background: linear-gradient(to top, rgba(0, 0, 0, .72) 0%, rgba(0, 0, 0, .18) 55%, rgba(0, 0, 0, .08) 100%);
            z-index: 1
        }

        /* Content inside card */
        .svc-card-content {
            position: absolute;
            inset: 0;
            z-index: 2;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            padding: 20px 22px 22px
        }

        /* Icon top-left */
        .svc-icon {
            width: 42px;
            height: 42px;
            display: flex;
            align-items: center;
            justify-content: center;
            background: rgba(255, 255, 255, .15);
            border-radius: 50%;
            flex-shrink: 0
        }

        .svc-icon i {
            font-size: 17px;
            color: #fff
        }

        /* Bottom area: title + schedule pill */
        .svc-bottom {}

        .svc-title {
            font-size: 22px;
            font-weight: 700;
            color: #fff;
            letter-spacing: -.02em;
            margin-bottom: 10px;
            line-height: 1.2
        }

        .sc-large .svc-title {
            font-size: 30px
        }

        .sc-b3 .svc-title {
            font-size: 30px
        }

        .svc-schedule {
            display: inline-flex;
            align-items: center;
            background: var(--red);
            color: #fff;
            font-size: 12px;
            font-weight: 600;
            padding: 5px 12px;
            border-radius: 3px
        }

        /* Responsive */
        @media(max-width:1024px) {
            .services-grid {
                grid-template-rows: 270px 285px
            }
        }

        @media(max-width:900px) {
            .services-section {
                padding: 60px 28px 60px
            }

            /* 2-col pairing */
            .services-grid {
                grid-template-columns: repeat(2, 1fr);
                grid-template-rows: 250px 250px 260px
            }

            .sc-large {
                grid-column: 1 / 2;
                grid-row: 1 / 2
            }

            .sc-tr1 {
                grid-column: 2 / 3;
                grid-row: 1 / 2
            }

            .sc-tr2 {
                grid-column: 1 / 2;
                grid-row: 2 / 3
            }

            .sc-b1 {
                grid-column: 2 / 3;
                grid-row: 2 / 3
            }

            .sc-b2 {
                grid-column: 1 / 2;
                grid-row: 3 / 4
            }

            .sc-b3 {
                grid-column: 2 / 3;
                grid-row: 3 / 4
            }
        }

        @media(max-width:600px) {
            .services-section {
                padding: 48px 16px 48px
            }

            .services-grid {
                grid-template-columns: 1fr;
                grid-template-rows: none
            }

            .sc-large,
            .sc-tr1,
            .sc-tr2,
            .sc-b1,
            .sc-b2,
            .sc-b3 {
                grid-column: auto;
                grid-row: auto
            }

            .svc-card {
                height: 230px
            }

            .sc-large,
            .sc-b3 {
                height: 260px
            }
        }

        /* ═══════════════════════════════════════════
           SHARED RESPONSIVE BREAKPOINTS
        ═══════════════════════════════════════════ */
        @media(max-width:1200px) {
            footer {
                padding-left: 28px;
                padding-right: 28px
            }

            .services-section {
                padding-left: 28px;
                padding-right: 28px
            }

            .footer-top {
                grid-template-columns: 1.6fr 1fr 1fr 1.4fr;
                gap: 36px
            }
        }

        @media(max-width:1024px) {
            .footer-top {
                grid-template-columns: 1fr 1fr;
                gap: 32px
            }

            .footer-top>.footer-brand {
                grid-column: 1 / -1
            }

            .blog-grid {
                grid-template-columns: 1fr 1fr;
                gap: 20px
            }
        }

        @media(max-width:900px) {
            .footer-top {
                grid-template-columns: 1fr 1fr;
                gap: 28px
            }

            .pricing-toggle {
                flex-wrap: wrap;
                justify-content: center;
                width: auto;
                padding: 8px
            }
        }

        @media(max-width:768px) {
            footer {
                padding: 56px 16px 0
            }

            .footer-top {
                grid-template-columns: 1fr 1fr;
                gap: 24px
            }

            .footer-top>.footer-brand {
                grid-column: 1 / -1
            }

            .footer-top>div:last-child {
                grid-column: 1 / -1
            }

            .footer-bottom {
                flex-direction: column;
                align-items: flex-start
            }

            .pricing-section {
                padding: 56px 18px
            }

            .gallery-section {
                padding: 56px 18px
            }

            .blog-section {
                padding: 56px 18px
            }
        }

        @media(max-width:480px) {
            .footer-top {
                grid-template-columns: 1fr
            }

            .footer-top>.footer-brand,
            .footer-top>div:last-child {
                grid-column: auto
            }

            .pricing-grid {
                gap: 14px
            }

            .member-section {
                padding: 48px 16px
            }
        }
    </style>
</head>

<body>
    <div id="prog"></div>

    <!-- DESKTOP TOPBAR -->
    <div class="d-topbar">
        <div class="inner">
            <div class="tb-left">
                <a href="tel:+919876543210" class="tb-item"><i class="fa-solid fa-phone"></i>+91 98765 43210</a>
                <div class="tb-div"></div>
                <a href="mailto:info@infinityfitnessden.in" class="tb-item"><i
                        class="fa-solid fa-envelope"></i>info@infinityfitnessden.in</a>
                <div class="tb-div"></div>
                <span class="tb-item"><i class="fa-solid fa-location-dot"></i>Near Khandagiri, Bhubaneswar, Odisha — 751024</span>
            </div>
            <div class="tb-right">
                <div class="tb-socials">
                    <a href="#" class="tb-soc"><i class="fa-brands fa-linkedin-in"></i></a>
                    <a href="#" class="tb-soc"><i class="fa-brands fa-instagram"></i></a>
                    <a href="#" class="tb-soc"><i class="fa-brands fa-whatsapp"></i></a>
                    <a href="#" class="tb-soc"><i class="fa-brands fa-youtube"></i></a>
                </div>
                <div class="tb-div"></div>
                <button class="tb-btn"><i class="fa-solid fa-download fa-xs"></i> Membership</button>
            </div>
        </div>
    </div>

    <!-- DESKTOP NAVBAR -->
    <nav class="d-navbar" id="navbar">
        <div class="inner">
            <a href="#" class="nb-logo">
                <div class="nb-logo-fallback" style="display:flex;align-items:center;gap:9px">
                    <div class="nb-logo-txt">
                        <span class="nb-name">Infinity </span>
                        <span class="nb-sub">Fitness Den</span>
                    </div>
                </div>
            </a>
            <div class="nb-links">
                <a href="#" class="nb-link active">Home</a>
                <a href="#about" class="nb-link">About</a>
                <a href="#services" class="nb-link">Classes</a>
                <a href="#trainers" class="nb-link">Trainers</a>
                <a href="#pricing" class="nb-link">Pricing</a>
                <a href="#gallery" class="nb-link">Gallery</a>
                <a href="#contact" class="nb-link">Contact</a>
            </div>
            <div class="nb-right">
                <a href="tel:+919876543210" class="nb-phone"><i class="fa-solid fa-phone"></i>+91 98765 43210</a>
                <button class="nb-cta"><i class="fa-solid fa-bolt"></i> Join Now</button>
            </div>
        </div>
    </nav>

    <!-- MOBILE TOPBAR -->
    <div class="m-topbar" id="m-topbar">
        <div class="m-top-row">
            <a href="#" class="m-logo">
                <div class="m-logo-fallback" style="display:flex;align-items:center;gap:9px">
                    <div class="m-hex"><span>∞</span></div>
                    <div>
                        <span class="m-logo-name">Infinity Fitness</span>
                        <span class="m-logo-sub">Den</span>
                    </div>
                </div>
            </a>
            <button class="m-quote"><i class="fa-solid fa-bolt fa-xs"></i> Join Now</button>
        </div>
        <div class="m-nav-row" id="m-nav-row">
            <a href="#" class="m-nav-link active" data-s="home">Home</a>
            <a href="#about" class="m-nav-link" data-s="about">About</a>
            <a href="#services" class="m-nav-link" data-s="services">Classes</a>
            <a href="#trainers" class="m-nav-link" data-s="trainers">Trainers</a>
            <a href="#pricing" class="m-nav-link" data-s="pricing">Pricing</a>
            <a href="#gallery" class="m-nav-link" data-s="gallery">Gallery</a>
            <a href="#contact" class="m-nav-link" data-s="contact">Contact</a>
        </div>
    </div>

    <!-- HERO -->
    <section class="hero" id="home">
        <div class="hero-slides">
            <div class="hero-slide active"
                style="background-image:url('https://images.unsplash.com/photo-1534438327276-14e5300c3a48?w=1600&q=85')">
            </div>
            <div class="hero-slide"
                style="background-image:url('https://images.unsplash.com/photo-1571902943202-507ec2618e8f?w=1600&q=85')">
            </div>
            <div class="hero-slide"
                style="background-image:url('https://images.unsplash.com/photo-1517836357463-d25dfeac3438?w=1600&q=85')">
            </div>
            <div class="hero-slide"
                style="background-image:url('https://images.unsplash.com/photo-1583454110551-21f2fa2afe61?w=1600&q=85')">
            </div>
        </div>
        <div class="hero-ov1"></div>
        <div class="hero-ov2"></div>

        <div class="hero-body">
            <div class="hero-left">
                <div class="hero-pill au d1">
                    <div class="hero-pill-dot"></div>
                    <span class="hero-pill-txt">Bhubaneswar's #1 Fitness Destination Since 2018</span>
                </div>
                <h1 class="hero-h1 au d2">
                    Infinity <span class="red">Fitness</span> Den<br>
                    Stronger. Leaner. Unstoppable.<br>
                    <span class="since-small">Est. 2018 · Bhubaneswar</span>
                </h1>
                <p class="hero-p au d3">Bhubaneswar's most premium gym — world-class equipment, expert personal
                    trainers, and a high-energy community built to push you beyond your limits every single day.</p>
                <div class="hero-btns au d4">
                    <button class="btn-red"><i class="fa-solid fa-bolt"></i> Start Free Trial</button>
                    <button class="btn-outline"><i class="fa-regular fa-circle-play"></i> View Programs</button>
                </div>
                <div class="hero-stats au d5">
                    <div class="hs">
                        <div class="hs-n" data-target="5000">0<sub>+</sub></div>
                        <div class="hs-l">Members Trained</div>
                    </div>
                    <div class="hs">
                        <div class="hs-n" data-target="20">0<sub>+</sub></div>
                        <div class="hs-l">Expert Trainers</div>
                    </div>
                    <div class="hs">
                        <div class="hs-n">15<sub>+</sub></div>
                        <div class="hs-l">Fitness Programs</div>
                    </div>
                    <div class="hs">
                        <div class="hs-n">6<sub>+</sub></div>
                        <div class="hs-l">Years of Excellence</div>
                    </div>
                </div>
            </div>

        </div>

        <div class="hero-dots">
            <div class="hero-dot active" data-i="0"></div>
            <div class="hero-dot" data-i="1"></div>
            <div class="hero-dot" data-i="2"></div>
            <div class="hero-dot" data-i="3"></div>
        </div>
    </section>

    <!-- TICKER -->
    <div class="ticker">
        <div class="ticker-track">
            <span class="ti on"><i class="fa-solid fa-star" style="font-size:8px;color:var(--red)"></i> Weight
                Training</span><span class="ti"><span class="ti-sep">◆</span></span>
            <span class="ti on"><i class="fa-solid fa-star" style="font-size:8px;color:var(--red)"></i> Cardio
                Zone</span><span class="ti"><span class="ti-sep">◆</span></span>
            <span class="ti on"><i class="fa-solid fa-star" style="font-size:8px;color:var(--red)"></i>
                CrossFit</span><span class="ti"><span class="ti-sep">◆</span></span>
            <span class="ti on"><i class="fa-solid fa-star" style="font-size:8px;color:var(--red)"></i> Yoga &amp;
                Zumba</span><span class="ti"><span class="ti-sep">◆</span></span>
            <span class="ti on"><i class="fa-solid fa-star" style="font-size:8px;color:var(--red)"></i> Personal
                Training</span><span class="ti"><span class="ti-sep">◆</span></span>
            <span class="ti on"><i class="fa-solid fa-star" style="font-size:8px;color:var(--red)"></i> Bhubaneswar's
                Best Gym</span><span class="ti"><span class="ti-sep">◆</span></span>
            <span class="ti on"><i class="fa-solid fa-star" style="font-size:8px;color:var(--red)"></i> AC
                Facility</span><span class="ti"><span class="ti-sep">◆</span></span>
            <span class="ti on"><i class="fa-solid fa-star" style="font-size:8px;color:var(--red)"></i> Open
                5am–11pm</span><span class="ti"><span class="ti-sep">◆</span></span>
            <span class="ti on"><i class="fa-solid fa-star" style="font-size:8px;color:var(--red)"></i> Weight
                Training</span><span class="ti"><span class="ti-sep">◆</span></span>
            <span class="ti on"><i class="fa-solid fa-star" style="font-size:8px;color:var(--red)"></i> Cardio
                Zone</span><span class="ti"><span class="ti-sep">◆</span></span>
            <span class="ti on"><i class="fa-solid fa-star" style="font-size:8px;color:var(--red)"></i>
                CrossFit</span><span class="ti"><span class="ti-sep">◆</span></span>
            <span class="ti on"><i class="fa-solid fa-star" style="font-size:8px;color:var(--red)"></i> Yoga &amp;
                Zumba</span><span class="ti"><span class="ti-sep">◆</span></span>
            <span class="ti on"><i class="fa-solid fa-star" style="font-size:8px;color:var(--red)"></i> Personal
                Training</span><span class="ti"><span class="ti-sep">◆</span></span>
            <span class="ti on"><i class="fa-solid fa-star" style="font-size:8px;color:var(--red)"></i> Bhubaneswar's
                Best Gym</span><span class="ti"><span class="ti-sep">◆</span></span>
            <span class="ti on"><i class="fa-solid fa-star" style="font-size:8px;color:var(--red)"></i> AC
                Facility</span><span class="ti"><span class="ti-sep">◆</span></span>
            <span class="ti on"><i class="fa-solid fa-star" style="font-size:8px;color:var(--red)"></i> Open
                5am–11pm</span><span class="ti"><span class="ti-sep">◆</span></span>
        </div>
    </div>


    <!-- ═══════════════════════════════════════════
         WHO WE ARE / ABOUT SECTION
    ═══════════════════════════════════════════ -->
    <section class="about-section" id="about">
        <div class="about-inner">
            <!-- LEFT -->
            <div class="about-left au">
                <div class="about-badge">
                    <div class="about-badge-inner">
                        <span class="about-badge-txt">Who We Are</span>
                    </div>
                </div>

                <h2 class="about-h2">Take Your Health And Body To<br>The Next Level</h2>

                <p class="about-p">Infinity Fitness Den is Bhubaneswar's most premium gym — a high-energy training
                    ground built for real results. With world-class equipment, certified personal trainers, and an
                    electrifying atmosphere, we turn your fitness goals into your daily reality.</p>

                <!-- 3 Feature Columns -->
                <div class="about-features">
                    <div class="about-feat">
                        <div class="af-icon">
                            <svg viewBox="0 0 64 64" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <circle cx="32" cy="14" r="8" stroke="#D91B2A" stroke-width="2.5" fill="none" />
                                <path d="M14 54c0-9.94 8.06-18 18-18s18 8.06 18 18" stroke="#D91B2A" stroke-width="2.5"
                                    fill="none" stroke-linecap="round" />
                                <line x1="32" y1="36" x2="32" y2="42" stroke="#D91B2A" stroke-width="2.5"
                                    stroke-linecap="round" />
                                <line x1="24" y1="40" x2="32" y2="44" stroke="#D91B2A" stroke-width="2.5"
                                    stroke-linecap="round" />
                                <line x1="40" y1="40" x2="32" y2="44" stroke="#D91B2A" stroke-width="2.5"
                                    stroke-linecap="round" />
                            </svg>
                        </div>
                        <div class="af-title">Professional<br>Trainers</div>
                    </div>
                    <div class="about-feat">
                        <div class="af-icon">
                            <svg viewBox="0 0 64 64" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <circle cx="18" cy="32" r="9" stroke="#D91B2A" stroke-width="2.5" fill="none" />
                                <circle cx="46" cy="32" r="9" stroke="#D91B2A" stroke-width="2.5" fill="none" />
                                <line x1="27" y1="32" x2="37" y2="32" stroke="#D91B2A" stroke-width="2.5"
                                    stroke-linecap="round" />
                                <line x1="9" y1="32" x2="4" y2="32" stroke="#D91B2A" stroke-width="2.5"
                                    stroke-linecap="round" />
                                <line x1="55" y1="32" x2="60" y2="32" stroke="#D91B2A" stroke-width="2.5"
                                    stroke-linecap="round" />
                            </svg>
                        </div>
                        <div class="af-title">Modern<br>Equipment</div>
                    </div>
                    <div class="about-feat">
                        <div class="af-icon">
                            <svg viewBox="0 0 64 64" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <rect x="4" y="26" width="8" height="12" rx="2" stroke="#D91B2A" stroke-width="2.5"
                                    fill="none" />
                                <rect x="52" y="26" width="8" height="12" rx="2" stroke="#D91B2A" stroke-width="2.5"
                                    fill="none" />
                                <rect x="14" y="22" width="6" height="20" rx="2" stroke="#D91B2A" stroke-width="2.5"
                                    fill="none" />
                                <rect x="44" y="22" width="6" height="20" rx="2" stroke="#D91B2A" stroke-width="2.5"
                                    fill="none" />
                                <line x1="20" y1="32" x2="44" y2="32" stroke="#D91B2A" stroke-width="2.5"
                                    stroke-linecap="round" />
                            </svg>
                        </div>
                        <div class="af-title">Body Building<br>Machine</div>
                    </div>
                </div>

                <a href="#services" class="about-tour-btn">
                    Take a Tour
                    <span class="btn-arrow">
                        <svg width="16" height="16" viewBox="0 0 16 16" fill="none">
                            <path d="M3 8H13M13 8L9 4M13 8L9 12" stroke="currentColor" stroke-width="1.8"
                                stroke-linecap="round" stroke-linejoin="round" />
                        </svg>
                    </span>
                </a>
            </div>

            <!-- RIGHT -->
            <div class="about-right">
                <!-- Dot grid decoration top-right -->
                <div class="about-dotgrid"></div>
                <!-- Vertical RUNNING watermark -->
                <div class="about-watermark">RUNNING</div>
                <!-- Red circle -->
                <div class="about-circle">
                    <!-- Wave lines on circle surface -->
                    <svg class="about-waves" width="90" height="52" viewBox="0 0 90 52" fill="none"
                        xmlns="http://www.w3.org/2000/svg">
                        <path d="M4 12 Q16 4 28 12 Q40 20 52 12 Q64 4 76 12 Q88 20 90 12" stroke="white"
                            stroke-width="3" fill="none" stroke-linecap="round" />
                        <path d="M4 28 Q16 20 28 28 Q40 36 52 28 Q64 20 76 28 Q88 36 90 28" stroke="white"
                            stroke-width="3" fill="none" stroke-linecap="round" />
                        <path d="M4 44 Q16 36 28 44 Q40 52 52 44 Q64 36 76 44 Q88 52 90 44" stroke="white"
                            stroke-width="3" fill="none" stroke-linecap="round" />
                    </svg>
                </div>
                <!-- Figure image -->
                <img src="assets/img/about-4.png" alt="Infinity Fitness Den athlete" class="about-figure"
                    onerror="this.style.display='none'">
            </div>
        </div>
    </section>




    <!-- ═══════════════════════════════════════════
         FEATURED SERVICES SECTION
    ═══════════════════════════════════════════ -->
    <section class="services-section" id="services">
        <div class="services-max">
            <div class="services-head au">
                <div class="services-badge">
                    <div class="services-badge-inner">
                        <span class="services-badge-txt">Our Featured Classes</span>
                    </div>
                </div>
                <h2 class="services-h2">We Are Offering Best Flexible<br>Fitness Classes</h2>
            </div>

            <div class="services-grid">

                <!-- LARGE CARD — Cycling -->
                <div class="svc-card sc-large au d1">
                    <div class="svc-card-bg"
                        style="background-image:url('https://images.unsplash.com/photo-1534787238916-9ba6764efd4f?w=900&q=85');background-color:#222">
                    </div>
                    <div class="svc-card-ov"></div>
                    <div class="svc-card-content">
                        <div class="svc-icon"><i class="fa-solid fa-person-biking"></i></div>
                        <div class="svc-bottom">
                            <div class="svc-title">Cycling</div>
                            <span class="svc-schedule">Wednesday: 9:00am–10:00am</span>
                        </div>
                    </div>
                </div>

                <!-- TOP RIGHT 1 — Yoga -->
                <div class="svc-card sc-tr1 au d2">
                    <div class="svc-card-bg"
                        style="background-image:url('https://images.unsplash.com/photo-1588286840104-8957b019727f?w=700&q=85');background-color:#333">
                    </div>
                    <div class="svc-card-ov"></div>
                    <div class="svc-card-content">
                        <div class="svc-icon"><i class="fa-solid fa-spa"></i></div>
                        <div class="svc-bottom">
                            <div class="svc-title">Yoga</div>
                            <span class="svc-schedule">Tuesday: 11:00am–12:00pm</span>
                        </div>
                    </div>
                </div>

                <!-- TOP RIGHT 2 — Power -->
                <div class="svc-card sc-tr2 au d3">
                    <div class="svc-card-bg"
                        style="background-image:url('https://images.unsplash.com/photo-1526506118085-60ce8714f8c5?w=700&q=85');background-color:#2a2a2a">
                    </div>
                    <div class="svc-card-ov"></div>
                    <div class="svc-card-content">
                        <div class="svc-icon"><i class="fa-solid fa-dumbbell"></i></div>
                        <div class="svc-bottom">
                            <div class="svc-title">Power</div>
                            <span class="svc-schedule">Saturday: 9:00am–10:00am</span>
                        </div>
                    </div>
                </div>

                <!-- BOTTOM 1 — Meditation -->
                <div class="svc-card sc-b1 au d2">
                    <div class="svc-card-bg"
                        style="background-image:url('https://images.unsplash.com/photo-1599901860904-17e6ed7083a0?w=700&q=85');background-color:#1e1e1e">
                    </div>
                    <div class="svc-card-ov"></div>
                    <div class="svc-card-content">
                        <div class="svc-icon"><i class="fa-solid fa-brain"></i></div>
                        <div class="svc-bottom">
                            <div class="svc-title">Meditation</div>
                            <span class="svc-schedule">Friday: 1:00pm–2:00pm</span>
                        </div>
                    </div>
                </div>

                <!-- BOTTOM 2 — Karate -->
                <div class="svc-card sc-b2 au d3">
                    <div class="svc-card-bg"
                        style="background-image:url('https://images.unsplash.com/photo-1555597673-b21d5c935865?w=700&q=85');background-color:#2d2d2d">
                    </div>
                    <div class="svc-card-ov"></div>
                    <div class="svc-card-content">
                        <div class="svc-icon"><i class="fa-solid fa-hand-fist"></i></div>
                        <div class="svc-bottom">
                            <div class="svc-title">Karate</div>
                            <span class="svc-schedule">Friday: 10:00am–11:00am</span>
                        </div>
                    </div>
                </div>

                <!-- BOTTOM 3 — Workout -->
                <div class="svc-card sc-b3 au d4">
                    <div class="svc-card-bg"
                        style="background-image:url('https://images.unsplash.com/photo-1581009146145-b5ef050c2e1e?w=700&q=85');background-color:#262626">
                    </div>
                    <div class="svc-card-ov"></div>
                    <div class="svc-card-content">
                        <div class="svc-icon"><i class="fa-solid fa-fire-flame-curved"></i></div>
                        <div class="svc-bottom">
                            <div class="svc-title">Workout</div>
                            <span class="svc-schedule">Friday: 4:00pm–5:00pm</span>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </section>


    <!-- ═══════════════════════════════════════════
         TRAINERS / TEAM SECTION
    ═══════════════════════════════════════════ -->
    <section id="trainers" class="bg-[#0a0a0a] py-20 px-10 max-[768px]:px-5 max-[768px]:py-14">
        <div class="max-w-[1200px] mx-auto">

            <!-- Head -->
            <div class="text-center mb-12 au">
                <div class="inline-block relative mb-4">
                    <span
                        class="absolute inset-[-3px_-10px] bg-[var(--red)] skew-x-[-4deg] rotate-[-1deg] rounded-[2px] z-0 block"></span>
                    <span
                        class="relative z-10 text-[11px] font-[800] tracking-[.18em] uppercase text-white px-2 py-[3px]">Expert
                        Trainers</span>
                </div>
                <h2 class="text-[clamp(26px,2.6vw,38px)] font-[600] tracking-[-0.03em] text-white leading-[1.15]">Meet
                    The People Who Will<br>Transform Your Body</h2>
            </div>

            <!-- Cards grid -->
            <div class="grid grid-cols-3 gap-4 max-[900px]:grid-cols-2 max-[480px]:grid-cols-1">

                <!-- Trainer 1 -->
                <div
                    class="group relative bg-[#141414] border border-white/[0.06] rounded-2xl overflow-hidden transition-all hover:-translate-y-2 hover:border-[var(--red)]/40 hover:shadow-xl hover:shadow-red-900/20 au d1">
                    <div class="relative h-[200px] overflow-hidden">
                        <img src="https://images.unsplash.com/photo-1571019613454-1cb2f99b2d8b?w=500&q=85"
                            alt="Arjun Sharma"
                            class="w-full h-full object-cover object-top transition-transform duration-500 group-hover:scale-105 grayscale-[20%]">
                        <div class="absolute inset-0 bg-gradient-to-t from-[#141414] via-transparent to-transparent">
                        </div>
                        <!-- social icons -->
                        <div
                            class="absolute top-3 right-3 flex flex-col gap-2 opacity-0 group-hover:opacity-100 transition-opacity">
                            <a href="#" class="w-8 h-8 rounded-full bg-[var(--red)] flex items-center justify-center"><i
                                    class="fa-brands fa-instagram text-white text-xs"></i></a>
                            <a href="#" class="w-8 h-8 rounded-full bg-[var(--red)] flex items-center justify-center"><i
                                    class="fa-brands fa-linkedin-in text-white text-xs"></i></a>
                        </div>
                    </div>
                    <div class="p-5">
                        <div class="text-white font-[800] text-[16px] tracking-[-0.02em] mb-1">Arjun Sharma</div>
                        <div class="text-[var(--red)] text-[11px] font-[700] tracking-[.1em] uppercase mb-3">Head
                            Trainer & Founder</div>
                        <div class="flex flex-wrap gap-1.5 mb-4">
                            <span
                                class="text-[10px] font-[700] tracking-[.08em] uppercase bg-white/[0.06] text-white/60 px-2.5 py-1 rounded-full">NSCA</span>
                            <span
                                class="text-[10px] font-[700] tracking-[.08em] uppercase bg-white/[0.06] text-white/60 px-2.5 py-1 rounded-full">Strength</span>
                            <span
                                class="text-[10px] font-[700] tracking-[.08em] uppercase bg-white/[0.06] text-white/60 px-2.5 py-1 rounded-full">12
                                Yrs</span>
                        </div>
                        <div class="text-[12.5px] text-white/45 leading-[1.7]">Specialises in strength & conditioning,
                            body recomposition, and athlete performance.</div>
                    </div>
                </div>

                <!-- Trainer 2 -->
                <div
                    class="group relative bg-[#141414] border border-white/[0.06] rounded-2xl overflow-hidden transition-all hover:-translate-y-2 hover:border-[var(--red)]/40 hover:shadow-xl hover:shadow-red-900/20 au d2">
                    <div class="relative h-[200px] overflow-hidden">
                        <img src="https://images.unsplash.com/photo-1594381898411-846e7d193883?w=500&q=85"
                            alt="Priya Mohanty"
                            class="w-full h-full object-cover object-top transition-transform duration-500 group-hover:scale-105 grayscale-[20%]">
                        <div class="absolute inset-0 bg-gradient-to-t from-[#141414] via-transparent to-transparent">
                        </div>
                        <div
                            class="absolute top-3 right-3 flex flex-col gap-2 opacity-0 group-hover:opacity-100 transition-opacity">
                            <a href="#" class="w-8 h-8 rounded-full bg-[var(--red)] flex items-center justify-center"><i
                                    class="fa-brands fa-instagram text-white text-xs"></i></a>
                            <a href="#" class="w-8 h-8 rounded-full bg-[var(--red)] flex items-center justify-center"><i
                                    class="fa-brands fa-youtube text-white text-xs"></i></a>
                        </div>
                    </div>
                    <div class="p-5">
                        <div class="text-white font-[800] text-[16px] tracking-[-0.02em] mb-1">Priya Mohanty</div>
                        <div class="text-[var(--red)] text-[11px] font-[700] tracking-[.1em] uppercase mb-3">Yoga &
                            Wellness Coach</div>
                        <div class="flex flex-wrap gap-1.5 mb-4">
                            <span
                                class="text-[10px] font-[700] tracking-[.08em] uppercase bg-white/[0.06] text-white/60 px-2.5 py-1 rounded-full">ACE</span>
                            <span
                                class="text-[10px] font-[700] tracking-[.08em] uppercase bg-white/[0.06] text-white/60 px-2.5 py-1 rounded-full">Yoga
                                RYT500</span>
                            <span
                                class="text-[10px] font-[700] tracking-[.08em] uppercase bg-white/[0.06] text-white/60 px-2.5 py-1 rounded-full">8
                                Yrs</span>
                        </div>
                        <div class="text-[12.5px] text-white/45 leading-[1.7]">Expert in Hatha Yoga, flexibility
                            training, and mindfulness-based stress reduction.</div>
                    </div>
                </div>

                <!-- Trainer 3 -->
                <div
                    class="group relative bg-[#141414] border border-white/[0.06] rounded-2xl overflow-hidden transition-all hover:-translate-y-2 hover:border-[var(--red)]/40 hover:shadow-xl hover:shadow-red-900/20 au d3">
                    <div class="relative h-[200px] overflow-hidden">
                        <img src="https://images.unsplash.com/photo-1583454110551-21f2fa2afe61?w=500&q=85"
                            alt="Rohit Das"
                            class="w-full h-full object-cover object-center transition-transform duration-500 group-hover:scale-105 grayscale-[20%]">
                        <div class="absolute inset-0 bg-gradient-to-t from-[#141414] via-transparent to-transparent">
                        </div>
                        <div
                            class="absolute top-3 right-3 flex flex-col gap-2 opacity-0 group-hover:opacity-100 transition-opacity">
                            <a href="#" class="w-8 h-8 rounded-full bg-[var(--red)] flex items-center justify-center"><i
                                    class="fa-brands fa-instagram text-white text-xs"></i></a>
                            <a href="#" class="w-8 h-8 rounded-full bg-[var(--red)] flex items-center justify-center"><i
                                    class="fa-brands fa-linkedin-in text-white text-xs"></i></a>
                        </div>
                    </div>
                    <div class="p-5">
                        <div class="text-white font-[800] text-[16px] tracking-[-0.02em] mb-1">Rohit Das</div>
                        <div class="text-[var(--red)] text-[11px] font-[700] tracking-[.1em] uppercase mb-3">CrossFit &
                            HIIT Specialist</div>
                        <div class="flex flex-wrap gap-1.5 mb-4">
                            <span
                                class="text-[10px] font-[700] tracking-[.08em] uppercase bg-white/[0.06] text-white/60 px-2.5 py-1 rounded-full">CrossFit
                                L2</span>
                            <span
                                class="text-[10px] font-[700] tracking-[.08em] uppercase bg-white/[0.06] text-white/60 px-2.5 py-1 rounded-full">HIIT</span>
                            <span
                                class="text-[10px] font-[700] tracking-[.08em] uppercase bg-white/[0.06] text-white/60 px-2.5 py-1 rounded-full">7
                                Yrs</span>
                        </div>
                        <div class="text-[12.5px] text-white/45 leading-[1.7]">High-intensity functional training expert
                            focused on fat loss and cardiovascular endurance.</div>
                    </div>
                </div>

                <!-- Trainer 4 -->
                <div
                    class="group relative bg-[#141414] border border-white/[0.06] rounded-2xl overflow-hidden transition-all hover:-translate-y-2 hover:border-[var(--red)]/40 hover:shadow-xl hover:shadow-red-900/20 au d4">
                    <div class="relative h-[200px] overflow-hidden">
                        <img src="https://images.unsplash.com/photo-1546483875-ad9014c88eba?w=500&q=85"
                            alt="Sneha Patel"
                            class="w-full h-full object-cover object-top transition-transform duration-500 group-hover:scale-105 grayscale-[20%]">
                        <div class="absolute inset-0 bg-gradient-to-t from-[#141414] via-transparent to-transparent">
                        </div>
                        <div
                            class="absolute top-3 right-3 flex flex-col gap-2 opacity-0 group-hover:opacity-100 transition-opacity">
                            <a href="#" class="w-8 h-8 rounded-full bg-[var(--red)] flex items-center justify-center"><i
                                    class="fa-brands fa-instagram text-white text-xs"></i></a>
                            <a href="#" class="w-8 h-8 rounded-full bg-[var(--red)] flex items-center justify-center"><i
                                    class="fa-brands fa-youtube text-white text-xs"></i></a>
                        </div>
                    </div>
                    <div class="p-5">
                        <div class="text-white font-[800] text-[16px] tracking-[-0.02em] mb-1">Sneha Patel</div>
                        <div class="text-[var(--red)] text-[11px] font-[700] tracking-[.1em] uppercase mb-3">Nutrition &
                            Weight Loss</div>
                        <div class="flex flex-wrap gap-1.5 mb-4">
                            <span
                                class="text-[10px] font-[700] tracking-[.08em] uppercase bg-white/[0.06] text-white/60 px-2.5 py-1 rounded-full">NASM</span>
                            <span
                                class="text-[10px] font-[700] tracking-[.08em] uppercase bg-white/[0.06] text-white/60 px-2.5 py-1 rounded-full">Dietetics</span>
                            <span
                                class="text-[10px] font-[700] tracking-[.08em] uppercase bg-white/[0.06] text-white/60 px-2.5 py-1 rounded-full">6
                                Yrs</span>
                        </div>
                        <div class="text-[12.5px] text-white/45 leading-[1.7]">Certified nutritionist and personal
                            trainer specialising in sustainable fat loss and diet planning.</div>
                    </div>
                </div>

                <!-- Trainer 5 -->
                <div
                    class="group relative bg-[#141414] border border-white/[0.06] rounded-2xl overflow-hidden transition-all hover:-translate-y-2 hover:border-[var(--red)]/40 hover:shadow-xl hover:shadow-red-900/20 au d1">
                    <div class="relative h-[200px] overflow-hidden">
                        <img src="https://images.unsplash.com/photo-1567013127542-490d757e51fc?w=500&q=85"
                            alt="Vikram Singh"
                            class="w-full h-full object-cover object-top transition-transform duration-500 group-hover:scale-105 grayscale-[20%]">
                        <div class="absolute inset-0 bg-gradient-to-t from-[#141414] via-transparent to-transparent">
                        </div>
                        <div
                            class="absolute top-3 right-3 flex flex-col gap-2 opacity-0 group-hover:opacity-100 transition-opacity">
                            <a href="#" class="w-8 h-8 rounded-full bg-[var(--red)] flex items-center justify-center"><i
                                    class="fa-brands fa-instagram text-white text-xs"></i></a>
                            <a href="#" class="w-8 h-8 rounded-full bg-[var(--red)] flex items-center justify-center"><i
                                    class="fa-brands fa-youtube text-white text-xs"></i></a>
                        </div>
                    </div>
                    <div class="p-4">
                        <div class="text-white font-[800] text-[15px] tracking-[-0.02em] mb-1">Vikram Singh</div>
                        <div class="text-[var(--red)] text-[11px] font-[700] tracking-[.1em] uppercase mb-3">
                            Powerlifting Coach</div>
                        <div class="flex flex-wrap gap-1.5 mb-3">
                            <span
                                class="text-[10px] font-[700] tracking-[.08em] uppercase bg-white/[0.06] text-white/60 px-2.5 py-1 rounded-full">IPF</span>
                            <span
                                class="text-[10px] font-[700] tracking-[.08em] uppercase bg-white/[0.06] text-white/60 px-2.5 py-1 rounded-full">Barbell</span>
                            <span
                                class="text-[10px] font-[700] tracking-[.08em] uppercase bg-white/[0.06] text-white/60 px-2.5 py-1 rounded-full">9
                                Yrs</span>
                        </div>
                        <div class="text-[12px] text-white/45 leading-[1.7]">National-level powerlifter coaching squat,
                            bench, and deadlift for strength athletes of all levels.</div>
                    </div>
                </div>

                <!-- Trainer 6 -->
                <div
                    class="group relative bg-[#141414] border border-white/[0.06] rounded-2xl overflow-hidden transition-all hover:-translate-y-2 hover:border-[var(--red)]/40 hover:shadow-xl hover:shadow-red-900/20 au d2">
                    <div class="relative h-[200px] overflow-hidden">
                        <img src="https://images.unsplash.com/photo-1518611012118-696072aa579a?w=500&q=85"
                            alt="Ananya Roy"
                            class="w-full h-full object-cover object-top transition-transform duration-500 group-hover:scale-105 grayscale-[20%]">
                        <div class="absolute inset-0 bg-gradient-to-t from-[#141414] via-transparent to-transparent">
                        </div>
                        <div
                            class="absolute top-3 right-3 flex flex-col gap-2 opacity-0 group-hover:opacity-100 transition-opacity">
                            <a href="#" class="w-8 h-8 rounded-full bg-[var(--red)] flex items-center justify-center"><i
                                    class="fa-brands fa-instagram text-white text-xs"></i></a>
                            <a href="#" class="w-8 h-8 rounded-full bg-[var(--red)] flex items-center justify-center"><i
                                    class="fa-brands fa-linkedin-in text-white text-xs"></i></a>
                        </div>
                    </div>
                    <div class="p-4">
                        <div class="text-white font-[800] text-[15px] tracking-[-0.02em] mb-1">Ananya Roy</div>
                        <div class="text-[var(--red)] text-[11px] font-[700] tracking-[.1em] uppercase mb-3">Zumba &
                            Dance Fitness</div>
                        <div class="flex flex-wrap gap-1.5 mb-3">
                            <span
                                class="text-[10px] font-[700] tracking-[.08em] uppercase bg-white/[0.06] text-white/60 px-2.5 py-1 rounded-full">ZIN</span>
                            <span
                                class="text-[10px] font-[700] tracking-[.08em] uppercase bg-white/[0.06] text-white/60 px-2.5 py-1 rounded-full">Aerobics</span>
                            <span
                                class="text-[10px] font-[700] tracking-[.08em] uppercase bg-white/[0.06] text-white/60 px-2.5 py-1 rounded-full">5
                                Yrs</span>
                        </div>
                        <div class="text-[12px] text-white/45 leading-[1.7]">Certified Zumba instructor with high-energy
                            classes that blend cardio, rhythm, and non-stop fun.</div>
                    </div>
                </div>

            </div>
        </div>
    </section>



    <script>
        // Offer countdown timer
        (function () {
            const end = new Date();
            end.setDate(end.getDate() + 14);
            end.setHours(23, 59, 59, 0);
            function tick() {
                const now = new Date();
                const diff = end - now;
                if (diff <= 0) return;
                const d = Math.floor(diff / 86400000);
                const h = Math.floor((diff % 86400000) / 3600000);
                const m = Math.floor((diff % 3600000) / 60000);
                const s = Math.floor((diff % 60000) / 1000);
                const pad = n => String(n).padStart(2, '0');
                document.getElementById('of-days').textContent = pad(d);
                document.getElementById('of-hrs').textContent = pad(h);
                document.getElementById('of-min').textContent = pad(m);
                document.getElementById('of-sec').textContent = pad(s);
            }
            tick();
            setInterval(tick, 1000);
        })();
    </script>



    <!-- ═══════════════════════════════════════════
         PRICING SECTION
    ═══════════════════════════════════════════ -->
    <section class="pricing-section" id="pricing">
        <div class="pricing-max">
            <!-- Head -->
            <div class="pricing-head au">
                <div class="pricing-badge">
                    <div class="pricing-badge-inner">
                        <span class="pricing-badge-txt">Membership Plans</span>
                    </div>
                </div>
                <h2 class="pricing-h2">Choose Your Perfect Plan</h2>
                <p class="pricing-sub">Flexible memberships built around your goals. No hidden fees.</p>
            </div>

            <!-- Monthly / Quarterly toggle -->
            <div class="pricing-toggle au">
                <button class="pt-btn active" id="pt-monthly" onclick="switchPlan('monthly')">Monthly</button>
                <button class="pt-btn" id="pt-quarterly" onclick="switchPlan('quarterly')">Quarterly</button>
                <button class="pt-btn" id="pt-annual" onclick="switchPlan('annual')">Annual <span
                        style="background:var(--red);color:#fff;font-size:9px;padding:2px 7px;border-radius:100px;margin-left:4px">SAVE
                        30%</span></button>
            </div>

            <!-- Cards -->
            <div class="pricing-grid">

                <!-- BASIC -->
                <div class="pc pc-basic au d1">
                    <div class="pc-head">
                        <div class="pc-name">Starter</div>
                        <div class="pc-price">
                            <span class="pc-cur">₹</span>
                            <span class="pc-amt" data-monthly="999" data-quarterly="849" data-annual="699">999</span>
                        </div>
                        <div class="pc-per">per month</div>
                        <div class="pc-desc">Perfect for beginners starting their fitness journey.</div>
                    </div>
                    <div class="pc-divider"></div>
                    <div class="pc-body">
                        <ul class="pc-features">
                            <li class="pc-feat"><span class="pc-feat-icon"><i class="fa-solid fa-check"></i></span>Full
                                Gym Floor Access</li>
                            <li class="pc-feat"><span class="pc-feat-icon"><i
                                        class="fa-solid fa-check"></i></span>Cardio &amp; Weight Zone</li>
                            <li class="pc-feat"><span class="pc-feat-icon"><i
                                        class="fa-solid fa-check"></i></span>Locker Room &amp; Shower</li>
                            <li class="pc-feat"><span class="pc-feat-icon"><i class="fa-solid fa-check"></i></span>1
                                Free Group Class/Week</li>
                            <li class="pc-feat off"><span class="pc-feat-icon"><i
                                        class="fa-solid fa-xmark"></i></span>Personal Trainer Sessions</li>
                            <li class="pc-feat off"><span class="pc-feat-icon"><i
                                        class="fa-solid fa-xmark"></i></span>Diet &amp; Nutrition Plan</li>
                            <li class="pc-feat off"><span class="pc-feat-icon"><i
                                        class="fa-solid fa-xmark"></i></span>Guest Pass Privileges</li>
                        </ul>
                        <a href="#contact" class="pc-cta"><i class="fa-solid fa-bolt"></i> Get Started</a>
                    </div>
                </div>

                <!-- POPULAR -->
                <div class="pc pc-popular au d2">
                    <div class="pc-badge">Most Popular</div>
                    <div class="pc-head">
                        <div class="pc-name">Pro Athlete</div>
                        <div class="pc-price">
                            <span class="pc-cur">₹</span>
                            <span class="pc-amt" data-monthly="1799" data-quarterly="1499"
                                data-annual="1199">1799</span>
                        </div>
                        <div class="pc-per">per month</div>
                        <div class="pc-desc">Our most popular plan — everything you need to transform.</div>
                    </div>
                    <div class="pc-divider"></div>
                    <div class="pc-body">
                        <ul class="pc-features">
                            <li class="pc-feat"><span class="pc-feat-icon"><i class="fa-solid fa-check"></i></span>Full
                                Gym Floor Access</li>
                            <li class="pc-feat"><span class="pc-feat-icon"><i class="fa-solid fa-check"></i></span>All
                                Group Classes Unlimited</li>
                            <li class="pc-feat"><span class="pc-feat-icon"><i class="fa-solid fa-check"></i></span>4 PT
                                Sessions / Month</li>
                            <li class="pc-feat"><span class="pc-feat-icon"><i
                                        class="fa-solid fa-check"></i></span>Custom Diet &amp; Nutrition Plan</li>
                            <li class="pc-feat"><span class="pc-feat-icon"><i class="fa-solid fa-check"></i></span>Body
                                Composition Analysis</li>
                            <li class="pc-feat"><span class="pc-feat-icon"><i
                                        class="fa-solid fa-check"></i></span>Locker Room &amp; Shower</li>
                            <li class="pc-feat off"><span class="pc-feat-icon"><i
                                        class="fa-solid fa-xmark"></i></span>Guest Pass Privileges</li>
                        </ul>
                        <a href="#contact" class="pc-cta"><i class="fa-solid fa-fire"></i> Join Now</a>
                    </div>
                </div>

                <!-- ELITE -->
                <div class="pc pc-elite au d3">
                    <div class="pc-head">
                        <div class="pc-name">Elite</div>
                        <div class="pc-price">
                            <span class="pc-cur">₹</span>
                            <span class="pc-amt" data-monthly="2999" data-quarterly="2499"
                                data-annual="1999">2999</span>
                        </div>
                        <div class="pc-per">per month</div>
                        <div class="pc-desc">The ultimate VIP experience — unlimited everything.</div>
                    </div>
                    <div class="pc-divider"></div>
                    <div class="pc-body">
                        <ul class="pc-features">
                            <li class="pc-feat"><span class="pc-feat-icon"><i class="fa-solid fa-check"></i></span>Full
                                Gym Floor Access</li>
                            <li class="pc-feat"><span class="pc-feat-icon"><i class="fa-solid fa-check"></i></span>All
                                Group Classes Unlimited</li>
                            <li class="pc-feat"><span class="pc-feat-icon"><i
                                        class="fa-solid fa-check"></i></span>Unlimited PT Sessions</li>
                            <li class="pc-feat"><span class="pc-feat-icon"><i
                                        class="fa-solid fa-check"></i></span>Custom Diet &amp; Nutrition Plan</li>
                            <li class="pc-feat"><span class="pc-feat-icon"><i
                                        class="fa-solid fa-check"></i></span>Weekly Body Analysis</li>
                            <li class="pc-feat"><span class="pc-feat-icon"><i class="fa-solid fa-check"></i></span>2
                                Guest Passes / Month</li>
                            <li class="pc-feat"><span class="pc-feat-icon"><i
                                        class="fa-solid fa-check"></i></span>Priority Booking &amp; VIP Locker</li>
                        </ul>
                        <a href="#contact" class="pc-cta"><i class="fa-solid fa-crown"></i> Go Elite</a>
                    </div>
                </div>

            </div>
        </div>
    </section>











    <!-- ═══════════════════════════════════════════
         GALLERY SECTION
    ═══════════════════════════════════════════ -->
    <section class="gallery-section" id="gallery">
        <div class="gallery-max">
            <div class="gallery-head au">
                <div>
                    <div class="gallery-badge-inner"><span class="gallery-badge-txt">Our Gallery</span></div>
                    <h2 class="gallery-h2">See The Action Inside<br>Infinity Fitness Den</h2>
                </div>
                <a href="#" class="gallery-view-all"><i class="fa-solid fa-images"></i> View All Photos</a>
            </div>

            <div class="gallery-grid">
                <div class="gi au d1">
                    <div class="gi-bg" style="background-image:url('https://images.unsplash.com/photo-1571019613454-1cb2f99b2d8b?w=1200&q=85&auto=format&fit=crop')"></div>
                    <div class="gi-ov"></div>
                    <div class="gi-zoom"><i class="fa-solid fa-plus"></i></div>
                </div>
                <div class="gi au d2">
                    <div class="gi-bg" style="background-image:url('https://images.unsplash.com/photo-1534438327276-14e5300c3a48?w=1200&q=85&auto=format&fit=crop')"></div>
                    <div class="gi-ov"></div>
                    <div class="gi-zoom"><i class="fa-solid fa-plus"></i></div>
                </div>
                <div class="gi au d3">
                    <div class="gi-bg" style="background-image:url('https://images.unsplash.com/photo-1517836357463-d25dfeac3438?w=1200&q=85&auto=format&fit=crop')"></div>
                    <div class="gi-ov"></div>
                    <div class="gi-zoom"><i class="fa-solid fa-plus"></i></div>
                </div>
                <div class="gi au d2">
                    <div class="gi-bg" style="background-image:url('https://images.unsplash.com/photo-1574680096145-d05b474e2155?w=1200&q=85&auto=format&fit=crop')"></div>
                    <div class="gi-ov"></div>
                    <div class="gi-zoom"><i class="fa-solid fa-plus"></i></div>
                </div>
                <div class="gi au d3">
                    <div class="gi-bg" style="background-image:url('https://images.unsplash.com/photo-1554344728-77cf90d9ed26?w=1200&q=85&auto=format&fit=crop')"></div>
                    <div class="gi-ov"></div>
                    <div class="gi-zoom"><i class="fa-solid fa-plus"></i></div>
                </div>
            </div>
        </div>
    </section>








    <!-- FOOTER -->
    <footer id="contact">
        <div class="footer-max">
            <div class="footer-top">
                <div class="footer-brand">
                    <a href="#" class="footer-logo-wrap" style="display:flex;align-items:center;gap:10px">
                        <div>
                            <span class="footer-logo-name">Infinity </span><span class="footer-logo-sub">Fitness Den</span>
                        </div>
                    </a>
                    <p class="footer-desc">Bhubaneswar's most premium gym — world-class equipment, expert trainers, and
                        an unbeatable fitness community. Your transformation starts here.</p>
                    <div class="footer-socials">
                        <a href="#" class="footer-soc"><i class="fa-brands fa-linkedin-in"></i></a>
                        <a href="#" class="footer-soc"><i class="fa-brands fa-instagram"></i></a>
                        <a href="#" class="footer-soc"><i class="fa-brands fa-whatsapp"></i></a>
                        <a href="#" class="footer-soc"><i class="fa-brands fa-youtube"></i></a>
                    </div>
                </div>
                <div>
                    <div class="footer-col-title">Quick Links</div>
                    <ul class="footer-links">
                        <li><a href="#">Home</a></li>
                        <li><a href="#about">About Us</a></li>
                        <li><a href="#services">Classes</a></li>
                        <li><a href="#trainers">Our Trainers</a></li>
                        <li><a href="#pricing">Membership</a></li>
                    </ul>
                </div>
                <div>
                    <div class="footer-col-title">Our Classes</div>
                    <ul class="footer-links">
                        <li><a href="#">Weight Training</a></li>
                        <li><a href="#">Cardio &amp; Cycling</a></li>
                        <li><a href="#">Yoga &amp; Meditation</a></li>
                        <li><a href="#">CrossFit</a></li>
                        <li><a href="#">Karate &amp; MMA</a></li>
                    </ul>
                </div>
                <div>
                    <div class="footer-col-title">Contact Us</div>
                    <div class="footer-ci">
                        <div class="footer-ci-icon" style="background:var(--red)"><i class="fa-solid fa-phone"></i>
                        </div>
                        <div class="footer-ci-text">+91 98765 43210</div>
                    </div>
                    <div class="footer-ci">
                        <div class="footer-ci-icon" style="background:var(--red)"><i class="fa-solid fa-envelope"></i>
                        </div>
                        <div class="footer-ci-text">info@infinityfitnessden.in<br>join@infinityfitnessden.in</div>
                    </div>
                    <div class="footer-ci">
                        <div class="footer-ci-icon" style="background:var(--red)"><i
                                class="fa-solid fa-location-dot"></i></div>
                        <div class="footer-ci-text">Plot No. 42, Khandagiri, Near Naka Gate Square,<br>Bhubaneswar, Odisha —
                            751024</div>
                    </div>
                    <div class="footer-ci">
                        <div class="footer-ci-icon" style="background:var(--red)"><i class="fa-solid fa-clock"></i>
                        </div>
                        <div class="footer-ci-text">Mon–Sat: 5:00am – 11:00pm<br>Sunday: 6:00am – 10:00pm</div>
                    </div>
                </div>
            </div>
            <div class="footer-bottom">
                <div class="footer-copy">© 2025 Infinity Fitness Den. All rights reserved. Bhubaneswar, Odisha.</div>
            </div>
        </div>
    </footer>

    <script>
        // Progress bar + scroll active
        window.addEventListener('scroll', () => {
            const pct = window.scrollY / (document.body.scrollHeight - innerHeight) * 100;
            document.getElementById('prog').style.width = pct + '%';
            document.getElementById('navbar').classList.toggle('raised', window.scrollY > 20);
            const mt = document.getElementById('m-topbar');
            window.scrollY > 60 ? mt.classList.add('solid') : mt.classList.remove('solid');
            const ids = ['home', 'about', 'services', 'trainers', 'pricing', 'gallery', 'contact'];
            let cur = 'home';
            ids.forEach(id => { const el = document.getElementById(id); if (el && el.getBoundingClientRect().top < 130) cur = id; });
            document.querySelectorAll('.nb-link').forEach(a => { const h = a.getAttribute('href').replace('#', '') || 'home'; a.classList.toggle('active', h === cur); });
            document.querySelectorAll('.m-nav-link').forEach(a => { a.classList.toggle('active', a.dataset.s === cur); });
            const at = document.querySelector('.m-nav-link.active');
            if (at) at.scrollIntoView({ behavior: 'smooth', block: 'nearest', inline: 'center' });
        });

        // Hero slideshow
        const slides = document.querySelectorAll('.hero-slide');
        const dots = document.querySelectorAll('.hero-dot');
        let hCur = 0;
        function heroGoTo(n) { slides[hCur].classList.remove('active'); dots[hCur].classList.remove('active'); hCur = n; slides[hCur].classList.add('active'); dots[hCur].classList.add('active'); }
        setInterval(() => heroGoTo((hCur + 1) % slides.length), 5000);
        dots.forEach(d => d.addEventListener('click', () => heroGoTo(+d.dataset.i)));

        // Scroll animations
        const obs = new IntersectionObserver(es => es.forEach(e => { if (e.isIntersecting) e.target.classList.add('vis'); }), { threshold: .1 });
        document.querySelectorAll('.au').forEach(el => obs.observe(el));

        // Counter
        function count(el, t) {
            let v = 0;
            const fps = 60, dur = 1500, inc = t / (dur / (1000 / fps));
            const timer = setInterval(() => {
                v += inc;
                if (v >= t) { v = t; clearInterval(timer); }
                const d = t >= 1000 ? Math.round(v / 1000) + 'K' : Math.round(v);
                el.childNodes[0].nodeValue = d;
            }, 1000 / fps);
        }
        const cObs = new IntersectionObserver(es => {
            es.forEach(e => {
                if (!e.isIntersecting) return;
                document.querySelectorAll('[data-target]').forEach(el => count(el, +el.dataset.target));
                cObs.disconnect();
            });
        }, { threshold: .4 });
        document.querySelectorAll('[data-target]').forEach(el => { if (el) cObs.observe(el); });

        // ─── PRICING TOGGLE ──────────────────────────────────────────────
        function switchPlan(plan) {
            document.querySelectorAll('.pt-btn').forEach(b => b.classList.remove('active'));
            document.getElementById('pt-' + plan).classList.add('active');
            document.querySelectorAll('.pc-amt').forEach(el => {
                el.textContent = Number(el.dataset[plan]).toLocaleString('en-IN');
            });
        }

        // ─── FAQ ACCORDION ───────────────────────────────────────────────
        function toggleFaq(btn) {
            const body = btn.nextElementSibling;
            const icon = btn.querySelector('.faq-icon i');
            const item = btn.closest('.faq-item');
            const isOpen = body.style.display === 'block';

            // Close all
            document.querySelectorAll('.faq-body').forEach(b => b.style.display = 'none');
            document.querySelectorAll('.faq-icon i').forEach(i => { i.className = 'fa-solid fa-plus text-white text-[11px]'; });
            document.querySelectorAll('.faq-item').forEach(el => el.classList.remove('ring-1', 'ring-[var(--red)]'));

            if (!isOpen) {
                body.style.display = 'block';
                icon.className = 'fa-solid fa-minus text-white text-[11px]';
                item.classList.add('ring-1', 'ring-[var(--red)]');
            }
        }

        // ─── SCHEDULE DAY FILTER ─────────────────────────────────────────
        function filterDay(day) {
            document.querySelectorAll('.day-tab').forEach(btn => {
                const isActive = btn.dataset.day === day;
                if (isActive) {
                    btn.style.background = 'var(--red)'; btn.style.color = '#fff';
                } else {
                    btn.style.background = '#f2f2f2'; btn.style.color = '#6b7280';
                }
            });
            document.querySelectorAll('.schedule-row').forEach(row => {
                row.style.display = (day === 'all' || row.dataset.day === day) ? '' : 'none';
            });
        }

        // ─── BMI UNIT TOGGLE ─────────────────────────────────────────────
        let bmiUnit = 'metric';
        function bmiTab(unit) {
            bmiUnit = unit;
            ['metric', 'imperial'].forEach(u => {
                const tab = document.getElementById('tab-' + u);
                if (u === unit) {
                    tab.style.color = 'var(--red)'; tab.style.borderBottomColor = 'var(--red)';
                } else {
                    tab.style.color = '#9ca3af'; tab.style.borderBottomColor = 'transparent';
                }
            });
            document.getElementById('height-unit').textContent = unit === 'metric' ? '(cm)' : '(inches)';
            document.getElementById('weight-unit').textContent = unit === 'metric' ? '(kg)' : '(lbs)';
            document.getElementById('bmi-height').placeholder = unit === 'metric' ? '170' : '67';
            document.getElementById('bmi-weight').placeholder = unit === 'metric' ? '70' : '154';
            document.getElementById('bmi-results').classList.add('hidden');
        }

        // ─── BMI CALCULATOR ──────────────────────────────────────────────
        function calcBMI() {
            let age = +document.getElementById('bmi-age').value;
            let height = +document.getElementById('bmi-height').value;
            let weight = +document.getElementById('bmi-weight').value;
            let gender = document.getElementById('bmi-gender').value;
            let activity = +document.getElementById('bmi-activity').value;
            if (!age || !height || !weight) { alert('Please fill in all fields.'); return; }
            if (bmiUnit === 'imperial') { height = height * 2.54; weight = weight * 0.453592; }
            const hm = height / 100;
            const bmi = +(weight / (hm * hm)).toFixed(1);
            let cat, catColor;
            if (bmi < 18.5) { cat = 'Underweight'; catColor = '#3b82f6'; }
            else if (bmi < 25) { cat = 'Normal'; catColor = '#22c55e'; }
            else if (bmi < 30) { cat = 'Overweight'; catColor = '#ca8a04'; }
            else { cat = 'Obese'; catColor = '#ef4444'; }
            const bmr = gender === 'male' ? 10 * weight + 6.25 * height - 5 * age + 5 : 10 * weight + 6.25 * height - 5 * age - 161;
            const tdee = Math.round(bmr * activity);
            const ideal = gender === 'male' ? +(50 + 2.3 * ((height / 2.54) - 60)).toFixed(1) : +(45.5 + 2.3 * ((height / 2.54) - 60)).toFixed(1);
            const pct = Math.min(100, Math.max(0, ((bmi - 15) / 25) * 100));
            const recs = {
                Underweight: 'Your BMI suggests you\'re underweight. We recommend our <strong>Pro Athlete Plan</strong> with a custom muscle-building program, high-calorie nutrition plan, and 4 PT sessions/month.',
                Normal: 'Your BMI is in the healthy range! Our <strong>Starter or Pro Athlete Plan</strong> will help you maintain your physique and build strength. Pick a goal: muscle tone, endurance, or flexibility.',
                Overweight: 'Our <strong>Pro Athlete Plan</strong> with custom diet + HIIT sessions is designed for your goal. Members at your BMI typically lose 8–15 kg in 3 months with our structured program.',
                Obese: 'We recommend our <strong>Elite Plan</strong> — unlimited PT sessions, weekly body tracking, custom diet, and a beginner-safe progressive program designed to get results sustainably.'
            };
            document.getElementById('res-bmi').textContent = bmi;
            document.getElementById('res-cat').innerHTML = `<span style="color:${catColor};font-weight:900;font-size:16px">${cat}</span>`;
            document.getElementById('res-cal').textContent = tdee.toLocaleString('en-IN');
            document.getElementById('res-ideal').textContent = ideal + ' kg';
            document.getElementById('bmi-marker').style.left = pct + '%';
            document.getElementById('res-rec-text').innerHTML = recs[cat];
            document.getElementById('bmi-results').classList.remove('hidden');
        }

    </script>

    <!-- ═══ FLOATING WhatsApp / CALL BUTTON ═══ -->
    <div
        style="position:fixed;bottom:24px;right:24px;z-index:9998;display:flex;flex-direction:column;gap:12px;align-items:flex-end">
        <a href="tel:+919876543210" title="Call Us"
            style="width:48px;height:48px;border-radius:50%;background:var(--ink);display:flex;align-items:center;justify-content:center;box-shadow:0 8px 24px rgba(0,0,0,.35);transition:all .2s;text-decoration:none"
            onmouseover="this.style.background='var(--red)';this.style.transform='scale(1.1)'"
            onmouseout="this.style.background='var(--ink)';this.style.transform='scale(1)'">
            <i class="fa-solid fa-phone" style="color:#fff;font-size:15px"></i>
        </a>
        <a href="https://wa.me/919876543210?text=Hi%21%20I%27d%20like%20to%20know%20more%20about%20Infinity%20Fitness%20Den%20membership."
            target="_blank" title="WhatsApp Us"
            style="width:56px;height:56px;border-radius:50%;background:#25D366;display:flex;align-items:center;justify-content:center;box-shadow:0 8px 28px rgba(37,211,102,.45);transition:all .2s;text-decoration:none"
            onmouseover="this.style.transform='scale(1.12)'" onmouseout="this.style.transform='scale(1)'">
            <i class="fa-brands fa-whatsapp" style="color:#fff;font-size:26px"></i>
        </a>
    </div>

</body>

</html>