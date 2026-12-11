<?php
date_default_timezone_set('Europe/Kyiv');

$submittedTime = null;
$savedFileName = null;
$errorMessage = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['respondent_name'] ?? '');
    $email = trim($_POST['respondent_email'] ?? '');
    $q1 = trim($_POST['q1_variety'] ?? '');
    $q2 = trim($_POST['q2_hanami'] ?? '');
    $q3 = trim($_POST['q3_time'] ?? '');
    $q4 = trim($_POST['q4_comment'] ?? '');

    if ($name === '' || $email === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errorMessage = 'Будь ласка, введіть коректне ім\'я та електронну пошту.';
    } else {
        $surveyDir = __DIR__ . '/survey';
        if (!is_dir($surveyDir)) {
            mkdir($surveyDir, 0755, true);
        }

        $submittedTime = date('Y-m-d H:i:s');
        $fileTime = date('Y-m-d_H-i-s');
        $savedFileName = 'survey_' . $fileTime . '.txt';
        $fullPath = $surveyDir . '/' . $savedFileName;

        $content = "Дата і час заповнення: " . $submittedTime . PHP_EOL
                 . "Ім'я респондента: " . $name . PHP_EOL
                 . "Email респондента: " . $email . PHP_EOL
                 . "1. Який сорт сакури подобається найбільше: " . $q1 . PHP_EOL
                 . "2. Чи бачили цвітіння сакури наживо: " . $q2 . PHP_EOL
                 . "3. Який режим у «Весняному саду» сподобався найбільше: " . $q3 . PHP_EOL
                 . "4. Враження та побажання: " . $q4 . PHP_EOL;

        file_put_contents($fullPath, $content);
    }
}
?>
<!DOCTYPE html>
<html lang="uk">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Анкета опитування — Квітуча Сакура</title>
  <style>
    * { box-sizing: border-box; margin: 0; padding: 0; }
    body {
      background: #fff5f8;
      color: #4a152b;
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
      line-height: 1.65;
      padding-bottom: 50px;
    }
    header {
      background: linear-gradient(135deg, #ffe4ec 0%, #fbcfe8 55%, #f9a8d4 100%);
      text-align: center;
      padding: 40px 20px 28px;
      border-bottom: 2px solid #f472b6;
    }
    h1 { font-size: 2.3rem; color: #831843; margin-bottom: 8px; }
    .subtitle { color: #9d174d; font-size: 1.05rem; }
    main { max-width: 720px; margin: 28px auto 0; padding: 0 20px; }
    .survey-box {
      background: #ffffff;
      border: 1px solid #fbcfe8;
      border-radius: 14px;
      padding: 28px;
      box-shadow: 0 6px 20px rgba(157, 23, 77, 0.06);
    }
    .survey-box h2 {
      color: #be185d;
      margin-bottom: 18px;
      border-bottom: 2px solid #fce7f3;
      padding-bottom: 6px;
    }
    .field { margin-bottom: 16px; }
    label.q-title { display: block; font-weight: 600; color: #831843; margin-bottom: 6px; }
    input[type="text"], input[type="email"], select, textarea {
      width: 100%;
      padding: 10px 12px;
      border: 1px solid #f472b6;
      border-radius: 8px;
      background: #fff5f7;
      color: #4a152b;
      font-size: 1rem;
    }
    .options label { display: block; margin-bottom: 6px; cursor: pointer; }
    button[type="submit"] {
      background: #db2777;
      color: #ffffff;
      border: none;
      padding: 12px 20px;
      font-size: 1rem;
      font-weight: 600;
      border-radius: 8px;
      cursor: pointer;
      width: 100%;
    }
    button[type="submit"]:hover { background: #be185d; }
    .result-box {
      background: #fce7f3;
      border-left: 4px solid #db2777;
      padding: 14px 16px;
      border-radius: 8px;
      margin-bottom: 18px;
      color: #831843;
    }
    .error-box {
      background: #fee2e2;
      border-left: 4px solid #dc2626;
      padding: 14px 16px;
      border-radius: 8px;
      margin-bottom: 18px;
      color: #991b1b;
    }
  </style>
</head>
<body>
  <header>
    <h1>Анкета про цвітіння сакури та Ханамі</h1>
    <p class="subtitle">Опитування відвідувачів інформаційного порталу «Квітуча Сакура»</p>
  </header>

  <main>
    <div class="survey-box">
      <h2>Заповніть анкету</h2>

      <?php if ($errorMessage !== null): ?>
        <div class="error-box"><?= htmlspecialchars($errorMessage) ?></div>
      <?php elseif ($submittedTime !== null): ?>
        <div class="result-box">
          <strong>Дякуємо! Вашу відповідь збережено.</strong><br>
          Дата і час заповнення форми: <strong><?= htmlspecialchars($submittedTime) ?></strong><br>
          Файл у папці survey: <code><?= htmlspecialchars($savedFileName) ?></code>
        </div>
      <?php endif; ?>

      <form method="POST" action="survey.php">
        <div class="field">
          <label class="q-title" for="respondent_name">Ваше ім'я:</label>
          <input type="text" id="respondent_name" name="respondent_name" required>
        </div>

        <div class="field">
          <label class="q-title" for="respondent_email">Ваш Email:</label>
          <input type="email" id="respondent_email" name="respondent_email" required>
        </div>

        <div class="field">
          <label class="q-title" for="q1_variety">1. Який сорт сакури вам подобається найбільше?</label>
          <select id="q1_variety" name="q1_variety">
            <option value="Сомей Йосіно">Сомей Йосіно</option>
            <option value="Сідарезакура">Сідарезакура</option>
            <option value="Йозакура">Йозакура</option>
          </select>
        </div>

        <div class="field">
          <span class="q-title">2. Чи бачили ви цвітіння сакури наживо?</span>
          <div class="options">
            <label><input type="radio" name="q2_hanami" value="Так, щовесни" checked> Так, щовесни</label>
            <label><input type="radio" name="q2_hanami" value="Кілька разів"> Кілька разів</label>
            <label><input type="radio" name="q2_hanami" value="Ще ні, але мрію"> Ще ні, але мрію</label>
          </div>
        </div>

        <div class="field">
          <span class="q-title">3. Який інтерактивний елемент у «Весняному саду» вам сподобався найбільше?</span>
          <div class="options">
            <label><input type="radio" name="q3_time" value="Листопад пелюсток" checked> Листопад пелюсток</label>
            <label><input type="radio" name="q3_time" value="Весняний вітер"> Весняний вітер</label>
            <label><input type="radio" name="q3_time" value="Ліхтарик Йозакура та зміна неба"> Ліхтарик Йозакура та зміна неба</label>
          </div>
        </div>

        <div class="field">
          <label class="q-title" for="q4_comment">4. Ваші враження або коментар:</label>
          <textarea id="q4_comment" name="q4_comment" rows="3"></textarea>
        </div>

        <button type="submit">Надіслати відповідь</button>
      </form>
    </div>
  </main>
</body>
</html>