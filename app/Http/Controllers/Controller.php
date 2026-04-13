<?php

namespace App\Http\Controllers;

use App\Models\Applicant;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Foundation\Validation\ValidatesRequests;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller as BaseController;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\View;
use Intervention\Image\Facades\Image;
use Jorenvh\Share\Share;
use Illuminate\Support\Facades\Schema;

class Controller extends BaseController
{
    use AuthorizesRequests, ValidatesRequests;

    public function home()
    {
        $title = "মেরিল প্রথম আলো পুরস্কার ২০২৫";
        $description = "মেরিল প্রথম আলো পুরস্কার ২০২৫-এর জমকালো অনুষ্ঠান উপভোগ করতে এবং প্রিয় তারকাদের সাথে দেখা করার সুযোগ জিতে নিতে প্রতিযোগিতায় অংশগ্রহণ করুন আজই।";
        $pageUrl = "https://merilprothomaloquiz.com/";
        $image = "/new/assets/img/fb.png";


        $questions = [
            [
                "id" => 1,
                "question" => "মেরিল–প্রথম আলো পুরস্কার ২০২৫-এ কততম আসর অনুষ্ঠিত হতে যাচ্ছে?",
                "options" => [
                    "ক" => "২৫",
                    "খ" => "২৩",
                    "গ" => "২৬",
                    "ঘ" => "২৭"
                ]
            ],
            [
                "id" => 2,
                "question" => "মেরিল–প্রথম আলো পুরস্কার ২০২২ সীমিত দৈর্ঘ্য কাহিনিচিত্রে সেরা অভিনেতা কে পেয়েছেন?",
                "options" => [
                    "ক" => "খাইরুল বাসার",
                    "খ" => "তৌসিফ মাহবুব",
                    "গ" => "প্রীতম হাসান",
                    "ঘ" => "ইয়াশ রোহান"
                ]
            ],
            [
                "id" => 3,
                "question" => "মেরিল–প্রথম আলো পুরস্কার ২০২১-এ কে সেরা সংগীতশিল্পী (পুরুষ) পুরস্কার পেয়েছেন?",
                "options" => [
                    "ক" => "তানভীর ইভান",
                    "খ" => "তাহসান খান",
                    "গ" => "এরফান মৃধা শিবলু",
                    "ঘ" => "প্রীতম হাসান"
                ]
            ],
            [
                "id" => 4,
                "question" => "মেরিল–প্রথম আলো তারকা জরিপ পুরস্কারে চলচ্চিত্র অভিনেতা হিসেবে কে বেশি পুরস্কার পেয়েছেন?",
                "options" => [
                    "ক" => "শাকিব খান",
                    "খ" => "রিয়াজ",
                    "গ" => "ফেরদৌস",
                    "ঘ" => "ইলিয়াস কাঞ্চন"
                ]
            ],
            [
                "id" => 5,
                "question" => "এককভাবে তারকা জরিপে সর্বোচ্চ ১০ বার পুরস্কার পেয়েছেন কোন অভিনেত্রী?",
                "options" => [
                    "ক" => "অপু বিশ্বাস",
                    "খ" => "শাবনূর",
                    "গ" => "পূর্ণিমা",
                    "ঘ" => "মাহিয়া মাহি"
                ]
            ],
            [
                "id" => 6,
                "question" => "মেরিল–প্রথম আলো পুরস্কার ২০১৪-এ কে আজীবন সম্মাননা পুরস্কার পেয়েছেন?",
                "options" => [
                    "ক" => "রাজ্জাক",
                    "খ" => "সুভাষ দত্ত",
                    "গ" => "সৈয়দ আব্দুল হাদী",
                    "ঘ" => "ববিতা"
                ]
            ],
            [
                "id" => 7,
                "question" => "মেরিল–প্রথম আলো পুরস্কার ২০১৬-এ উপস্থাপক কে ছিলেন?",
                "options" => [
                    "ক" => "চঞ্চল চৌধুরী ও মোশাররফ করিম",
                    "খ" => "ফেরদৌস-পূর্ণিমা",
                    "গ" => "আরেফিন শুভ ও সিয়াম আহমেদ",
                    "ঘ" => "হানিফ সংকেত"
                ]
            ],
            [
                "id" => 8,
                "question" => "শ্রেষ্ঠ নাট্যকারের জন্য মেরিল-প্রথম আলো সমালোচক পুরস্কার ২০১৮ কে পেয়েছেন?",
                "options" => [
                    "ক" => "রেদওয়ান রনি",
                    "খ" => "আশফাক নিপুণ",
                    "গ" => "সুমন আনোয়ার",
                    "ঘ" => "অনিমেষ আইচ"
                ]
            ],
            [
                "id" => 9,
                "question" => "মেরিল–প্রথম আলো পুরস্কার ২০১৮ -এ সেরা নবাগত অভিনেতা পুরস্কার কে পেয়েছেন?",
                "options" => [
                    "ক" => "শবনম বুবলী",
                    "খ" => "সিয়াম আহমেদ",
                    "গ" => "নাজিফা তুষি",
                    "ঘ" => "শবনম ফারিয়া"
                ]
            ],
            [
                "id" => 10,
                "question" => "মেরিল–প্রথম আলো পুরস্কার অনুষ্ঠানটি কোন টিভি চ্যানেলে প্রচারিত হয়?",
                "options" => [
                    "ক" => "বিটিভি",
                    "খ" => "মাছরাঙা টেলিভিশন",
                    "গ" => "এনটিভি",
                    "ঘ" => "আরটিভি"
                ]
            ],
            [
                "id" => 11,
                "question" => "২০২২ সালে তারকা জরিপ সেরা গায়ক পুরস্কার কে পেয়েছেন?",
                "options" => [
                    "ক" => "এরফান মৃধা শিবলু",
                    "খ" => "ইমরান মাহমুদুল",
                    "গ" => "প্রীতম হাসান",
                    "ঘ" => "হাবিব ওয়াহিদ"
                ]
            ],
            [
                "id" => 12,
                "question" => "মেরিল–প্রথম আলো পুরস্কার ২০১২-এ সেরা টিভি অভিনেতা সমালোচক কে ছিলেন?",
                "options" => [
                    "ক" => "মোশাররফ করিম",
                    "খ" => "ইমরান মাহমুদুল",
                    "গ" => "প্রীতম হাসান",
                    "ঘ" => "হাবিব ওয়াহিদ"
                ]
            ],
            [
                "id" => 13,
                "question" => "কে সবচেয়ে বেশিবার মেরিল-প্রথম আলো পুরস্কার পেয়েছেন?",
                "options" => [
                    "ক" => "মেহজাবিন",
                    "খ" => "জাকিয়া বারী মম",
                    "গ" => "নুসরাত ইমরোজ তিশা",
                    "ঘ" => "সুবর্ণা মুস্তাফা"
                ]
            ],
            [
                "id" => 14,
                "question" => "মেরিল–প্রথম আলো পুরস্কারে সংগীতশিল্পী (নারী) হিসেবে সর্বাধিক পুরস্কার কে পেয়েছেন?",
                "options" => [
                    "ক" => "সাবিনা ইয়াসমিন",
                    "খ" => "ন্যান্সি",
                    "গ" => "কোনাল",
                    "ঘ" => "কনা"
                ]
            ],
            [
                "id" => 15,
                "question" => "মেরিল–প্রথম আলো পুরস্কার–২০২৩–এ সেরা চলচ্চিত্র পরিচালকের পুরস্কার কে পেয়েছেন?",
                "options" => [
                    "ক" => "রায়হান রাফি",
                    "খ" => "গিয়াসউদ্দিন সেলিম",
                    "গ" => "মোহাম্মদ নূরুজ্জামান",
                    "ঘ" => "হিমেল আশরাফ"
                ]
            ]
        ];
        // প্রথম প্রশ্নটি আলাদা করে রাখুন
        $fixedQuestion = $questions[3];

        // বাকি প্রশ্নগুলো থেকে ৪টি র‌্যান্ডম প্রশ্ন নির্বাচন করুন
        $remainingQuestions = Arr::except($questions, [3]);
        $randomQuestions = Arr::random($remainingQuestions, 5);

        // প্রথম প্রশ্নটি সহ সব প্রশ্নগুলো একত্র করুন
        $selectedQuestions = array_merge([$fixedQuestion], $randomQuestions);


        return view('frontend.new_index', compact('title', 'description', 'pageUrl', 'image', 'selectedQuestions'));

    }

