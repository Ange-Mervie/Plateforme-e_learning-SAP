<?php
require_once __DIR__ . '/../config/app.php';
require_once __DIR__ . '/../includes/data.php';

$lang = current_lang();
$isEn = $lang === 'en';
$track = isset($_GET['track']) && $_GET['track'] === 'odoo' ? 'odoo' : 'sap';
$moduleSlug = trim((string) ($_GET['module'] ?? ''));
$exam = $moduleSlug !== '' ? elevate_exam_for_slug($moduleSlug) : null;
if ($exam) {
    $track = (string) $exam['track'];
}
$banks = elevate_evaluation_banks();
$questions = $exam && isset($banks[$exam['slug']]) ? $banks[$exam['slug']] : [];
$invalidModule = $moduleSlug !== '' && !$exam;

$pageTitle = $exam
    ? (($isEn ? $exam['titleEn'] : $exam['title']) . ' · ' . ($isEn ? 'Mock exam' : 'Examen blanc'))
    : ($isEn ? 'Free mock exams' : 'Examens blancs gratuits');
$pageDescription = $isEn
    ? 'Free SAP and Odoo mock exams with immediate correction and explanations.'
    : 'Examens blancs SAP et Odoo gratuits avec correction immédiate et explications.';
require_once __DIR__ . '/../includes/header.php';

$submitted = $_SERVER['REQUEST_METHOD'] === 'POST' && $exam && $questions;
$csrfError = false;
$answers = [];
$score = 0;
if ($submitted) {
    $token = (string) ($_POST['csrf_token'] ?? '');
    if (!verify_csrf($token)) {
        $submitted = false;
        $csrfError = true;
    } else {
        $answers = isset($_POST['answers']) && is_array($_POST['answers']) ? $_POST['answers'] : [];
        foreach ($questions as $index => $question) {
            if (isset($answers[$index]) && (int) $answers[$index] === (int) $question['correct']) {
                $score++;
            }
        }
    }
}
$percentage = $questions ? (int) round(($score / count($questions)) * 100) : 0;
$examUrl = $exam ? '/evaluation?module=' . urlencode($exam['slug']) . '&track=' . urlencode($exam['track']) : '/evaluation';
?>
<section class="page-hero page-hero-evaluation">
    <div class="container">
        <nav class="breadcrumb-light" aria-label="Breadcrumb">
            <a href="/"><?php echo h($nav['home']); ?></a>
            <span>/</span>
            <a href="/certifications?track=<?php echo h($track); ?>"><?php echo h($nav['certifications']); ?></a>
            <span>/</span>
            <span><?php echo $isEn ? 'Mock exams' : 'Examens blancs'; ?></span>
        </nav>
        <span class="eyebrow eyebrow-light"><?php echo $isEn ? 'Free practice · No account' : 'Entraînement gratuit · Sans compte'; ?></span>
        <h1><?php echo $exam ? h($isEn ? $exam['titleEn'] : $exam['title']) : ($isEn ? 'Choose a mock exam' : 'Choisissez un examen blanc'); ?></h1>
        <p><?php echo $isEn
            ? 'Practice questions are corrected immediately. They are not official certification exams.'
            : 'Les questions d’entraînement sont corrigées immédiatement. Il ne s’agit pas d’examens de certification officiels.'; ?></p>
    </div>
</section>

