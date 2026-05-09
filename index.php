<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>الذكاء العاطفي للأستاذ — مدخل لبناء علاقة تربوية جيدة</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet" />
  <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@300;400;600;700;900&family=Tajawal:wght@300;400;500;700&display=swap" rel="stylesheet" />
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" />
  <link rel="stylesheet" href="style.css">
</head>
<body>

<!-- NAVBAR -->
<nav class="navbar navbar-expand-lg">
  <div class="container">
    <a class="navbar-brand" href="#">
      <div class="brand-icon">💚</div>
      الذكاء العاطفي للأستاذ
    </a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="navbarNav">
      <ul class="navbar-nav me-auto me-lg-0 ms-lg-auto gap-1">
        <li class="nav-item"><a class="nav-link" href="#about"><i class="fa-solid fa-book-open fa-sm me-1"></i>المفاهيم</a></li>
        <li class="nav-item"><a class="nav-link" href="#experiences"><i class="fa-solid fa-comments fa-sm me-1"></i>التجارب</a></li>
        <li class="nav-item"><a class="nav-link" href="#share"><i class="fa-solid fa-pen fa-sm me-1"></i>شارك تجربتك</a></li>
        <li class="nav-item"><a class="nav-link" href="#quiz"><i class="fa-solid fa-star fa-sm me-1"></i>الاختبار الذاتي</a></li>
        <li class="nav-item"><a class="nav-link" href="#resources"><i class="fa-solid fa-folder-open fa-sm me-1"></i>الموارد</a></li>

<div id="authArea"></div>
      </ul>
    </div>
  </div>
</nav>

<!-- HERO -->
<section class="hero" id="home">
  <div class="container">
    <div class="row align-items-center g-5">
      <div class="col-lg-6 hero-content">
        <div class="hero-badge">
          <i class="fa-solid fa-graduation-cap"></i>
          مشروع تخرج — مركز تكوين الأساتذة
        </div>
        <h1>
          الذكاء <span class="accent">العاطفي</span> للأستاذ<br />
          مدخل لبناء علاقة<br />تربوية جيدة
        </h1>
        <p class="lead">
          منصة تشاركية لتبادل التجارب والخبرات حول دور الذكاء العاطفي في تعزيز العلاقة بين الأستاذ والمتعلم وبناء بيئة تعليمية صحية ومحفزة.
        </p>
        <div class="hero-actions">
          <a href="#experiences" class="btn-primary-custom">
            <i class="fa-solid fa-comments"></i>
            استكشف التجارب
          </a>
          <a href="#share" class="btn-outline-custom">
            <i class="fa-solid fa-pen-to-square"></i>
            شارك تجربتك
          </a>
        </div>
        <div class="hero-stats">
          <div class="hero-stat">
            <span class="num" id="counter-exp">0</span>
            <span class="lbl">تجربة مشاركة</span>
          </div>
          <div class="hero-stat">
            <span class="num" id="counter-teach">0</span>
            <span class="lbl">أستاذ مشارك</span>
          </div>
          <div class="hero-stat">
            <span class="num" id="counter-reg">0</span>
            <span class="lbl">جهة تعليمية</span>
          </div>
        </div>
      </div>
      <div class="col-lg-6 hero-visual">
        <div class="hero-card-stack">
          <div class="floating-card">
            <div class="fc-icon">🧠</div>
            <div class="fc-title">الوعي الذاتي</div>
            <div class="fc-sub">معرفة المشاعر والتحكم فيها</div>
          </div>
          <div class="floating-card card-2">
            <div class="fc-icon">🤝</div>
            <div class="fc-title">التعاطف التربوي</div>
            <div class="fc-sub">فهم مشاعر المتعلمين وتحفيزهم</div>
          </div>
          <div class="floating-card card-3">
            <div class="fc-icon">🌱</div>
            <div class="fc-title">علاقة تربوية صحية</div>
            <div class="fc-sub">بيئة تعليمية آمنة ومحفزة</div>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- ABOUT / CONCEPTS -->
<section id="about" class="bg-light-custom">
  <div class="container">
    <div class="section-header fade-up">
      <span class="section-tag">المفاهيم الأساسية</span>
      <h2>أبعاد الذكاء العاطفي في الوسط التربوي</h2>
      <p>يعتمد نموذج الذكاء العاطفي على خمسة أبعاد رئيسية تنعكس مباشرة على جودة التفاعل بين الأستاذ والمتعلم</p>
      <div class="divider"></div>
    </div>
    <div class="row g-4">
      <div class="col-md-6 col-lg-4 fade-up">
        <div class="concept-card">
          <div class="concept-icon">🔍</div>
          <h5>الوعي الذاتي</h5>
          <p>قدرة الأستاذ على التعرف على مشاعره وانفعالاته الداخلية وأثرها على سلوكه التربوي داخل الفصل الدراسي.</p>
        </div>
      </div>
      <div class="col-md-6 col-lg-4 fade-up">
        <div class="concept-card">
          <div class="concept-icon">⚖️</div>
          <h5>التنظيم الانفعالي</h5>
          <p>القدرة على إدارة المشاعر والسيطرة عليها في المواقف التربوية الصعبة والمتوترة، وتحويلها إلى طاقة إيجابية.</p>
        </div>
      </div>
      <div class="col-md-6 col-lg-4 fade-up">
        <div class="concept-card">
          <div class="concept-icon">💪</div>
          <h5>الدافعية الذاتية</h5>
          <p>الشغف بالمهنة والالتزام بتطوير الذات والسعي المستمر نحو تحقيق الأهداف التعليمية بحماس واندفاع.</p>
        </div>
      </div>
      <div class="col-md-6 col-lg-4 fade-up">
        <div class="concept-card">
          <div class="concept-icon">❤️</div>
          <h5>التعاطف</h5>
          <p>القدرة على استيعاب مشاعر المتعلمين ووجهات نظرهم وتقديم الدعم العاطفي المناسب لكل متعلم حسب حاجته.</p>
        </div>
      </div>
      <div class="col-md-6 col-lg-4 fade-up">
        <div class="concept-card">
          <div class="concept-icon">🌐</div>
          <h5>المهارات الاجتماعية</h5>
          <p>إدارة العلاقات البناءة مع المتعلمين والزملاء وأولياء الأمور وبناء تواصل فعّال ومؤثر في البيئة المدرسية.</p>
        </div>
      </div>
      <div class="col-md-6 col-lg-4 fade-up">
        <div class="concept-card">
          <div class="concept-icon">🏫</div>
          <h5>المناخ الصفي الإيجابي</h5>
          <p>خلق بيئة تعليمية آمنة يشعر فيها المتعلم بالاحترام والتقبل والتشجيع، مما ينعكس إيجاباً على مستوى تعلمه.</p>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- EXPERIENCES -->
