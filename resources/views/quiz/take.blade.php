<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $quiz->post->title }} | Classmate</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">

    <style>
        :root {
            --primary: #6366f1;
            --primary-dark: #4f46e5;
            --success: #10b981;
            --warning: #f59e0b;
            --danger: #ef4444;
        }

        * {
            font-family: 'Poppins', sans-serif;
            box-sizing: border-box;
        }

        body {
            background: #f0f4ff;
            min-height: 100vh;
            margin: 0;
        }

        /* Progress section */
        .progress-section {
            background: white;
            padding: 1.25rem 2rem;
            border-bottom: 1px solid #e2e8f0;
            position: sticky;
            top: 0;
            z-index: 100;
        }

        .progress {
            height: 8px;
            border-radius: 10px;
            background: #e2e8f0;
            overflow: hidden;
        }

        .progress-bar {
            background: linear-gradient(90deg, #10b981, #34d399);
            border-radius: 10px;
            transition: width 0.4s ease;
        }

        /* Timer */
        .quiz-timer {
            display: flex;
            align-items: center;
            gap: 0.5rem;
            font-weight: 600;
            padding: 0.5rem 1rem;
            border-radius: 10px;
            background: #f1f5f9;
        }

        .quiz-timer.warning {
            background: #fef3c7;
            color: #b45309;
        }

        .quiz-timer.danger {
            background: #fee2e2;
            color: #dc2626;
            animation: pulse-danger 1s infinite;
        }

        @keyframes pulse-danger {

            0%,
            100% {
                opacity: 1;
            }

            50% {
                opacity: 0.7;
            }
        }

        /* Question navigation */
        .question-nav {
            display: flex;
            gap: 8px;
            flex-wrap: wrap;
            justify-content: center;
            padding: 1rem 2rem;
            background: white;
            border-bottom: 1px solid #e2e8f0;
        }

        .nav-btn {
            width: 42px;
            height: 42px;
            border-radius: 12px;
            border: 2px solid #e2e8f0;
            background: white;
            color: #64748b;
            font-weight: 600;
            font-size: 0.95rem;
            cursor: pointer;
            transition: all 0.2s ease;
        }

        .nav-btn:hover {
            border-color: var(--primary);
            color: var(--primary);
        }

        .nav-btn.active {
            background: var(--primary);
            color: white;
            border-color: var(--primary);
            transform: scale(1.1);
        }

        .nav-btn.answered {
            background: var(--success);
            color: white;
            border-color: var(--success);
        }

        .nav-btn.answered.active {
            box-shadow: 0 0 0 3px rgba(16, 185, 129, 0.3);
        }

        /* Main content */
        .quiz-content {
            padding: 2rem;
            max-width: 1000px;
            margin: 0 auto;
        }

        /* Question card */
        .question-card {
            background: white;
            border-radius: 20px;
            padding: 2rem;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.08);
        }

        .question-header {
            display: flex;
            align-items: center;
            gap: 1rem;
            margin-bottom: 1.5rem;
            padding-bottom: 1rem;
            border-bottom: 2px solid #f1f5f9;
        }

        .question-badge {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 0.5rem 1.25rem;
            border-radius: 50px;
            font-weight: 600;
            font-size: 0.9rem;
        }

        .question-text {
            font-size: 1.2rem;
            font-weight: 500;
            color: #1e293b;
            margin-bottom: 1.5rem;
            line-height: 1.7;
        }

        .question-image {
            max-width: 100%;
            max-height: 250px;
            object-fit: contain;
            border-radius: 12px;
            margin-bottom: 1.5rem;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
        }

        @media (min-width: 768px) {
            .question-image {
                max-width: 400px;
            }
        }

        /* Answer options - 2 columns */
        .answers-container {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 12px;
        }

        @media (max-width: 768px) {
            .answers-container {
                grid-template-columns: 1fr;
            }
        }

        .answer-option {
            background: #f8fafc;
            border: 2px solid #e2e8f0;
            border-radius: 16px;
            padding: 1.25rem;
            cursor: pointer;
            transition: all 0.2s ease;
            display: flex;
            align-items: center;
            gap: 1rem;
            height: 100%;
        }

        .answer-option:hover {
            border-color: var(--primary);
            background: #f0f4ff;
        }

        .answer-option.selected {
            background: linear-gradient(135deg, rgba(99, 102, 241, 0.1) 0%, rgba(139, 92, 246, 0.1) 100%);
            border-color: var(--primary);
            border-width: 3px;
        }

        .answer-option.selected .answer-label {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
        }

        .answer-label {
            width: 48px;
            height: 48px;
            border-radius: 14px;
            background: #e2e8f0;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 700;
            font-size: 1.1rem;
            color: #64748b;
            flex-shrink: 0;
            transition: all 0.2s ease;
        }

        .answer-content {
            flex: 1;
        }

        .answer-text {
            font-weight: 500;
            color: #334155;
            font-size: 1rem;
        }

        .answer-image {
            max-width: 60px;
            border-radius: 10px;
            margin-top: 0.5rem;
        }

        /* Navigation buttons */
        .nav-buttons {
            display: flex;
            justify-content: space-between;
            margin-top: 2rem;
            padding-top: 1.5rem;
            border-top: 2px solid #f1f5f9;
        }

        .btn-nav {
            padding: 1rem 2rem;
            border-radius: 14px;
            font-weight: 600;
            border: none;
            cursor: pointer;
            transition: all 0.2s ease;
            display: flex;
            align-items: center;
            gap: 0.5rem;
            font-size: 1rem;
        }

        .btn-prev {
            background: #f1f5f9;
            color: #64748b;
        }

        .btn-prev:hover {
            background: #e2e8f0;
        }

        .btn-next {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
        }

        .btn-next:hover {
            box-shadow: 0 8px 25px rgba(99, 102, 241, 0.4);
            transform: translateY(-2px);
        }

        .btn-submit {
            background: linear-gradient(135deg, #10b981 0%, #34d399 100%);
            color: white;
        }

        .btn-submit:hover {
            box-shadow: 0 8px 25px rgba(16, 185, 129, 0.4);
            transform: translateY(-2px);
        }

        /* Custom Modal */
        .modal-overlay {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.5);
            backdrop-filter: blur(4px);
            display: none;
            align-items: center;
            justify-content: center;
            z-index: 1000;
        }

        .modal-overlay.show {
            display: flex;
        }

        .modal-box {
            background: white;
            border-radius: 24px;
            padding: 2.5rem;
            max-width: 420px;
            width: 90%;
            text-align: center;
            animation: scaleIn 0.3s ease;
        }

        @keyframes scaleIn {
            from {
                opacity: 0;
                transform: scale(0.9);
            }

            to {
                opacity: 1;
                transform: scale(1);
            }
        }

        .modal-icon {
            width: 80px;
            height: 80px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 1.5rem;
            font-size: 2.5rem;
        }

        .modal-icon.success {
            background: linear-gradient(135deg, #10b981 0%, #34d399 100%);
            color: white;
        }

        .modal-icon.warning {
            background: linear-gradient(135deg, #f59e0b 0%, #fbbf24 100%);
            color: white;
        }

        .modal-title {
            font-size: 1.5rem;
            font-weight: 700;
            color: #1e293b;
            margin-bottom: 0.75rem;
        }

        .modal-text {
            color: #64748b;
            margin-bottom: 2rem;
            line-height: 1.6;
        }

        .modal-buttons {
            display: flex;
            gap: 1rem;
            justify-content: center;
        }

        .modal-btn {
            padding: 0.875rem 2rem;
            border-radius: 12px;
            font-weight: 600;
            border: none;
            cursor: pointer;
            transition: all 0.2s ease;
        }

        .modal-btn-cancel {
            background: #f1f5f9;
            color: #64748b;
        }

        .modal-btn-cancel:hover {
            background: #e2e8f0;
        }

        .modal-btn-confirm {
            background: linear-gradient(135deg, #10b981 0%, #34d399 100%);
            color: white;
        }

        .modal-btn-confirm:hover {
            box-shadow: 0 8px 20px rgba(16, 185, 129, 0.4);
        }

        /* Responsive */
        @media (max-width: 768px) {
            .quiz-content {
                padding: 1rem;
            }

            .question-card {
                padding: 1.5rem;
            }

            .nav-btn {
                width: 36px;
                height: 36px;
                font-size: 0.85rem;
            }

            .btn-nav {
                padding: 0.875rem 1.25rem;
                font-size: 0.9rem;
            }
        }
    </style>
</head>

<body>
    <!-- Progress section -->
    <div class="progress-section">
        <div class="d-flex justify-content-between align-items-center mb-2">
            <span class="text-muted fw-medium">
                <span id="answered-count">{{ count($savedAnswers) }}</span> dari {{ $quiz->questions->count() }} soal
                terjawab
            </span>
            <div class="d-flex align-items-center gap-3">
                @if ($remainingTime)
                    <div class="quiz-timer" id="quiz-timer">
                        <i class="bi bi-clock"></i>
                        <span id="timer-display">--:--</span>
                    </div>
                @endif
                <span class="fw-bold text-primary"
                    id="progress-percent">{{ round((count($savedAnswers) / max(1, $quiz->questions->count())) * 100) }}%</span>
            </div>
        </div>
        <div class="progress">
            <div class="progress-bar" id="progress-bar"
                style="width: {{ (count($savedAnswers) / max(1, $quiz->questions->count())) * 100 }}%"></div>
        </div>
    </div>

    <!-- Question navigation -->
    <div class="question-nav" id="question-nav">
        @foreach ($quiz->questions as $index => $question)
            <button
                class="nav-btn {{ $index === 0 ? 'active' : '' }} {{ isset($savedAnswers[$question->id]) ? 'answered' : '' }}"
                data-index="{{ $index }}" onclick="goToQuestion({{ $index }})">
                {{ $index + 1 }}
            </button>
        @endforeach
    </div>

    <!-- Main content -->
    <div class="quiz-content">
        <form id="quiz-form" action="{{ route('quiz.submit', [$classroom, $post, $attempt]) }}" method="POST">
            @csrf

            @foreach ($quiz->questions as $index => $question)
                <div class="question-card" id="question-{{ $index }}"
                    style="{{ $index > 0 ? 'display: none;' : '' }}">
                    <div class="question-header">
                        <span class="question-badge">
                            <i class="bi bi-patch-question me-1"></i>
                            Soal {{ $index + 1 }} / {{ $quiz->questions->count() }}
                        </span>
                    </div>

                    <div class="question-text">{{ $question->question_text }}</div>

                    @if ($question->question_image)
                        <div class="d-flex justify-content-center">
                            <img src="{{ $question->question_image_url }}" class="question-image rounded"
                                alt="Gambar Soal">
                        </div>
                    @endif

                    <div class="answers-container">
                        @foreach ($question->answers as $aIndex => $answer)
                            @php
                                $labels = ['A', 'B', 'C', 'D', 'E', 'F', 'G', 'H'];
                                $isSelected =
                                    isset($savedAnswers[$question->id]) && $savedAnswers[$question->id] == $answer->id;
                            @endphp
                            <div class="answer-option {{ $isSelected ? 'selected' : '' }}"
                                data-question="{{ $question->id }}" data-answer="{{ $answer->id }}"
                                onclick="selectAnswer({{ $question->id }}, {{ $answer->id }}, {{ $index }})">

                                <input type="radio" name="answers[{{ $question->id }}]" value="{{ $answer->id }}"
                                    {{ $isSelected ? 'checked' : '' }} style="display: none;">

                                <div class="answer-label">{{ $labels[$aIndex] ?? $aIndex + 1 }}</div>

                                <div class="answer-content">
                                    @if ($answer->answer_text)
                                        <div class="answer-text">{{ $answer->answer_text }}</div>
                                    @endif
                                    @if ($answer->answer_image)
                                        <img src="{{ $answer->answer_image_url }}" class="answer-image"
                                            alt="Gambar Jawaban">
                                    @endif
                                </div>
                            </div>
                        @endforeach
                    </div>

                    <div class="nav-buttons">
                        @if ($index > 0)
                            <button type="button" class="btn-nav btn-prev"
                                onclick="goToQuestion({{ $index - 1 }})">
                                <i class="bi bi-arrow-left"></i> Sebelumnya
                            </button>
                        @else
                            <div></div>
                        @endif

                        @if ($index < $quiz->questions->count() - 1)
                            <button type="button" class="btn-nav btn-next"
                                onclick="goToQuestion({{ $index + 1 }})">
                                Selanjutnya <i class="bi bi-arrow-right"></i>
                            </button>
                        @else
                            <button type="button" class="btn-nav btn-submit" onclick="showSubmitModal()">
                                <i class="bi bi-check-circle"></i> Selesai & Kirim
                            </button>
                        @endif
                    </div>
                </div>
            @endforeach
        </form>
    </div>

    <!-- Submit Confirmation Modal -->
    <div class="modal-overlay" id="submit-modal">
        <div class="modal-box">
            <div class="modal-icon" id="modal-icon">
                <i class="bi" id="modal-icon-class"></i>
            </div>
            <h3 class="modal-title" id="modal-title"></h3>
            <p class="modal-text" id="modal-text"></p>
            <div class="modal-buttons">
                <button class="modal-btn modal-btn-cancel" onclick="hideSubmitModal()">Kembali</button>
                <button class="modal-btn modal-btn-confirm" onclick="submitQuiz()">
                    <i class="bi bi-check2 me-1"></i> Ya, Kirim
                </button>
            </div>
        </div>
    </div>

    <script>
        // Variables
        let currentQuestion = 0;
        const totalQuestions = {{ $quiz->questions->count() }};
        const attemptId = {{ $attempt->id }};
        const csrfToken = document.querySelector('meta[name="csrf-token"]').content;
        let answeredQuestions = new Set({!! json_encode(array_keys($savedAnswers)) !!}.map(String));

        // Prevent accidental leave
        function beforeUnloadHandler(e) {
            if (answeredQuestions.size < totalQuestions) {
                e.preventDefault();
                e.returnValue = '';
            }
        }
        window.addEventListener('beforeunload', beforeUnloadHandler);

        // Timer countdown
        @if ($remainingTime)
            let remainingSeconds = {{ (int) $remainingTime }};
            const timerDisplay = document.getElementById('timer-display');
            const timerContainer = document.getElementById('quiz-timer');
            const autoSubmitUrl = "{{ route('quiz.auto-submit', ['attempt' => $attempt->id]) }}";

            function formatTime(seconds) {
                const hrs = Math.floor(seconds / 3600);
                const mins = Math.floor((seconds % 3600) / 60);
                const secs = seconds % 60;

                if (hrs > 0) {
                    return `${hrs}:${String(mins).padStart(2, '0')}:${String(secs).padStart(2, '0')}`;
                }
                return `${String(mins).padStart(2, '0')}:${String(secs).padStart(2, '0')}`;
            }

            function updateTimer() {
                timerDisplay.textContent = formatTime(remainingSeconds);

                // Update timer styling based on remaining time
                timerContainer.classList.remove('warning', 'danger');
                if (remainingSeconds <= 60) {
                    timerContainer.classList.add('danger');
                } else if (remainingSeconds <= 300) {
                    timerContainer.classList.add('warning');
                }

                if (remainingSeconds <= 0) {
                    // Auto submit when time runs out
                    window.removeEventListener('beforeunload', beforeUnloadHandler);
                    alert('Waktu habis! Kuis akan di-submit otomatis.');

                    fetch(autoSubmitUrl, {
                        method: 'POST',
                        headers: {
                            'X-CSRF-TOKEN': csrfToken,
                            'Content-Type': 'application/json',
                        }
                    }).then(() => {
                        document.getElementById('quiz-form').submit();
                    }).catch(() => {
                        document.getElementById('quiz-form').submit();
                    });
                    return;
                }

                remainingSeconds--;
                setTimeout(updateTimer, 1000);
            }

            updateTimer();
        @endif

        // Navigate to question
        function goToQuestion(index) {
            if (index < 0 || index >= totalQuestions) return;

            document.getElementById(`question-${currentQuestion}`).style.display = 'none';
            document.querySelectorAll('.nav-btn')[currentQuestion].classList.remove('active');

            document.getElementById(`question-${index}`).style.display = 'block';
            document.querySelectorAll('.nav-btn')[index].classList.add('active');

            currentQuestion = index;
            window.scrollTo({
                top: 0,
                behavior: 'smooth'
            });
        }

        // Select answer
        function selectAnswer(questionId, answerId, questionIndex) {
            const options = document.querySelectorAll(`[data-question="${questionId}"]`);
            options.forEach(opt => opt.classList.remove('selected'));

            const selected = document.querySelector(`[data-question="${questionId}"][data-answer="${answerId}"]`);
            selected.classList.add('selected');
            selected.querySelector('input[type="radio"]').checked = true;

            document.querySelectorAll('.nav-btn')[questionIndex].classList.add('answered');

            answeredQuestions.add(questionId.toString());
            updateProgress();
            saveAnswer(questionId, answerId);
        }

        // Save answer to server
        async function saveAnswer(questionId, answerId) {
            try {
                await fetch(`/quiz/attempt/${attemptId}/save`, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': csrfToken,
                    },
                    body: JSON.stringify({
                        question_id: questionId,
                        answer_id: answerId
                    })
                });
            } catch (error) {
                console.error('Error saving answer:', error);
            }
        }

        function updateProgress() {
            const count = answeredQuestions.size;
            const percent = Math.round((count / totalQuestions) * 100);

            document.getElementById('answered-count').textContent = count;
            document.getElementById('progress-percent').textContent = percent + '%';
            document.getElementById('progress-bar').style.width = percent + '%';
        }

        // Modal functions
        function showSubmitModal() {
            const unanswered = totalQuestions - answeredQuestions.size;
            const modal = document.getElementById('submit-modal');
            const icon = document.getElementById('modal-icon');
            const iconClass = document.getElementById('modal-icon-class');
            const title = document.getElementById('modal-title');
            const text = document.getElementById('modal-text');

            if (unanswered > 0) {
                icon.className = 'modal-icon warning';
                iconClass.className = 'bi bi-exclamation-triangle';
                title.textContent = 'Ada soal belum dijawab!';
                text.textContent =
                    `Kamu masih memiliki ${unanswered} soal yang belum dijawab. Soal yang tidak dijawab akan dianggap salah.`;
            } else {
                icon.className = 'modal-icon success';
                iconClass.className = 'bi bi-check-lg';
                title.textContent = 'Selesaikan Kuis?';
                text.textContent = 'Semua soal sudah dijawab! Klik "Ya, Kirim" untuk menyelesaikan kuis.';
            }

            modal.classList.add('show');
        }

        function hideSubmitModal() {
            document.getElementById('submit-modal').classList.remove('show');
        }

        function submitQuiz() {
            window.removeEventListener('beforeunload', beforeUnloadHandler);
            document.getElementById('quiz-form').submit();
        }

        // Handle online/offline
        window.addEventListener('online', () => {
            document.querySelectorAll('.answer-option.selected').forEach(opt => {
                saveAnswer(opt.dataset.question, opt.dataset.answer);
            });
        });

        document.addEventListener('visibilitychange', () => {
            if (document.hidden) {
                document.querySelectorAll('.answer-option.selected').forEach(opt => {
                    saveAnswer(opt.dataset.question, opt.dataset.answer);
                });
            }
        });
    </script>
</body>

</html>
