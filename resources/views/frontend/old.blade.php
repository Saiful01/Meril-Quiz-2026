<!DOCTYPE html>
<html lang="bn">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="format-detection" content="telephone=no">
    <title>মেরিল-প্রথম আলো পুরস্কার</title>
    <link rel="shortcut icon" type="image/x-icon" href="/fav.png">

    <script src="https://ajax.googleapis.com/ajax/libs/angularjs/1.6.9/angular.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@9"></script>
    <link rel="stylesheet" href="{{ asset('new/assets/css/fonts/stylesheet.css') }}">
    <link rel="stylesheet" href="{{ asset('new/assets/css/style.css') }}">

    <meta property="og:image" content="{{ asset('new/assets/img/fb.png') }}" />
    <meta property="og:image:width" content="1200" />
    <meta property="og:image:height" content="628" />
    <meta property="og:title" content="মেরিল-প্রথম আলো পুরস্কার ২০২৫">

    <script>
        var app = angular.module('myApp', []);
    </script>
    <script src="/custom_angular.js"></script>

    <style>

        /* ══════════════════════════════════════
           PSEUDO OVERRIDES
        ══════════════════════════════════════ */
        .with-common-bgs::before,
        .with-common-bgss::after,
        .with-common-bgsss::before,
        .with-common-bgsss::after {
            background-image: none;
        }

        /* ══════════════════════════════════════
           SECTION LAYOUT
        ══════════════════════════════════════ */
        .setp-forms-area {
            background-position: center;
        }
        @media (min-width: 992px) {
            .setp-forms-area { background-position: top; }
        }

        /* Remove old hardcoded margin-top */
        .quiz-margin-top { margin-top: 0 !important; }

        /* Wrapper — vertical padding only */
        .setp-forms-area .setp-forms-wrapper {
            max-width: 840px;
            margin: auto;
            padding-top: 60px;
            padding-bottom: 80px;
        }
        @media screen and (max-width: 767px) {
            .setp-forms-area .setp-forms-wrapper {
                padding-top: 32px;
                padding-bottom: 50px;
            }
        }

        /* ══════════════════════════════════════
           MOBILE LOGO — fixed positioning
        ══════════════════════════════════════ */
        .mobile-logo-wrap {
            display: none;
            text-align: center;
            padding: 28px 0 0;
        }
        .mobile-logo-wrap img { width: 60%; }
        @media (max-width: 768px) { .mobile-logo-wrap { display: block; } }

        /* ══════════════════════════════════════
           GOLD INPUTS  (exact match: rulls.png)
           — gold gradient, centered text, side decorative lines
        ══════════════════════════════════════ */
        .gold-input {
            background: linear-gradient(to right, #fff1a4, #c69326, #fff1a4);
            border: 2px solid #b77d14;
            border-radius: 8px;
            padding: 14px 22px;
            width: 100%;
            text-align: center;
            font-size: 20px;
            font-weight: 700;
            color: #000;
            box-shadow: 0 0 10px rgba(255, 215, 0, 0.55);
            font-family: 'LiAdor', sans-serif;
            outline: none;
            transition: box-shadow 0.2s;
        }
        .gold-input:focus {
            box-shadow: 0 0 16px rgba(255, 215, 0, 0.85);
        }
        input::placeholder { color: #222 !important; }

        /* Input row — two columns with decorative side lines like screenshot */
        .input-row-wrap {
            display: flex;
            align-items: center;
            gap: 0;
            margin-bottom: 0;
        }
        .input-row-wrap .input-col {
            flex: 1;
        }
        /* Gold horizontal lines on sides (decorative) */
        .input-side-line {
            flex: 0 0 auto;
            height: 2px;
            width: 60px;
            background: linear-gradient(to right, transparent, #c69326);
        }
        .input-side-line.right {
            background: linear-gradient(to left, transparent, #c69326);
        }
        .input-gap { width: 14px; flex-shrink: 0; }

        @media (max-width: 640px) {
            .input-row-wrap { flex-direction: column; gap: 12px; }
            .input-side-line { display: none; }
            .input-gap { display: none; }
            .input-col { width: 100%; }
        }

        /* Error text */
        .error-message {
            color: #fff;
            font-size: 13px;
            margin-top: 5px;
            padding-left: 4px;
            display: none;
        }
        .error-message.show { display: block; }

        /* ══════════════════════════════════════
           নিয়মাবলি  (exact match: rulls.png)
           — NO box/border, plain white text on purple bg
           — "নিয়মাবলিঃ" gold heading, numbered list
        ══════════════════════════════════════ */
        .rules-block {
            margin: 36px 0 40px;
            padding: 0 8px;
        }

        .rules-block .rules-heading {
            font-size: clamp(18px, 2.2vw, 22px);
            font-weight: 600;
            color: #fff;
            margin-bottom: 18px;
            font-family: 'LiAdor', sans-serif;
        }

        .rules-block ol {
            list-style: none;
            counter-reset: rule-c;
            padding: 0;
            margin: 0;
        }
        .rules-block ol li {
            counter-increment: rule-c;
            display: flex;
            gap: 14px;
            padding: 7px 0;
            font-size: clamp(14px, 1.8vw, 18px);
            font-weight: 500;
            line-height: 1.75;
            color: rgba(255, 255, 255, 0.92);
            font-family: 'LiAdor', sans-serif;
        }
        .rules-block ol li::before {
            content: counter(rule-c) "।";
            color: #fff;
            font-weight: 700;
            flex-shrink: 0;
            min-width: 28px;
            padding-top: 1px;
            font-family: 'LiAdor', sans-serif;
        }

        @media screen and (max-width: 575px) {
            .rules-block ol li { font-size: 14px; }
        }

        /* ══════════════════════════════════════
           শুরু করুন BUTTON
        ══════════════════════════════════════ */
        /* Uses existing .btn-primary-submit from style.css */
        .start-btn-wrap {
            text-align: center;
            margin-top: 10px;
        }

        /* ══════════════════════════════════════
           QUIZ QUESTION BOX  (exact match: quiz.png)
           — gold gradient heading bar (top)
           — gold 3px border (left, right, bottom)
           — white background option boxes
        ══════════════════════════════════════ */

        /* Override existing cs-radio-box-wrap heading to match screenshot */
        .cs-radio-box-wrap .cs-radio-heading {
            /* background: linear-gradient(90deg, #fceabb, #f8b500, #fceabb) !important;
            border-radius: 10px 10px 0 0 !important; */
            color: #FFF !important;
            font-size: clamp(15px, 2.2vw, 22px) !important;
            font-weight: 600 !important;
            margin-bottom: 0 !important;
            padding: 16px 20px !important;
            text-align: center;
            line-height: 1.55;
            font-family: 'LiAdor', sans-serif;
            border: 1px solid goldenrod;
        }

        /* Override cs-radio-wrap border */
        .cs-radio-box-wrap .cs-radio-wrap {
            border-bottom: 3px solid #B8860B !important;
            border-left: 3px solid #B8860B !important;
            border-right: 3px solid #B8860B !important;
            border-radius: 0 0 10px 10px !important;
            padding: 14px 14px 4px !important;
            background: transparent;
        }

        /* Option text — white box like screenshot */
        .cs-radio-box-wrap .cs-radio-wrap .cs-radio-label .cs-radio-text {
            background-color: #fff !important;
            color: #1a0040 !important;
            font-size: clamp(14px, 1.8vw, 18px) !important;
            font-weight: 500;
            padding: 13px 40px 13px 14px !important;
            border-radius: 6px;
            font-family: 'LiAdor', sans-serif;
            border: 1.5px solid rgba(184, 134, 11, 0.25);
            transition: background 0.2s, border-color 0.2s;
        }
        .cs-radio-box-wrap .cs-radio-wrap .cs-radio-label .cs-radio-text:hover {
            background-color: #fff8e1 !important;
            border-color: #B8860B;
        }

        /* Selected option — green highlight */
        .cs-radio-box-wrap .cs-radio-wrap .cs-radio-label input:checked ~ .cs-radio-text {
            background-color: #d4edda !important;
            border-color: #28a745 !important;
            color: #155724 !important;
        }

        /* Grid for options: 2 columns */
        .cs-radio-box-wrap .cs-radio-wrap .cs-radio-row {
            display: flex;
            flex-wrap: wrap;
            margin: 0 -6px;
        }
        .cs-radio-box-wrap .cs-radio-wrap .cs-radio-col {
            flex: 0 0 50%;
            max-width: 50%;
            padding: 0 6px;
            margin-bottom: 10px;
        }
        @media screen and (max-width: 640px) {
            .cs-radio-box-wrap .cs-radio-wrap .cs-radio-col {
                flex: 0 0 100%;
                max-width: 100%;
            }
        }

        /* Error for question */
        .question-error {
            color: #fff;
            font-size: 13px;
            margin-top: 8px;
            padding: 0 4px;
            display: none;
        }
        .question-error.show { display: block; }

        /* Timer */
        #timer {
            color: rgba(255,255,255,0.65);
            font-size: 14px;
            margin-bottom: 14px;
            font-family: 'LiAdor', sans-serif;
        }

        @media (max-width: 767px) {
            .setp-forms-area {
                background-image: url('/new/assets/img/mobile-common.jpg') !important;
            }
        }

    </style>
</head>

<body>

{{-- ══ HERO: Desktop ══ --}}
<section class="d-none d-md-block">
    <div class="d-flex align-items-start">
        <img src="/new/assets/img/desk-1st.jpg" alt="মেরিল-প্রথম আলো পুরস্কার ২০২৫" class="img-fluid w-100">
    </div>
</section>

{{-- ══ HERO: Mobile ══ --}}
<section class="d-md-none">
    <div class="d-flex align-items-start">
        <img src="/new/assets/img/mobile.png" alt="মেরিল-প্রথম আলো পুরস্কার ২০২৫" class="img-fluid w-100">
    </div>
</section>

{{-- ══ QUIZ + RULES SECTION ══ --}}
<section class="setp-forms-area with-common-bg with-common-bgsss"
         style="background-image: url('/new/assets/img/desk-2nd.jpg');
               background-size: cover;
               background-repeat: no-repeat;
               background-attachment: scroll;
               position: relative;">

    {{-- Mobile Logo --}}
    <div class="mobile-logo-wrap">
        <img src="/new/assets/img/meril-prothomalo-left-logo.png" alt="মেরিল-প্রথম আলো">
    </div>

    <div class="px-md-0 px-3">
        <div class="setp-forms-wrapper quiz-margin-top">
            <form id="quiz-form" action="/form-submit" method="post">
                @csrf

                {{-- ════ STEP 1: Input + নিয়মাবলি + শুরু করুন ════ --}}
                <div class="setp-form form-1">

                    {{-- নাম ও মোবাইল নম্বর (side decorative lines like screenshot) --}}
                    <div class="input-row-wrap">
                        <div class="input-side-line"></div>
                        <div class="input-col">
                            <input type="text" class="form-control gold-input" placeholder="নাম"
                                   id="name" name="name" required style="font-family: sans-serif">
                            <div class="error-message" id="name-error">আপনার নাম লিখুন</div>
                        </div>
                        <div class="input-gap"></div>
                        <div class="input-col">
                            <input type="text" class="form-control gold-input" placeholder="মোবাইল নম্বর"
                                   id="mobile" name="mobile" style="font-family: sans-serif"
                                   {{-- pattern="[0-9]{11}" --}}title="Please enter a valid 11-digit mobile number"
                                   required>
                            <div class="error-message" id="mobile-error">আপনার মোবাইল নম্বর লিখুন</div>
                        </div>
                        <div class="input-side-line right"></div>
                    </div>

                    {{-- নিয়মাবলি (plain text, no box — matches rulls.png) --}}
                    <div class="rules-block">
                        <p class="rules-heading">wbqgvewjt</p>
                        <ol>
                            <li>GKRb e¨w³ GKvwaKevi AskMªnY Ki‡Z cvi‡eb|</li>
                            <li>Ask wb‡Z Aek¨B AskMªnYKvixi bvg I †gvevBj b¤^i cª`vb Ki‡Z n‡e| </li>
                            <li>†gwij cª_g Av‡jv cyi¯‹vi 2025 Abyôv‡b AskMªn‡Yi Rb¨ Aek¨B me¸‡jv cª‡kœi 		mwVK DËi w`‡Z n‡e|</li>
                            <li>cªwZ‡hvwMZvi wel‡q Av‡qvRK‡`i wm×všÍB P~ovšÍ e‡j MY¨ n‡e|</li>
                            <li>¯‹qvi Uq‡jwUªR wjwg‡UW †h‡Kv‡bv mgq GB cªwZ‡hvwMZvi †h‡Kv‡bv wm×všÍ cwieZ©b, 			cwiea©b I evwZj Kivi AwaKvi msi¶Y K‡i|</li>
                            <li>†Kvb cªKvi fyj Z_¨ cª`vb Ki‡j Zv evwZj e‡j MY¨ Kiv n‡e|</li>
                            <li>Kg mg‡q mwVK DËi w`‡Z cvi‡j weRqx nIqvi m¤¢vebv †ewk _vK‡e|</li>
                        </ol>
                    </div>

                    {{-- শুরু করুন --}}
                    <div class="start-btn-wrap">
                        <button type="button" onclick="startQuiz()" class="btn btn-primary-submit">
                            শুরু করুন
                        </button>
                    </div>

                </div>
                {{-- STEP 1 END --}}

                {{-- ════ STEP 2: প্রশ্নসমূহ ════ --}}
                <div class="setp-form form-2" style="display: none;">

                    <div id="timer" class="text-center mb-3" style="display:none;">
                        সময় অতিবাহিত: <span id="elapsed">০</span> সেকেন্ড
                    </div>

                    @foreach ($selectedQuestions as $index => $item)
                        <div class="cs-radio-box-wrap mb-4 question-item {{ $index > 0 ? 'd-none' : '' }}"
                             id="q_{{ $index }}">

                            {{-- Gold heading bar --}}
                            <div class="cs-radio-heading text-center">{{ $item['question'] }}</div>

                            {{-- Options with gold border wrap --}}
                            <div class="cs-radio-wrap">
                                <div class="cs-radio-row">
                                    @foreach ($item['options'] as $optionKey => $optionValue)
                                        <div class="cs-radio-col">
                                            <label class="cs-radio-label"
                                                   for="{{ $item['id'] }}_{{ $optionKey }}">
                                                <input type="radio"
                                                       name="{{ $item['id'] }}"
                                                       id="{{ $item['id'] }}_{{ $optionKey }}"
                                                       value="{{ $optionValue }}">
                                                <span class="cs-radio-text">
                                                        {{ $optionKey }}) {{ $optionValue }}
                                                    </span>
                                            </label>
                                        </div>
                                    @endforeach
                                </div>
                            </div>

                            <div class="question-error" id="error_{{ $index }}">
                                অনুগ্রহ করে একটি উত্তর নির্বাচন করুন।
                            </div>
                        </div>
                    @endforeach

                    <input type="hidden" name="time_taken" id="time_taken" value="">

                    <div class="row">
                        <div class="col-12 text-center">
                            <button type="button"
                                    class="btn btn-primary-submit"
                                    id="next-question">পরবর্তী</button>
                            <button type="submit"
                                    class="btn btn-primary-submit d-none"
                                    id="submit-questions">সাবমিট</button>
                        </div>
                    </div>

                </div>
                {{-- STEP 2 END --}}

            </form>
        </div>
    </div>
</section>

{{-- ══ JAVASCRIPT ══ --}}
<script>
    let timer;
    let startTime;

    function startQuiz() {
        const name   = document.getElementById('name').value.trim();
        const mobile = document.getElementById('mobile').value.trim();
        let valid = true;

        const nameErr   = document.getElementById('name-error');
        const mobileErr = document.getElementById('mobile-error');

        if (!name) {
            nameErr.classList.add('show');
            valid = false;
        } else {
            nameErr.classList.remove('show');
        }

        if (!mobile) {
            mobileErr.classList.add('show');
            valid = false;
        } else {
            mobileErr.classList.remove('show');
        }

        if (valid) {
            document.querySelector('.form-1').style.display = 'none';
            document.querySelector('.form-2').style.display = 'block';
            startTime = new Date();
            timer = setInterval(updateTime, 1000);
            document.querySelector('.form-2').scrollIntoView({ behavior: 'smooth', block: 'start' });
        }
    }

    function updateTime() {
        const elapsed = Math.floor((new Date() - startTime) / 1000);
        const el = document.getElementById('elapsed');
        if (el) el.textContent = elapsed;
    }

    document.addEventListener('DOMContentLoaded', function () {
        let currentQuestion = 0;
        const totalQuestions = {{ count($selectedQuestions) }};
        const questionIds    = @json(array_column($selectedQuestions, 'id'));

        document.getElementById('next-question').addEventListener('click', function () {
            const questionId     = questionIds[currentQuestion];
            const selectedOption = document.querySelector('input[name="' + questionId + '"]:checked');

            const errEl = document.getElementById('error_' + currentQuestion);
            if (!selectedOption) {
                errEl.classList.add('show');
                return;
            }
            errEl.classList.remove('show');

            document.getElementById('q_' + currentQuestion).classList.add('d-none');
            currentQuestion++;

            if (currentQuestion < totalQuestions) {
                const nextEl = document.getElementById('q_' + currentQuestion);
                nextEl.classList.remove('d-none');
                nextEl.scrollIntoView({ behavior: 'smooth', block: 'start' });
            }

            if (currentQuestion === totalQuestions - 1) {
                document.getElementById('next-question').classList.add('d-none');
                document.getElementById('submit-questions').classList.remove('d-none');
            }
        });

        document.getElementById('quiz-form').addEventListener('submit', function (event) {
            const questionId     = questionIds[currentQuestion];
            const selectedOption = document.querySelector('input[name="' + questionId + '"]:checked');

            const errEl = document.getElementById('error_' + currentQuestion);
            if (!selectedOption) {
                errEl.classList.add('show');
                event.preventDefault();
            } else {
                errEl.classList.remove('show');
                const totalTimeTaken = Math.floor((new Date() - startTime) / 1000);
                document.getElementById('time_taken').value = totalTimeTaken;
                clearInterval(timer);
            }
        });
    });
</script>

<script src="/new/assets/js/bundle.js"></script>
</body>

</html>