<section id="experiences">
  <div class="container">
    <div class="section-header fade-up">
      <span class="section-tag">منتدى التجارب</span>
      <h2>تجارب الأساتذة</h2>
      <p>تجارب حقيقية يشاركها الأساتذة حول توظيف الذكاء العاطفي في ممارستهم التربوية اليومية</p>
      <div class="divider"></div>
    </div>

    <div class="search-wrap fade-up">
      <input type="text" id="searchInput" placeholder="ابحث عن تجربة..." />
      <i class="fa-solid fa-search"></i>
    </div>

    <div class="filter-btns fade-up" id="filterBtns">
      <button class="filter-btn active" data-filter="all">الكل</button>
      <button class="filter-btn" data-filter="وعي-ذاتي">الوعي الذاتي</button>
      <button class="filter-btn" data-filter="تعاطف">التعاطف</button>
      <button class="filter-btn" data-filter="تحفيز">التحفيز</button>
      <button class="filter-btn" data-filter="إدارة-صف">إدارة الصف</button>
      <button class="filter-btn" data-filter="تواصل">التواصل</button>
    </div>

    <div class="row g-4" id="experiencesGrid">
      <!-- injected by JS -->
    </div>

    <div class="text-center mt-4 fade-up">
      <button class="btn-primary-custom" onclick="loadMoreExp()" id="loadMoreBtn" style="display:inline-flex">
        <i class="fa-solid fa-rotate-right"></i>
        تحميل المزيد
      </button>
    </div>
  </div>
</section>

<!-- SHARE FORM -->
<section id="share">
  <div class="container">
    <div class="row justify-content-center">
      <div class="col-lg-8">
        <div class="section-header fade-up">
          <span class="section-tag">شارك تجربتك</span>
          <h2>أضف تجربتك التربوية</h2>
          <p>تجربتك قيّمة وتستحق أن تُشارك! ساهم في إثراء هذا الرصيد التربوي الجماعي</p>
          <div class="divider"></div>
        </div>
        <div class="form-card fade-up">
          <form id="expForm">
            <div class="row g-3">
              <div class="col-md-6">
                <label class="form-label">الاسم (أو مستعار)</label>
                <input type="text" class="form-control" id="fname" placeholder="مثال: أ. محمد ..." required />
              </div>
              <div class="col-md-6">
                <label class="form-label">التخصص / المادة</label>
                <input type="text" class="form-control" id="fsubject" placeholder="مثال: الرياضيات، اللغة العربية..." />
              </div>
              <div class="col-md-6">
                <label class="form-label">المرحلة التعليمية</label>
                <select class="form-select" id="flevel">
                  <option value="">اختر...</option>
                  <option>الابتدائية</option>
                  <option>الإعدادية</option>
                  <option>الثانوية</option>
                  <option>التعليم العالي</option>
                </select>
              </div>
              <div class="col-md-6">
                <label class="form-label">بُعد الذكاء العاطفي</label>
                <select class="form-select" id="ftag">
                  <option value="">اختر...</option>
                  <option value="وعي-ذاتي">الوعي الذاتي</option>
                  <option value="تعاطف">التعاطف</option>
                  <option value="تحفيز">التحفيز</option>
                  <option value="إدارة-صف">إدارة الصف</option>
                  <option value="تواصل">التواصل</option>
                </select>
              </div>
              <div class="col-12">
                <label class="form-label">عنوان التجربة</label>
                <input type="text" class="form-control" id="ftitle" placeholder="عنوان موجز لتجربتك..." required />
              </div>
              <div class="col-12">
                <label class="form-label">تفاصيل التجربة</label>
                <textarea class="form-control" id="fbody" placeholder="صف تجربتك التربوية بتفصيل: ما السياق؟ ما الموقف؟ كيف وظفت الذكاء العاطفي؟ ما النتيجة؟" required></textarea>
              </div>
              <div class="col-12">
                <button type="submit" class="btn-submit">
                  <i class="fa-solid fa-paper-plane me-2"></i>
                  نشر التجربة
                </button>
              </div>
            </div>
          </form>
          <div class="success-msg" id="successMsg">
            <i class="fa-solid fa-circle-check d-block"></i>
            <h5>شكراً لمشاركتك!</h5>
            <p>تجربتك تُغني هذه المنصة وتُلهم زملاءك الأساتذة. ستظهر تجربتك بعد المراجعة.</p>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- QUIZ -->