    public function formSubmit(Request $request)
    {
        // সঠিক উত্তরগুলি সংরক্ষণ করা
        $correctAnswers = [
            1 => '২৭',
            2 => 'প্রীতম হাসান',
            3 => 'তানভীর ইভান',
            4 => 'শাকিব খান',
            5 => 'শাবনূর',
            6 => 'রাজ্জাক',
            7 => 'ফেরদৌস-পূর্ণিমা',
            8 => 'রেদওয়ান রনি',
            9 => 'শবনম ফারিয়া',
            10 => 'মাছরাঙা টেলিভিশন',
            11 => 'এরফান মৃধা শিবলু',
            12 => 'মোশাররফ করিম',
            13 => 'নুসরাত ইমরোজ তিশা',
            14 => 'ন্যান্সি',
            15 => 'কিমোহাম্মদ নূরুজ্জামান',
			16 => 'আফরান নিশো',
			17 => 'ইমন',
			18 => '৪র্থ ',
			19 => 'শাকিব খান',
			20 => '১৩',
        ];

        $totalMarks = 0;
        $responses = $request->all();
        $answers = [];
        $questionIds = [];

        foreach ($correctAnswers as $questionId => $correctAnswer) {
            $answerKey = (string)$questionId;
            if (isset($responses[$answerKey]) && $responses[$answerKey] === $correctAnswer) {
                $totalMarks += 10;
            }
            if (isset($responses[$answerKey])) {
                $answers[] = $responses[$answerKey];
                $questionIds[] = $questionId;
            }
        }

        $timeTaken = $request->input('time_taken');
        if ($timeTaken >= 0 && $timeTaken <= 4) {
            $timeTaken = 1000;
        } /*elseif ($timeTaken >= 4 && $timeTaken <= 9) {
            $timeTaken = 400;
        }*/ else {
            $timeTaken = $request->input('time_taken');
        }


        // Data save to database
        $applicant = new Applicant();
        $applicant->name = $request->input('name');
        $applicant->phone = $request->input('mobile');
        $applicant->total_marks = $totalMarks;
        $applicant->time = $timeTaken;

        // Dynamically setting the answers and question IDs
        for ($i = 0; $i < 5; $i++) {
            if (isset($answers[$i])) {
                $answerField = 'ans_' . ($i + 1);
                $questionField = 'question_id_' . ($i + 1);
                $applicant->$answerField = $answers[$i];
                $applicant->$questionField = $questionIds[$i];
            }
        }

        // return $applicant;

        $applicant->save();

        return redirect()->route('leaderBoard', $applicant->id);


    }