<section class="section">
    <div class="container">
        <?php if ($invalidModule): ?>
        <div class="alert alert-warning" role="alert"><?php echo $isEn ? 'This mock exam does not exist.' : 'Cet examen blanc n’existe pas.'; ?></div>
        <?php endif; ?>
        <?php if ($csrfError): ?>
        <div class="alert alert-danger" role="alert"><?php echo $isEn ? 'Your session expired. Please try again.' : 'Votre session a expiré. Veuillez réessayer.'; ?></div>
        <?php endif; ?>

        <?php if (!$exam): ?>
        <div class="section-heading">
            <span class="eyebrow"><?php echo h(elevate_track_label($track, $lang)); ?></span>
            <h2><?php echo $isEn ? 'Available mock exams' : 'Examens blancs disponibles'; ?></h2>
        </div>
        <div class="row g-4">
            <?php foreach (elevate_exams() as $item): ?>
            <?php if ($item['track'] !== $track) { continue; } ?>
            <div class="col-md-6 col-xl-4">
                <article class="exam-card">
                    <span class="exam-module"><?php echo h($item['module']); ?></span>
                    <h3><?php echo h($isEn ? $item['titleEn'] : $item['title']); ?></h3>
                    <div class="exam-meta">
                        <span><?php echo h((string) $item['questionCount']); ?> <?php echo $isEn ? 'questions' : 'questions'; ?></span>
                        <span><?php echo h((string) $item['minutes']); ?> min</span>
                    </div>
                    <a href="/evaluation?module=<?php echo urlencode($item['slug']); ?>&track=<?php echo h($item['track']); ?>" class="text-link"><?php echo $isEn ? 'Start' : 'Commencer'; ?> →</a>
                </article>
            </div>
            <?php endforeach; ?>
        </div>

        <?php elseif ($submitted): ?>
        <div class="result-card <?php echo $percentage >= 60 ? 'result-pass' : 'result-review'; ?>">
            <span class="result-score"><?php echo h((string) $score); ?>/<?php echo h((string) count($questions)); ?></span>
            <div>
                <h2><?php echo $percentage >= 60 ? ($isEn ? 'Good practice result' : 'Bon résultat d’entraînement') : ($isEn ? 'Keep reviewing' : 'À retravailler'); ?></h2>
                <p><?php echo h((string) $percentage); ?>% <?php echo $isEn ? 'correct. Read the explanations below and review the related course.' : 'de réponses correctes. Lisez les explications ci-dessous et révisez la formation associée.'; ?></p>
            </div>
        </div>
        <div class="quiz-review">
            <?php foreach ($questions as $index => $question): ?>
            <?php
            $selected = isset($answers[$index]) ? (int) $answers[$index] : -1;
            $correct = (int) $question['correct'];
            $options = $isEn ? ($question['optionsEn'] ?? $question['options']) : $question['options'];
            ?>
            <article class="review-card">
                <div class="review-heading">
                    <span><?php echo h((string) ($index + 1)); ?></span>
                    <h3><?php echo h($isEn ? ($question['qEn'] ?? $question['q']) : $question['q']); ?></h3>
                    <span class="review-status <?php echo $selected === $correct ? 'is-correct' : 'is-wrong'; ?>">
                        <?php echo $selected === $correct ? ($isEn ? 'Correct' : 'Correct') : ($isEn ? 'Incorrect' : 'Incorrect'); ?>
                    </span>
                </div>
                <ul class="review-options">
                    <?php foreach ($options as $optionIndex => $option): ?>
                    <li class="<?php echo $optionIndex === $correct ? 'correct-answer' : ($optionIndex === $selected ? 'wrong-answer' : ''); ?>">
                        <?php echo h($option); ?>
                        <?php if ($optionIndex === $correct): ?><strong><?php echo $isEn ? 'Correct answer' : 'Bonne réponse'; ?></strong><?php endif; ?>
                    </li>
                    <?php endforeach; ?>
                </ul>
                <p class="review-explanation"><strong><?php echo $isEn ? 'Explanation:' : 'Explication :'; ?></strong> <?php echo h($isEn ? ($question['explanationEn'] ?? $question['explanation']) : $question['explanation']); ?></p>
            </article>
            <?php endforeach; ?>
        </div>
        <div class="d-flex flex-wrap gap-2 mt-4">
            <a href="<?php echo h($examUrl); ?>" class="btn btn-elevate"><?php echo $isEn ? 'Retake the exam' : 'Recommencer l’examen'; ?></a>
            <?php $examCourse = elevate_course($exam['slug']); ?>
            <?php if ($examCourse): ?>
            <a href="/formation/<?php echo h($examCourse['slug']); ?>" class="btn btn-elevate-outline"><?php echo $isEn ? 'Review the course' : 'Revoir la formation'; ?></a>
            <?php endif; ?>
            <a href="/certifications?track=<?php echo h($exam['track']); ?>" class="btn btn-elevate-outline"><?php echo $isEn ? 'Back to certifications' : 'Retour aux certifications'; ?></a>
        </div>

        <?php else: ?>
        <div class="quiz-layout">
            <aside class="quiz-sidebar">
                <h2><?php echo h($exam['module']); ?></h2>
                <p><?php echo $isEn
                    ? 'Answer every question, then submit to see your score and explanations.'
                    : 'Répondez à toutes les questions, puis validez pour voir votre score et les explications.'; ?></p>
                <dl>
                    <div><dt><?php echo $isEn ? 'Questions' : 'Questions'; ?></dt><dd><?php echo h((string) count($questions)); ?></dd></div>
                    <div><dt><?php echo $isEn ? 'Suggested time' : 'Temps conseillé'; ?></dt><dd><?php echo h((string) $exam['minutes']); ?> min</dd></div>
                    <div><dt><?php echo $isEn ? 'Account' : 'Compte'; ?></dt><dd><?php echo $isEn ? 'Not required' : 'Non requis'; ?></dd></div>
                </dl>
                <div class="quiz-timer" data-quiz-timer data-minutes="<?php echo h((string) $exam['minutes']); ?>">
                    <span><?php echo $isEn ? 'Time' : 'Temps'; ?></span>
                    <strong data-timer-display><?php echo h((string) $exam['minutes']); ?>:00</strong>
                </div>
            </aside>
            <form method="post" action="<?php echo h($examUrl); ?>" class="quiz-form" data-evaluation-form>
                <?php echo csrf_field(); ?>
                <?php foreach ($questions as $index => $question): ?>
                <?php $options = $isEn ? ($question['optionsEn'] ?? $question['options']) : $question['options']; ?>
                <fieldset class="quiz-question">
                    <legend><span><?php echo h((string) ($index + 1)); ?></span><?php echo h($isEn ? ($question['qEn'] ?? $question['q']) : $question['q']); ?></legend>
                    <?php foreach ($options as $optionIndex => $option): ?>
                    <label class="quiz-option">
                        <input type="radio" name="answers[<?php echo h((string) $index); ?>]" value="<?php echo h((string) $optionIndex); ?>" required>
                        <span><?php echo h($option); ?></span>
                    </label>
                    <?php endforeach; ?>
                </fieldset>
                <?php endforeach; ?>
                <button type="submit" class="btn btn-elevate btn-lg"><?php echo $isEn ? 'Submit my answers' : 'Valider mes réponses'; ?></button>
            </form>
        </div>
        <?php endif; ?>
    </div>
</section>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