<section id="quiz">
  <div class="container">
    <div class="section-header fade-up">
      <span class="section-tag">الاختبار الذاتي</span>
      <h2>كيف مستواك في الذكاء العاطفي؟</h2>
      <p>أجب عن هذه الأسئلة بصدق لمعرفة مستوى ذكائك العاطفي في ممارستك التربوية</p>
      <div class="divider"></div>
    </div>
    <div class="quiz-wrap fade-up">
      <div class="quiz-progress-bar">
        <div class="quiz-progress-fill" id="quizProgress" style="width:0%"></div>
      </div>
      <p style="font-size:0.85rem;color:var(--muted);margin-bottom:1.5rem;text-align:center" id="quizCounter">السؤال 1 من 8</p>

      <!-- Questions -->
      <div class="quiz-question active" data-q="0">
        <h5>عندما يُعبّر متعلم عن ضائقة عاطفية أو مشكلة شخصية في الصف، كيف تتصرف عادةً؟</h5>
        <div class="quiz-option" onclick="selectOpt(this,0,3)"><div class="opt-dot"></div>أتوقف وأعطيه الانتباه الكامل وأستمع بتعاطف</div>
        <div class="quiz-option" onclick="selectOpt(this,0,2)"><div class="opt-dot"></div>أعترف بمشاعره بسرعة ثم أكمل الدرس</div>
        <div class="quiz-option" onclick="selectOpt(this,0,1)"><div class="opt-dot"></div>أحيله للمرشد التربوي وأكمل الدرس</div>
        <div class="quiz-option" onclick="selectOpt(this,0,0)"><div class="opt-dot"></div>أطلب منه ضبط نفسه وعدم مقاطعة الدرس</div>
      </div>

      <div class="quiz-question" data-q="1">
        <h5>في موقف مثير للغضب داخل الفصل (تصرف مستفز من متعلم)، ما أسلوبك في التعامل معه؟</h5>
        <div class="quiz-option" onclick="selectOpt(this,1,3)"><div class="opt-dot"></div>أخذ نفسًا عميقًا وأستجيب بهدوء ومنطقية</div>
        <div class="quiz-option" onclick="selectOpt(this,1,2)"><div class="opt-dot"></div>أحاول التهدئة ولكن قد ترتفع نبرتي أحيانًا</div>
        <div class="quiz-option" onclick="selectOpt(this,1,1)"><div class="opt-dot"></div>أجد صعوبة في كبح ردود فعلي أحياناً</div>
        <div class="quiz-option" onclick="selectOpt(this,1,0)"><div class="opt-dot"></div>أفقد أعصابي وأتصرف بانفعال</div>
      </div>

      <div class="quiz-question" data-q="2">
        <h5>كيف تتعامل مع متعلم يعاني من صعوبات في التعلم أو تأخر دراسي؟</h5>
        <div class="quiz-option" onclick="selectOpt(this,2,3)"><div class="opt-dot"></div>أقدم دعماً شخصياً مخصصاً وأتواصل مع أسرته</div>
        <div class="quiz-option" onclick="selectOpt(this,2,2)"><div class="opt-dot"></div>أشجعه وأقدم له بعض الدعم الإضافي</div>
        <div class="quiz-option" onclick="selectOpt(this,2,1)"><div class="opt-dot"></div>أعاملهم مثل بقية المتعلمين دون تمييز خاص</div>
        <div class="quiz-option" onclick="selectOpt(this,2,0)"><div class="opt-dot"></div>أشعر بالإحباط وأجد صعوبة في التعامل معهم</div>
      </div>

      <div class="quiz-question" data-q="3">
        <h5>كيف توصف علاقتك العامة مع متعلميك؟</h5>
        <div class="quiz-option" onclick="selectOpt(this,3,3)"><div class="opt-dot"></div>علاقة ثقة واحترام متبادل وأتذكر اهتماماتهم</div>
        <div class="quiz-option" onclick="selectOpt(this,3,2)"><div class="opt-dot"></div>علاقة جيدة في معظمها لكنها تبقى رسمية</div>
        <div class="quiz-option" onclick="selectOpt(this,3,1)"><div class="opt-dot"></div>علاقة مهنية بحتة محصورة في المادة الدراسية</div>
        <div class="quiz-option" onclick="selectOpt(this,3,0)"><div class="opt-dot"></div>علاقة متوترة وأجد صعوبة في التواصل مع بعضهم</div>
      </div>

      <div class="quiz-question" data-q="4">
        <h5>عندما يختلف متعلم معك في وجهة نظر داخل الفصل، كيف تتصرف؟</h5>
        <div class="quiz-option" onclick="selectOpt(this,4,3)"><div class="opt-dot"></div>أشجعه على إبداء رأيه وأناقشه باحترام وانفتاح</div>
        <div class="quiz-option" onclick="selectOpt(this,4,2)"><div class="opt-dot"></div>أستمع إليه ثم أشرح وجهة نظري بلطف</div>
        <div class="quiz-option" onclick="selectOpt(this,4,1)"><div class="opt-dot"></div>أقبل رأيه لكن أُكمل بوجهة نظري</div>
        <div class="quiz-option" onclick="selectOpt(this,4,0)"><div class="opt-dot"></div>أشعر بعدم الارتياح وأطلب منه العودة للموضوع</div>
      </div>

      <div class="quiz-question" data-q="5">
        <h5>كيف تقيّم مستوى الدافعية لديك نحو مهنة التعليم في الوقت الراهن؟</h5>
        <div class="quiz-option" onclick="selectOpt(this,5,3)"><div class="opt-dot"></div>عالي جداً، مهنتي رسالة وأتطور باستمرار</div>
        <div class="quiz-option" onclick="selectOpt(this,5,2)"><div class="opt-dot"></div>جيد، رغم بعض الإرهاق أُحب ما أفعله</div>
        <div class="quiz-option" onclick="selectOpt(this,5,1)"><div class="opt-dot"></div>متوسط، أؤدي واجبي لكن دون حماس كبير</div>
        <div class="quiz-option" onclick="selectOpt(this,5,0)"><div class="opt-dot"></div>منخفض، أشعر بالاحتراق الوظيفي</div>
      </div>

      <div class="quiz-question" data-q="6">
        <h5>بعد يوم دراسي صعب ومرهق، كيف تتعامل مع مشاعرك السلبية؟</h5>
        <div class="quiz-option" onclick="selectOpt(this,6,3)"><div class="opt-dot"></div>أمارس استراتيجيات تنظيم انفعالي صحية وفعّالة</div>
        <div class="quiz-option" onclick="selectOpt(this,6,2)"><div class="opt-dot"></div>أحتاج وقتاً للتعافي لكن أتجاوزها بسرعة</div>
        <div class="quiz-option" onclick="selectOpt(this,6,1)"><div class="opt-dot"></div>أحملها معي أحياناً لليوم التالي</div>
        <div class="quiz-option" onclick="selectOpt(this,6,0)"><div class="opt-dot"></div>أجد صعوبة كبيرة في التخلص من مشاعر الإحباط</div>
      </div>

      <div class="quiz-question" data-q="7">
        <h5>كيف تُقيّم قدرتك على ملاحظة المتعلم الذي يمر بأزمة عاطفية دون أن يُعبّر عنها؟</h5>
        <div class="quiz-option" onclick="selectOpt(this,7,3)"><div class="opt-dot"></div>أكتشف ذلك بسرعة من تعابير الوجه والسلوك</div>
        <div class="quiz-option" onclick="selectOpt(this,7,2)"><div class="opt-dot"></div>أكتشف ذلك أحياناً بعد مراقبة دقيقة</div>
        <div class="quiz-option" onclick="selectOpt(this,7,1)"><div class="opt-dot"></div>ألاحظ ذلك فقط حين يكون التغيير واضحاً جداً</div>
        <div class="quiz-option" onclick="selectOpt(this,7,0)"><div class="opt-dot"></div>أجد صعوبة في ملاحظة ذلك بشكل عام</div>
      </div>

      <!-- Result -->
      <div class="quiz-result" id="quizResult">
        <div class="result-circle">
          <span class="score" id="resultScore">0</span>
          <span class="total">من 24</span>
        </div>
        <div class="result-level" id="resultLevel"></div>
        <p class="result-desc" id="resultDesc"></p>
        <button class="btn-quiz" onclick="resetQuiz()">
          <i class="fa-solid fa-rotate-right me-1"></i>
          إعادة الاختبار
        </button>
      </div>

      <div class="quiz-nav" id="quizNav">
        <button class="btn-quiz-outline" id="prevBtn" onclick="changeQ(-1)" style="display:none">
          <i class="fa-solid fa-arrow-right me-1"></i> السابق
        </button>
        <button class="btn-quiz" id="nextBtn" onclick="changeQ(1)">
          التالي <i class="fa-solid fa-arrow-left ms-1"></i>
        </button>
      </div>
    </div>
  </div>