    public function leaderBoard($id)
    {
        if (!$id) {
            return redirect()->route('home');
        }
        $applicant = Applicant::find($id);

        $leaders = Applicant::select('name', 'total_marks', 'time')
            ->orderBy('total_marks', 'DESC')
            ->orderBy('time', 'ASC')
            ->distinct('name')
            ->take(10)
            ->get();
        return view('frontend.leader', compact('applicant', 'leaders'));

    }

    public function urlRedirect($value)
    {

        $image = '/certificates/' . $value . '_certificate.png';

        return \view('welcome', compact('image'));
        // return redirect()->route('home');
    }

    public function certificate()
    {
        $applicantIds = request()->session()->get('applicant_id');
        if (!$applicantIds) {
            return redirect()->route('home');
        }
        $firstApplicantId = $applicantIds[0];

        $applicant = Applicant::find($firstApplicantId);
        $updatedFilename = str_replace("_certificate.png", "", $applicant->file);

        $shareComponent = \Share::page(
            "http://cookandconnect.pustihomechef.com/" . $updatedFilename,
            "পুষ্টি হোম শেফ",
        )->facebook([
            'title' => "পুষ্টি হোম শেফ ",
            'description' => "পুষ্টি হোম শেফ ",
            'image' => $applicant->file
        ]);
        /*  ->twitter()
          ->linkedin()
          ->telegram()
          ->whatsapp()
          ->reddit();*/


        $title = "পুষ্টি হোম শেফ";
        $description = "পুষ্টি হোম শেফ";
        $pageUrl = "http://cookandconnect.pustihomechef.com/" . $applicant->file;
        $image = "http://cookandconnect.pustihomechef.com/" . $applicant->file;

        Session::forget('applicant_id');

        return view('frontend.certificate', compact('applicant', 'shareComponent', 'title', 'description', 'pageUrl', 'image'));

    }

    public function quizSave(Request $request)
    {
        //return $request->all();


        try {

            // Load the certificate template image
            $template = Image::make(public_path('certificate.jpg'));

            // Add the applicant's name to the certificate
            $template->text($request['name'], 430, 395, function ($font) {
                $font->file(public_path('/font/HindSiliguri-Bold.ttf'));
                $font->size(50);
                $font->color('#fffff');
            });


            // Save the certificate image with a dynamic name
            $imageName = time() . '_certificate.png';
            $template->save(public_path('certificates/' . $imageName));
            $request['file'] = 'certificates/' . $imageName;

            $applicant = Applicant::create($request->all());

            Session::push('applicant_id', $applicant->id);

            return [
                'code' => 200,
                'message' => "অভিনন্দন! আপনি সফলভাবে উত্তর দিয়েছেন, অনুগ্রহ করে আপনার সার্টিফিকেট ডাউনলোড করুন এবং সোশ্যাল মিডিয়াতে শেয়ার করুন",
                'data' => $applicant,
            ];
        } catch (\Exception $e) {
            return [
                'code' => 400,
                'message' => $e->getMessage(),
            ];
        }

    }
}