</section>

<!-- RESOURCES -->
<section id="resources">
  <div class="container">
    <div class="section-header fade-up">
      <span class="section-tag">الموارد التربوية</span>
      <h2>مراجع ومصادر للتعمق</h2>
      <p>مراجع ومصادر تربوية مختارة حول الذكاء العاطفي في الحقل التعليمي</p>
      <div class="divider"></div>
    </div>
    <div class="row g-3">
      <div class="col-md-6 col-lg-4 fade-up">
        <div class="resource-item">
          <div class="res-icon" style="background:#e8f5ef; color:var(--primary)">📘</div>
          <div class="res-info">
            <h6>الذكاء العاطفي — دانيال غولمان</h6>
            <p>المرجع الأساسي الذي أرسى مفهوم الذكاء العاطفي وأبعاده الخمسة</p>
            <span class="res-type" style="background:#e8f5ef;color:var(--primary)">كتاب</span>
          </div>
        </div>
      </div>
      <div class="col-md-6 col-lg-4 fade-up">
        <div class="resource-item">
          <div class="res-icon" style="background:#fdf1e8; color:var(--accent)">🎓</div>
          <div class="res-info">
            <h6>الكفايات الانفعالية للمعلم</h6>
            <p>دراسة حول دور المشاعر في تشكيل الكفاءة التدريسية وجودتها</p>
            <span class="res-type" style="background:#fdf1e8;color:var(--accent)">بحث أكاديمي</span>
          </div>
        </div>
      </div>
      <div class="col-md-6 col-lg-4 fade-up">
        <div class="resource-item">
          <div class="res-icon" style="background:#eef2ff; color:#4f46e5">🎥</div>
          <div class="res-info">
            <h6>التعلم الاجتماعي والعاطفي في المدرسة</h6>
            <p>سلسلة محاضرات تدريبية للأساتذة حول تطبيق التعلم الاجتماعي العاطفي</p>
            <span class="res-type" style="background:#eef2ff;color:#4f46e5">فيديو تكويني</span>
          </div>
        </div>
      </div>
      <div class="col-md-6 col-lg-4 fade-up">
        <div class="resource-item">
          <div class="res-icon" style="background:#fff0f0; color:#e53e3e">📝</div>
          <div class="res-info">
            <h6>العلاقة التربوية وأثرها في التحصيل</h6>
            <p>مقالة علمية تستعرض الدراسات حول تأثير جودة العلاقة التربوية</p>
            <span class="res-type" style="background:#fff0f0;color:#e53e3e">مقالة علمية</span>
          </div>
        </div>
      </div>
      <div class="col-md-6 col-lg-4 fade-up">
        <div class="resource-item">
          <div class="res-icon" style="background:#f0fff4; color:#38a169">🧩</div>
          <div class="res-info">
            <h6>استراتيجيات التدريس بعاطفة</h6>
            <p>دليل عملي للأساتذة لدمج الذكاء العاطفي في أساليب التدريس اليومية</p>
            <span class="res-type" style="background:#f0fff4;color:#38a169">دليل عملي</span>
          </div>
        </div>
      </div>
      <div class="col-md-6 col-lg-4 fade-up">
        <div class="resource-item">
          <div class="res-icon" style="background:#fffbeb; color:#d97706">🔬</div>
          <div class="res-info">
            <h6>نموذج ماير وسالوفي للذكاء العاطفي</h6>
            <p>الأساس النظري الذي يُمكّن من قياس الذكاء العاطفي وفق معايير علمية موثّقة</p>
            <span class="res-type" style="background:#fffbeb;color:#d97706">نموذج نظري</span>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- FOOTER -->
<footer>
  <div class="container">
    <div class="footer-logo">💚 الذكاء العاطفي للأستاذ</div>
    <p>مشروع تخرج من مركز تكوين الأساتذة</p>
    <div class="footer-links">
      <a href="#about">المفاهيم</a>
      <a href="#experiences">التجارب</a>
      <a href="#share">شارك</a>
      <a href="#quiz">الاختبار</a>
      <a href="#resources">الموارد</a>
    </div>
    <p style="font-size:0.78rem;margin-top:0.5rem">© 2025 — موقع تعليمي لمشروع التخرج • جميع الحقوق محفوظة</p>
  </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script>
// ============================================
// EXPERIENCES DATA (Static backup - will be replaced by database)
// ============================================
let experiences = [
  {
    name: "أ. فاطمة الزهراء",
    subject: "اللغة العربية | الثانوية",
    avatarBg: "#e8f5ef", avatarColor: "#1a6b4a", initials: "ف.ز",
    tag: "تعاطف",
    text: "كانت إحدى تلميذاتي متراجعة في أداءها الدراسي، فبدلاً من العتاب قاربتها بتعاطف وسألتها في فضاء خاص عن أحوالها. أخبرتني بظروف أسرية صعبة. استطعت من خلال الاستماع الحقيقي وإعادة تشجيعها أن أساعدها على استعادة ثقتها.",
    likes: 34, liked: false
  },
  {
    name: "أ. يوسف أمجاهد",
    subject: "الرياضيات | الإعدادية",
    avatarBg: "#eef2ff", avatarColor: "#4f46e5", initials: "ي.أ",
    tag: "إدارة-صف",
    text: "واجهت موقفاً صعباً مع متعلم مشاغب. بدلاً من العقاب الفوري، لاحظت أنه يلتمس الانتباه. أعطيته دوراً قيادياً في الفصل، فتحولت طاقته المشاغبة إلى مشاركة فعّالة وإيجابية.",
    likes: 41, liked: false
  },
  {
    name: "أ. ليلى بنمسعود",
    subject: "العلوم الطبيعية | الابتدائية",
    avatarBg: "#fdf1e8", avatarColor: "#e07b39", initials: "ل.ب",
    tag: "تحفيز",
    text: "قررت في بداية كل حصة مشاركة المتعلمين بكلمة تشجيعية مخصصة. لاحظت تحولاً ملحوظاً في المناخ الصفي؛ بدأ المتعلمون يأتون بشغف أكبر وتقل الصراعات البينية بصورة ملفتة.",
    likes: 28, liked: false
  },
  {
    name: "أ. عمر لحلو",
    subject: "التاريخ والجغرافيا | الثانوية",
    avatarBg: "#f0fff4", avatarColor: "#38a169", initials: "ع.ل",
    tag: "وعي-ذاتي",
    text: "صارحني أحد المتعلمين بأن أسلوبي يبدو متعالياً أحياناً. كان صعباً أول الأمر، لكنني تأملت فيه وبدأت بمراقبة ردود أفعالي. تلك الملاحظة كانت بداية تحول حقيقي في طريقة تعاملي.",
    likes: 19, liked: false
  },
  {
    name: "أ. سناء الرحيمي",
    subject: "التربية الإسلامية | الإعدادية",
    avatarBg: "#fff0f0", avatarColor: "#e53e3e", initials: "س.ر",
    tag: "تواصل",
    text: "أنشأت مجموعة تواصل مع أولياء الأمور لمشاركتهم الإنجازات الصغيرة والتقدم اليومي للمتعلمين. أثّر ذلك إيجابياً على الثقة المتبادلة وجعل المتعلمين يشعرون بأن الجميع يدعمهم.",
    likes: 23, liked: false
  },
  {
    name: "أ. رشيد فادن",
    subject: "الفيزياء | الثانوية التأهيلية",
    avatarBg: "#fffbeb", avatarColor: "#d97706", initials: "ر.ف",
    tag: "وعي-ذاتي",
    text: "بدأت بتدوين مذكرات يومية تعكس حالتي الانفعالية قبل وبعد الحصص. هذه الممارسة البسيطة ساعدتني على تحديد المواقف التي تستفزني وبناء استراتيجيات استجابة أكثر حكمةً ونضجاً.",
    likes: 16, liked: false
  }
];

let activeFilter = "all";
let searchQuery = "";

// ============================================
// RENDER FUNCTIONS
// ============================================
function escapeHtml(text) {
    if (!text) return '';
    const div = document.createElement('div');
    div.textContent = text;
    return div.innerHTML;
}

function renderExp(arr) {
    const grid = document.getElementById("experiencesGrid");
    if (!grid) return;
    grid.innerHTML = "";
    
    if (arr.length === 0) {
        grid.innerHTML = `<div class="col-12 text-center py-5">
            <i class="fa-regular fa-folder-open fa-3x mb-3" style="color:#ccc"></i>
            <p>لا توجد تجارب متاحة حالياً</p>
        </div>`;
        return;
    }
    
    arr.forEach((e, i) => {
        const col = document.createElement("div");
        col.className = "col-md-6 col-lg-4 fade-up";
        col.setAttribute("data-tag", e.tag);
        col.innerHTML = `
            <div class="exp-card">
                <div class="exp-header">
                    <div class="exp-avatar" style="background:${e.avatarBg};color:${e.avatarColor}">${e.initials}</div>
                    <div class="exp-meta">
                        <h6>${escapeHtml(e.name)}</h6>
                        <span>${escapeHtml(e.subject)}</span>
                    </div>
                </div>
                <p class="exp-body">${escapeHtml(e.text)}</p>
                <div class="exp-footer">
                    <span class="exp-tag">${escapeHtml(e.tag.replace(/-/g," "))}</span>
                    <div class="exp-likes" onclick="toggleLike(${i}, this)">
                        <i class="fa-${e.liked ? 'solid' : 'regular'} fa-heart"></i>
                        <span>${e.likes}</span>
                    </div>
                </div>
            </div>`;
        grid.appendChild(col);
    });
    observeFadeUp();
}

function getFiltered() {
    return experiences.filter(e => {
        const matchTag = activeFilter === "all" || e.tag === activeFilter;
        const matchSearch = !searchQuery || 
            e.text.toLowerCase().includes(searchQuery.toLowerCase()) || 
            e.name.toLowerCase().includes(searchQuery.toLowerCase()) || 
            e.tag.toLowerCase().includes(searchQuery.toLowerCase());
        return matchTag && matchSearch;
    });
}

function loadMoreExp() {
    renderExp(getFiltered());
}

function toggleLike(index, element) {
    experiences[index].liked = !experiences[index].liked;
    experiences[index].likes += experiences[index].liked ? 1 : -1;
    element.classList.toggle("liked", experiences[index].liked);
    element.querySelector("i").className = experiences[index].liked ? "fa-solid fa-heart" : "fa-regular fa-heart";
    element.querySelector("span").textContent = experiences[index].likes;
}

// ============================================
// FILTER & SEARCH
// ============================================
const filterBtns = document.getElementById("filterBtns");
if (filterBtns) {
    filterBtns.addEventListener("click", e => {
        const btn = e.target.closest(".filter-btn");
        if (!btn) return;
        document.querySelectorAll(".filter-btn").forEach(b => b.classList.remove("active"));
        btn.classList.add("active");
        activeFilter = btn.dataset.filter;
        renderExp(getFiltered());
    });
}

const searchInput = document.getElementById("searchInput");
if (searchInput) {
    searchInput.addEventListener("input", e => {
        searchQuery = e.target.value.trim();
        renderExp(getFiltered());
    });
}

// Initial render
renderExp(experiences);
const loadMoreBtn = document.getElementById("loadMoreBtn");
if (loadMoreBtn) loadMoreBtn.style.display = "none";

// ============================================
// SHARE EXPERIENCE FORM
// ============================================
const expForm = document.getElementById("expForm");
if (expForm) {
    expForm.addEventListener("submit", async (e) => {
        e.preventDefault();

        const submitBtn = expForm.querySelector('button[type="submit"]');
        const originalText = submitBtn.innerHTML;
        submitBtn.innerHTML = '<i class="fa-solid fa-spinner fa-spin me-2"></i> جاري النشر...';
        submitBtn.disabled = true;

        try {
            const response = await fetch('get_session.php');
            const currentUser = await response.json();

            if (!currentUser.loggedIn) {
                alert("⚠️ يجب تسجيل الدخول أولاً لمشاركة تجربتك");
                window.location.href = "login.php";
                submitBtn.innerHTML = originalText;
                submitBtn.disabled = false;
                return;
            }

            const name = currentUser.name;
            const subject = document.getElementById("fsubject").value.trim();
            const level = document.getElementById("flevel").value;
            const tag = document.getElementById("ftag").value;
            const title = document.getElementById("ftitle").value.trim();
            const body = document.getElementById("fbody").value.trim();

            if (!title || !body) {
                alert("❌ الرجاء إدخال عنوان وتفاصيل التجربة");
                submitBtn.innerHTML = originalText;
                submitBtn.disabled = false;
                return;
            }

            if (!level) {
                alert("❌ الرجاء اختيار المرحلة التعليمية");
                submitBtn.innerHTML = originalText;
                submitBtn.disabled = false;
                return;
            }

            if (!tag) {
                alert("❌ الرجاء اختيار بُعد الذكاء العاطفي");
                submitBtn.innerHTML = originalText;
                submitBtn.disabled = false;
                return;
            }

            const formData = new URLSearchParams();
            formData.append('title', title);
            formData.append('body', body);
            formData.append('subject', subject);
            formData.append('level', level);
            formData.append('tag', tag);

            const saveResponse = await fetch('save_experience.php', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/x-www-form-urlencoded',
                },
                body: formData.toString()
            });
            
            const result = await saveResponse.json();
            
            if (result.success) {
                const colors = [
                    {bg:"#e8f5ef",c:"#1a6b4a"},
                    {bg:"#eef2ff",c:"#4f46e5"},
                    {bg:"#fdf1e8",c:"#e07b39"},
                    {bg:"#f0fff4",c:"#38a169"}
                ];
                
                const cl = colors[Math.floor(Math.random()*colors.length)];
                const initials = name.split(" ").slice(0,2).map(w=>w[0]).join(".");
                
                experiences.unshift({
                    name: name,
                    subject: `${subject} | ${level}`,
                    avatarBg: cl.bg,
                    avatarColor: cl.c,
                    initials: initials,
                    tag: tag,
                    text: body,
                    likes: 0,
                    liked: false
                });
                
                expForm.style.display = "none";
                const successMsg = document.getElementById("successMsg");
                if (successMsg) successMsg.style.display = "block";
                
                renderExp(getFiltered());
                
                setTimeout(() => {
                    expForm.style.display = "block";
                    if (successMsg) successMsg.style.display = "none";
                    expForm.reset();
                    submitBtn.innerHTML = originalText;
                    submitBtn.disabled = false;
                }, 4000);
            } else {
                alert("❌ حدث خطأ: " + result.message);
                submitBtn.innerHTML = originalText;
                submitBtn.disabled = false;
            }
        } catch (error) {
            console.error("Error:", error);
            alert("❌ حدث خطأ في الاتصال بالخادم: " + error.message);
            submitBtn.innerHTML = originalText;
            submitBtn.disabled = false;
        }
    });
}

// ============================================
// QUIZ FUNCTIONS
// ============================================
let currentQ = 0;
const answers = new Array(8).fill(null);
const totalQ = 8;

function selectOpt(el, qIdx, score) {
    const qs = el.closest(".quiz-question").querySelectorAll(".quiz-option");
    qs.forEach(o => o.classList.remove("selected"));
    el.classList.add("selected");
    el.querySelector(".opt-dot").innerHTML = "✓";
    answers[qIdx] = score;
}

function changeQ(dir) {
    const questions = document.querySelectorAll(".quiz-question");
    if (dir === 1 && answers[currentQ] === null) {
        questions[currentQ].style.animation = "shake 0.3s";
        setTimeout(() => questions[currentQ].style.animation = "", 300);
        return;
    }
    questions[currentQ].classList.remove("active");
    currentQ += dir;
    if (currentQ >= totalQ) { showResult(); return; }
    questions[currentQ].classList.add("active");
    
    const prevBtn = document.getElementById("prevBtn");
    const nextBtn = document.getElementById("nextBtn");
    const quizCounter = document.getElementById("quizCounter");
    const quizProgress = document.getElementById("quizProgress");
    
    if (prevBtn) prevBtn.style.display = currentQ > 0 ? "inline-flex" : "none";
    if (nextBtn) nextBtn.textContent = currentQ === totalQ - 1 ? "عرض النتيجة" : "التالي ←";
    if (quizCounter) quizCounter.textContent = `السؤال ${currentQ + 1} من ${totalQ}`;
    if (quizProgress) quizProgress.style.width = `${((currentQ) / totalQ) * 100}%`;
}

function showResult() {
    const total = answers.reduce((s, v) => s + (v || 0), 0);
    const quizProgress = document.getElementById("quizProgress");
    const quizNav = document.getElementById("quizNav");
    const quizCounter = document.getElementById("quizCounter");
    const quizResult = document.getElementById("quizResult");
    const resultScore = document.getElementById("resultScore");
    const resultLevel = document.getElementById("resultLevel");
    const resultDesc = document.getElementById("resultDesc");
    
    if (quizProgress) quizProgress.style.width = "100%";
    if (quizNav) quizNav.style.display = "none";
    if (quizCounter) quizCounter.style.display = "none";
    
    document.querySelectorAll(".quiz-question").forEach(q => q.classList.remove("active"));
    if (quizResult) quizResult.style.display = "block";
    if (resultScore) resultScore.textContent = total;
    
    let level, desc, bg, color;
    if (total >= 20) {
        level = "🌟 ذكاء عاطفي عالٍ جداً";
        bg = "#e8f5ef";
        color = "#1a6b4a";
        desc = "تمتلك قدرات عاطفية استثنائية تؤهلك لبناء علاقات تربوية عميقة ومؤثرة. أنت نموذج في التعاطف وإدارة الانفعالات وتحفيز المتعلمين نحو التميز.";
    } else if (total >= 14) {
        level = "✅ ذكاء عاطفي جيد";
        bg = "#eef2ff";
        color = "#4f46e5";
        desc = "لديك أساس متين في الذكاء العاطفي مع وجود مجالات للتطوير. يمكنك تعزيز وعيك الذاتي وتطوير مهاراتك في التعاطف عبر التدريب المستمر.";
    } else if (total >= 8) {
        level = "⚡ ذكاء عاطفي متوسط";
        bg = "#fffbeb";
        color = "#d97706";
        desc = "توجد فرصة رائعة للنمو! يمكنك تطوير ذكائك العاطفي من خلال التدريب والتأمل والتعلم من التجارب. الوعي بالحاجة للتطوير هو الخطوة الأولى.";
    } else {
        level = "🌱 في بداية الطريق";
        bg = "#fff0f0";
        color = "#e53e3e";
        desc = "انطلاقتك نحو تطوير ذكاءك العاطفي تبدأ الآن. التكوين المستمر والتأمل في التجارب سيحقق تحولاً حقيقياً في ممارستك التربوية.";
    }
    
    if (resultLevel) {
        resultLevel.textContent = level;
        resultLevel.style.background = bg;
        resultLevel.style.color = color;
    }
    if (resultDesc) resultDesc.textContent = desc;
}

function resetQuiz() {
    currentQ = 0;
    answers.fill(null);
    
    const quizResult = document.getElementById("quizResult");
    const quizNav = document.getElementById("quizNav");
    const quizCounter = document.getElementById("quizCounter");
    const quizProgress = document.getElementById("quizProgress");
    const prevBtn = document.getElementById("prevBtn");
    const nextBtn = document.getElementById("nextBtn");
    
    if (quizResult) quizResult.style.display = "none";
    if (quizNav) quizNav.style.display = "flex";
    if (quizCounter) {
        quizCounter.style.display = "block";
        quizCounter.textContent = "السؤال 1 من 8";
    }
    if (quizProgress) quizProgress.style.width = "0%";
    if (prevBtn) prevBtn.style.display = "none";
    if (nextBtn) nextBtn.textContent = "التالي ←";
    
    document.querySelectorAll(".quiz-question").forEach((q, i) => {
        q.classList.toggle("active", i === 0);
        q.querySelectorAll(".quiz-option").forEach(o => {
            o.classList.remove("selected");
            const dot = o.querySelector(".opt-dot");
            if (dot) dot.innerHTML = "";
        });
    });
}

// ============================================
// COUNTERS ANIMATION
// ============================================
function animateCounter(id, target, suffix = "") {
    const el = document.getElementById(id);
    if (!el) return;
    let start = 0;
    const step = Math.ceil(target / 50);
    const timer = setInterval(() => {
        start = Math.min(start + step, target);
        el.textContent = start + suffix;
        if (start >= target) clearInterval(timer);
    }, 35);
}

setTimeout(() => {
    animateCounter("counter-exp", 48);
    animateCounter("counter-teach", 31);
    animateCounter("counter-reg", 7);
}, 600);

// ============================================
// FADE UP OBSERVER
// ============================================
function observeFadeUp() {
    const obs = new IntersectionObserver(entries => {
        entries.forEach(e => {
            if (e.isIntersecting) {
                e.target.classList.add("visible");
                obs.unobserve(e.target);
            }
        });
    }, { threshold: 0.1 });
    document.querySelectorAll(".fade-up:not(.visible)").forEach(el => obs.observe(el));
}
observeFadeUp();

// ============================================
// SMOOTH SCROLL
// ============================================
document.querySelectorAll('a[href^="#"]').forEach(a => {
    a.addEventListener("click", e => {
        e.preventDefault();
        const target = document.querySelector(a.getAttribute("href"));
        if (target) target.scrollIntoView({ behavior: "smooth", block: "start" });
    });
});

// ============================================
// NAVBAR AUTHENTICATION
// ============================================
function updateNavbar() {
    const authArea = document.getElementById("authArea");
    if (!authArea) return;
    
    fetch('get_session.php')
        .then(response => response.json())
        .then(data => {
            if (data.loggedIn) {
                authArea.innerHTML = `
                    <div style="display:flex;align-items:center;gap:10px;cursor:pointer" onclick="goProfile()">
                        <img src="${data.photo || 'default.png'}" style="width:35px;height:35px;border-radius:50%;object-fit:cover">
                        <span style="color:white">${data.name}</span>
                    </div>
                    <button onclick="logout()" class="btn-logout" style="background:none;border:none;color:#fff;font-weight:500;cursor:pointer;">خروج</button>
                `;
            } else {
                authArea.innerHTML = `<a href="login.php" class="btn-login" style="color:#fff;text-decoration:none;background:#2d9166;padding:8px 16px;border-radius:8px;">تسجيل الدخول</a>`;
            }
        })
        .catch(error => {
            console.error("Error fetching session:", error);
            authArea.innerHTML = `<a href="login.php" class="btn-login" style="color:#fff;text-decoration:none;background:#2d9166;padding:8px 16px;border-radius:8px;">تسجيل الدخول</a>`;
        });
}

function goProfile() {
    window.location.href = "profile.php";
}

function logout() {
    window.location.href = "logout.php";
}

// Initialize
updateNavbar();
</script>
</body>
</html>