@extends('layoute')

@section('content1')

<div class="page-inner mt-8">
    <br><br>
<div class="exam-modern-container">
    <!-- Exam Header with Gradient -->
    <div class="exam-header-glass">
        <div class="container-fluid">
            <div class="row align-items-center">
                <div class="col-lg-8">
                    <div class="d-flex align-items-center mb-3">
                        <div class="exam-icon">
                            <i class="fas fa-file-alt"></i>
                        </div>
                        <div class="ms-3">
                            <h1 class="exam-title mb-1">{{ $exam->title }}</h1>
                            <div class="exam-meta">
                                <span class="meta-item">
                                    <i class="fas fa-question-circle me-1"></i>
                                    {{ count($questions) }} Questions
                                </span>
                                <span class="meta-divider">•</span>
                                <span class="meta-item">
                                    <i class="fas fa-star me-1"></i>
                                    {{ $exam->total_marks }} Marks
                                </span>
                                <span class="meta-divider">•</span>
                                <span class="meta-item">
                                    <i class="fas fa-check-circle me-1"></i>
                                    Pass: {{ $exam->pass_marks }}
                                </span>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4">
                    <div class="time-card">
                        <div class="time-card-header">
                            <i class="fas fa-clock me-2"></i>
                            <span>Time Remaining</span>
                        </div>
                        <div class="time-card-body">
                            <div class="time-display" id="timer">{{ $exam->duration_minutes }}:00</div>
                            <div class="time-progress">
                                <div class="progress-bar-time" id="timeProgress"></div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Main Content Area -->
    <div class="container-fluid exam-content-wrapper">
        <div class="row">
            <!-- Left Sidebar - Question Navigation -->
            <div class="col-lg-3 col-xl-2">
                <div class="sidebar-card">
                    <div class="sidebar-header">
                        <h6><i class="fas fa-list-ol me-2"></i>Questions</h6>
                        <div class="progress-info">
                            <span id="answered-count">0</span>/{{ count($questions) }}
                        </div>
                    </div>

                    <div class="question-grid" id="questionGrid">
                        @foreach($questions as $index => $question)
                        <a href="#question-{{ $question->id }}"
                           class="question-btn"
                           data-question-id="{{ $question->id }}"
                           data-index="{{ $index }}">
                            <span class="question-number">{{ $index + 1 }}</span>
                            <span class="question-status">
                                <i class="fas fa-circle status-dot"></i>
                            </span>
                        </a>
                        @endforeach
                    </div>

                    <div class="sidebar-stats">
                        <div class="stat-item">
                            <div class="stat-value" id="correct-count">0</div>
                            <div class="stat-label">Correct</div>
                        </div>
                        <div class="stat-item">
                            <div class="stat-value" id="incorrect-count">0</div>
                            <div class="stat-label">Incorrect</div>
                        </div>
                        <div class="stat-item">
                            <div class="stat-value" id="unanswered-count">{{ count($questions) }}</div>
                            <div class="stat-label">Unanswered</div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Main Content - Questions -->
            <div class="col-lg-9 col-xl-10">
                <form action="{{ route('student.exams.submit', $exam->id) }}" method="POST" id="examForm">
                    @csrf
                    <input type="hidden" name="time_taken" id="time_taken" value="0">

                    @foreach($questions as $index => $question)
                    <div class="question-modern-card" id="question-{{ $question->id }}">
                        <div class="question-header">
                            <div class="question-meta">
                                <span class="question-index">Question {{ $index + 1 }}</span>
                                <span class="question-total">/ {{ count($questions) }}</span>
                            </div>
                            <div class="question-points">
                                <span class="points-badge">1 point</span>
                            </div>
                        </div>

                        <div class="question-body">
                            <div class="question-text-container">
                                <p class="question-text">{{ $question->question }}</p>
                            </div>

                            <div class="options-grid">
                                @foreach(['a','b','c','d'] as $option)
                                <div class="option-modern">
                                    <input type="radio"
                                           name="answers[{{ $question->id }}]"
                                           value="{{ $option }}"
                                           id="q{{ $question->id }}_{{ $option }}"
                                           class="option-input"
                                           data-correct="{{ $question->correct_option }}"
                                           data-question-id="{{ $question->id }}">

                                    <label for="q{{ $question->id }}_{{ $option }}" class="option-label-modern">
                                        <div class="option-content">
                                            <div class="option-letter-container">
                                                <span class="option-letter">{{ strtoupper($option) }}</span>
                                            </div>
                                            <div class="option-text-wrapper">
                                                <span class="option-text">{{ $question['option_' . $option] }}</span>
                                            </div>
                                            <div class="option-feedback">
                                                <i class="fas fa-check correct-icon"></i>
                                                <i class="fas fa-times wrong-icon"></i>
                                            </div>
                                        </div>
                                    </label>
                                </div>
                                @endforeach
                            </div>

                            <!-- Result Panel -->
                            <div class="result-panel">
                                <div class="result-correct">
                                    <div class="result-icon success">
                                        <i class="fas fa-check"></i>
                                    </div>
                                    <div class="result-content">
                                        <h6>Correct Answer!</h6>
                                        <p>Well done! You selected the right option.</p>
                                    </div>
                                </div>
                                <div class="result-incorrect">
                                    <div class="result-icon error">
                                        <i class="fas fa-times"></i>
                                    </div>
                                    <div class="result-content">
                                        <h6>Incorrect Answer</h6>
                                        <p>The correct answer is:
                                            <span class="correct-answer">{{ strtoupper($question->correct_option) }}</span>
                                        </p>
                                        <div class="explanation">
                                            {{ $question->explanation ?? 'Review this concept for better understanding.' }}
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Navigation between questions -->
                        <div class="question-navigation">
                            @if($index > 0)
                            <a href="#question-{{ $questions[$index-1]->id }}" class="nav-btn prev-btn">
                                <i class="fas fa-chevron-left me-2"></i>Previous
                            </a>
                            @endif

                            @if($index < count($questions) - 1)
                            <a href="#question-{{ $questions[$index+1]->id }}" class="nav-btn next-btn">
                                Next <i class="fas fa-chevron-right ms-2"></i>
                            </a>
                            @else
                            <button type="button" class="nav-btn review-btn" id="reviewExamBtn">
                                <i class="fas fa-search me-2"></i>Review Exam
                            </button>
                            @endif
                        </div>
                    </div>
                    @endforeach
                </form>
            </div>
        </div>
    </div>

    <!-- Fixed Submit Panel -->
    <div class="submit-panel">
        <div class="container-fluid">
            <div class="row align-items-center">
                <div class="col-md-6">
                    <div class="progress-summary">
                        <div class="progress-container-modern">
                            <div class="progress-fill" id="progressFill"></div>
                        </div>
                        <div class="progress-text">
                            <span id="progressPercentage">0%</span> Complete
                        </div>
                    </div>
                </div>
                <div class="col-md-6 text-end">
                    <button type="button" class="btn-submit-exam" id="submitExamBtn">
                        <i class="fas fa-paper-plane me-2"></i>
                        Submit Exam
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Review Modal -->
<div class="modal fade" id="reviewModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">
                    <i class="fas fa-search me-2"></i>Exam Review
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="review-summary">
                    <div class="row">
                        <div class="col-md-3">
                            <div class="summary-card correct">
                                <div class="summary-value" id="modal-correct">0</div>
                                <div class="summary-label">Correct</div>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="summary-card incorrect">
                                <div class="summary-value" id="modal-incorrect">0</div>
                                <div class="summary-label">Incorrect</div>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="summary-card unanswered">
                                <div class="summary-value" id="modal-unanswered">{{ count($questions) }}</div>
                                <div class="summary-label">Unanswered</div>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="summary-card score">
                                <div class="summary-value" id="modal-score">0</div>
                                <div class="summary-label">Score</div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="review-questions">
                    <h6 class="mb-3">Question Status</h6>
                    <div class="status-grid">
                        @foreach($questions as $index => $question)
                        <div class="status-item" data-question-id="{{ $question->id }}">
                            <div class="status-number">{{ $index + 1 }}</div>
                            <div class="status-indicator">
                                <span class="status-text">Not Attempted</span>
                            </div>
                        </div>
                        @endforeach
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                    Continue Exam
                </button>
                <button type="button" class="btn btn-primary" id="finalSubmitBtn">
                    Submit Final Answers
                </button>
            </div>
        </div>
    </div>
</div>
</div>
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Exam state
    const examState = {
        totalQuestions: {{ count($questions) }},
        answered: 0,
        correct: 0,
        incorrect: 0,
        timeRemaining: {{ $exam->duration_minutes }} * 60,
        examSubmitted: false,
        answers: {}
    };

    // Timer functionality
    const timerElement = document.getElementById('timer');
    const timeProgress = document.getElementById('timeProgress');
    const totalTime = {{ $exam->duration_minutes }} * 60;

    const timerInterval = setInterval(updateTimer, 1000);

    function updateTimer() {
        if (examState.timeRemaining <= 0 || examState.examSubmitted) {
            clearInterval(timerInterval);
            if (examState.timeRemaining <= 0) {
                autoSubmitExam();
            }
            return;
        }

        examState.timeRemaining--;
        document.getElementById('time_taken').value = totalTime - examState.timeRemaining;

        const minutes = Math.floor(examState.timeRemaining / 60);
        const seconds = examState.timeRemaining % 60;
        timerElement.textContent = `${minutes.toString().padStart(2, '0')}:${seconds.toString().padStart(2, '0')}`;

        // Update progress bar
        const progressPercent = ((totalTime - examState.timeRemaining) / totalTime) * 100;
        timeProgress.style.width = `${progressPercent}%`;

        // Color warnings
        if (examState.timeRemaining < 300) {
            timerElement.classList.add('text-danger');
            timeProgress.style.background = 'linear-gradient(90deg, #ef4444, #dc2626)';
        } else if (examState.timeRemaining < 600) {
            timerElement.classList.add('text-warning');
            timeProgress.style.background = 'linear-gradient(90deg, #f59e0b, #d97706)';
        }
    }

    // Question navigation
    document.querySelectorAll('.question-btn').forEach(btn => {
        btn.addEventListener('click', function(e) {
            e.preventDefault();
            const questionId = this.dataset.questionId;
            document.getElementById(`question-${questionId}`).scrollIntoView({
                behavior: 'smooth',
                block: 'start'
            });
        });
    });

    // Option selection
    document.querySelectorAll('.option-input').forEach(radio => {
        radio.addEventListener('change', function() {
            const questionId = this.dataset.questionId;
            const selectedValue = this.value;
            const correctValue = this.dataset.correct;
            const isCorrect = selectedValue.toLowerCase() === correctValue.toLowerCase();

            // Update exam state
            if (!examState.answers[questionId]) {
                examState.answered++;
                examState.answers[questionId] = {
                    selected: selectedValue,
                    correct: isCorrect,
                    timestamp: new Date().toISOString()
                };

                if (isCorrect) {
                    examState.correct++;
                } else {
                    examState.incorrect++;
                }

                updateUI();
            }

            // Update question UI
            updateQuestionUI(questionId, selectedValue, isCorrect);
        });
    });

    function updateQuestionUI(questionId, selectedValue, isCorrect) {
        const questionCard = document.getElementById(`question-${questionId}`);
        const resultPanel = questionCard.querySelector('.result-panel');

        // Update option styling
        questionCard.querySelectorAll('.option-label-modern').forEach(label => {
            label.classList.remove('selected', 'correct-option', 'incorrect-option');
        });

        const selectedLabel = questionCard.querySelector(`label[for="q${questionId}_${selectedValue}"]`);
        selectedLabel.classList.add('selected');

        // Show result panel
        resultPanel.style.display = 'block';

        if (isCorrect) {
            resultPanel.querySelector('.result-correct').style.display = 'flex';
            resultPanel.querySelector('.result-incorrect').style.display = 'none';
            selectedLabel.classList.add('correct-option');
        } else {
            resultPanel.querySelector('.result-correct').style.display = 'none';
            resultPanel.querySelector('.result-incorrect').style.display = 'flex';
            selectedLabel.classList.add('incorrect-option');

            // Highlight correct answer
            const correctOption = questionCard.querySelector(`input[data-correct="${selectedLabel.querySelector('input').dataset.correct}"]`);
            if (correctOption) {
                correctOption.nextElementSibling.classList.add('correct-option');
            }
        }

        // Update question navigation button
        const questionBtn = document.querySelector(`.question-btn[data-question-id="${questionId}"]`);
        if (questionBtn) {
            questionBtn.classList.remove('unanswered', 'correct', 'incorrect');
            questionBtn.classList.add(isCorrect ? 'correct' : 'incorrect');

            const statusDot = questionBtn.querySelector('.status-dot');
            statusDot.style.color = isCorrect ? '#10b981' : '#ef4444';
        }

        // Update status item in review modal
        updateReviewStatus(questionId, isCorrect ? 'correct' : 'incorrect');
    }

    function updateUI() {
        // Update counters
        document.getElementById('answered-count').textContent = examState.answered;
        document.getElementById('correct-count').textContent = examState.correct;
        document.getElementById('incorrect-count').textContent = examState.incorrect;
        document.getElementById('unanswered-count').textContent = examState.totalQuestions - examState.answered;

        // Update progress
        const progressPercent = (examState.answered / examState.totalQuestions) * 100;
        const progressFill = document.getElementById('progressFill');
        progressFill.style.width = `${progressPercent}%`;

        document.getElementById('progressPercentage').textContent = `${Math.round(progressPercent)}%`;

        // Update progress bar color
        if (progressPercent >= 75) {
            progressFill.style.background = 'linear-gradient(90deg, #10b981, #059669)';
        } else if (progressPercent >= 50) {
            progressFill.style.background = 'linear-gradient(90deg, #f59e0b, #d97706)';
        } else {
            progressFill.style.background = 'linear-gradient(90deg, #3b82f6, #2563eb)';
        }
    }

    function updateReviewStatus(questionId, status) {
        const statusItem = document.querySelector(`.status-item[data-question-id="${questionId}"]`);
        if (statusItem) {
            const indicator = statusItem.querySelector('.status-indicator');
            const statusText = statusItem.querySelector('.status-text');

            statusItem.className = `status-item ${status}`;
            indicator.className = `status-indicator ${status}`;
            statusText.textContent = status.charAt(0).toUpperCase() + status.slice(1);
        }
    }

    // Review exam modal
    const reviewExamBtn = document.getElementById('reviewExamBtn');
    const reviewModal = new bootstrap.Modal(document.getElementById('reviewModal'));

    reviewExamBtn?.addEventListener('click', function() {
        // Update modal stats
        document.getElementById('modal-correct').textContent = examState.correct;
        document.getElementById('modal-incorrect').textContent = examState.incorrect;
        document.getElementById('modal-unanswered').textContent = examState.totalQuestions - examState.answered;
        document.getElementById('modal-score').textContent = examState.correct;

        reviewModal.show();
    });

    // Submit exam
    const submitExamBtn = document.getElementById('submitExamBtn');
    const finalSubmitBtn = document.getElementById('finalSubmitBtn');

    submitExamBtn.addEventListener('click', function() {
        const unanswered = examState.totalQuestions - examState.answered;

        if (unanswered > 0) {
            if (confirm(`You have ${unanswered} unanswered questions. Are you sure you want to submit?`)) {
                showSubmitConfirmation();
            }
        } else {
            showSubmitConfirmation();
        }
    });

    finalSubmitBtn.addEventListener('click', function() {
        submitExam();
    });

    function showSubmitConfirmation() {
        reviewModal.hide();

        Swal.fire({
            title: 'Submit Exam?',
            html: `
                <div class="text-start">
                    <p><strong>Summary:</strong></p>
                    <p>✓ Answered: ${examState.answered} of ${examState.totalQuestions}</p>
                    <p>✓ Correct: ${examState.correct}</p>
                    <p>✗ Incorrect: ${examState.incorrect}</p>
                    <p>⏰ Time used: ${Math.floor((totalTime - examState.timeRemaining) / 60)}:${((totalTime - examState.timeRemaining) % 60).toString().padStart(2, '0')}</p>
                </div>
            `,
            icon: 'warning',
            showCancelButton: true,
            confirmButtonText: 'Yes, Submit!',
            cancelButtonText: 'Review More',
            customClass: {
                confirmButton: 'btn btn-primary px-4',
                cancelButton: 'btn btn-secondary px-4'
            }
        }).then((result) => {
            if (result.isConfirmed) {
                submitExam();
            }
        });
    }

    function submitExam() {
        examState.examSubmitted = true;
        clearInterval(timerInterval);
        document.getElementById('examForm').submit();
    }

    function autoSubmitExam() {
        Swal.fire({
            title: 'Time\'s Up!',
            text: 'Your exam is being submitted automatically.',
            icon: 'info',
            timer: 3000,
            showConfirmButton: false
        }).then(() => {
            submitExam();
        });
    }

    // Prevent accidental navigation
    window.addEventListener('beforeunload', function(e) {
        if (!examState.examSubmitted && examState.answered > 0) {
            e.preventDefault();
            e.returnValue = 'You have unsaved exam answers. Are you sure you want to leave?';
            return e.returnValue;
        }
    });

    // Smooth scroll for navigation buttons
    document.querySelectorAll('.prev-btn, .next-btn').forEach(btn => {
        btn.addEventListener('click', function(e) {
            e.preventDefault();
            const targetId = this.getAttribute('href');
            document.querySelector(targetId).scrollIntoView({
                behavior: 'smooth',
                block: 'start'
            });
        });
    });

    // Initialize UI
    updateUI();
});
</script>

<style>
.exam-modern-container {
    min-height: 100vh;
    background: linear-gradient(135deg, #f8fafc 0%, #e2e8f0 100%);
}

/* Header Styles */
.exam-header-glass {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    backdrop-filter: blur(10px);
    padding: 1.5rem 0;
    box-shadow: 0 4px 20px rgba(0, 0, 0, 0.1);
}

.exam-icon {
    width: 60px;
    height: 60px;
    background: rgba(255, 255, 255, 0.2);
    border-radius: 12px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 1.5rem;
    color: white;
}

.exam-title {
    color: white;
    font-weight: 700;
    font-size: 1.8rem;
}

.exam-meta {
    display: flex;
    gap: 1rem;
    align-items: center;
    flex-wrap: wrap;
}

.meta-item {
    color: rgba(255, 255, 255, 0.9);
    font-size: 0.9rem;
    display: flex;
    align-items: center;
}

.meta-divider {
    color: rgba(255, 255, 255, 0.5);
}

/* Time Card */
.time-card {
    background: rgba(255, 255, 255, 0.1);
    border-radius: 12px;
    padding: 1rem;
    backdrop-filter: blur(10px);
    border: 1px solid rgba(255, 255, 255, 0.2);
}

.time-card-header {
    color: rgba(255, 255, 255, 0.9);
    font-size: 0.9rem;
    margin-bottom: 0.5rem;
    display: flex;
    align-items: center;
}

.time-display {
    font-size: 2rem;
    font-weight: 700;
    color: white;
    font-family: 'Courier New', monospace;
    margin-bottom: 0.5rem;
}

.time-progress {
    height: 6px;
    background: rgba(255, 255, 255, 0.2);
    border-radius: 3px;
    overflow: hidden;
}

.progress-bar-time {
    height: 100%;
    background: linear-gradient(90deg, #10b981, #059669);
    width: 0%;
    transition: width 1s linear;
}

/* Sidebar */
.sidebar-card {
    background: white;
    border-radius: 16px;
    padding: 1.5rem;
    box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1);
    margin-bottom: 1.5rem;
    height: calc(100vh - 200px);
    position: sticky;
    top: 1rem;
    overflow-y: auto;
}

.sidebar-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 1.5rem;
    padding-bottom: 1rem;
    border-bottom: 1px solid #e5e7eb;
}

.progress-info {
    background: #3b82f6;
    color: white;
    padding: 0.25rem 0.75rem;
    border-radius: 20px;
    font-size: 0.875rem;
    font-weight: 600;
}

/* Question Grid */
.question-grid {
    display: grid;
    grid-template-columns: repeat(4, 1fr);
    gap: 0.75rem;
    margin-bottom: 1.5rem;
}

.question-btn {
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    padding: 0.75rem;
    background: #f8fafc;
    border: 2px solid #e2e8f0;
    border-radius: 10px;
    text-decoration: none;
    color: #64748b;
    transition: all 0.2s;
    position: relative;
}

.question-btn:hover {
    background: #e2e8f0;
    border-color: #cbd5e1;
    transform: translateY(-2px);
}

.question-btn.correct {
    background: #d1fae5;
    border-color: #10b981;
    color: #047857;
}

.question-btn.incorrect {
    background: #fee2e2;
    border-color: #ef4444;
    color: #dc2626;
}

.question-btn.unanswered {
    background: #fef3c7;
    border-color: #f59e0b;
    color: #d97706;
}

.question-number {
    font-size: 1.1rem;
    font-weight: 600;
}

.status-dot {
    font-size: 0.5rem;
    margin-top: 0.25rem;
}

/* Sidebar Stats */
.sidebar-stats {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 1rem;
    margin-top: auto;
}

.stat-item {
    text-align: center;
    padding: 0.75rem;
    background: #f8fafc;
    border-radius: 10px;
}

.stat-value {
    font-size: 1.5rem;
    font-weight: 700;
    margin-bottom: 0.25rem;
}

.stat-label {
    font-size: 0.75rem;
    color: #64748b;
    text-transform: uppercase;
    letter-spacing: 0.05em;
}

/* Question Card */
.question-modern-card {
    background: white;
    border-radius: 16px;
    padding: 2rem;
    margin-bottom: 1.5rem;
    box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1);
    border: 1px solid #e5e7eb;
}

.question-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 1.5rem;
    padding-bottom: 1rem;
    border-bottom: 1px solid #e5e7eb;
}

.question-meta {
    font-size: 0.9rem;
    color: #6b7280;
}

.question-index {
    font-weight: 600;
    color: #374151;
}

.question-total {
    color: #9ca3af;
}

.points-badge {
    background: #3b82f6;
    color: white;
    padding: 0.25rem 0.75rem;
    border-radius: 20px;
    font-size: 0.875rem;
    font-weight: 600;
}

/* Question Text */
.question-text-container {
    margin-bottom: 2rem;
}

.question-text {
    font-size: 1.125rem;
    line-height: 1.6;
    color: #1f2937;
}

/* Options Grid */
.options-grid {
    display: grid;
    gap: 1rem;
    margin-bottom: 2rem;
}

.option-modern {
    position: relative;
}

.option-input {
    position: absolute;
    opacity: 0;
}

.option-label-modern {
    display: block;
    padding: 1.25rem 1.5rem;
    background: #f9fafb;
    border: 2px solid #e5e7eb;
    border-radius: 12px;
    cursor: pointer;
    transition: all 0.2s;
}

.option-label-modern:hover {
    background: #f3f4f6;
    border-color: #d1d5db;
}

.option-label-modern.selected {
    border-color: #3b82f6;
    background: #eff6ff;
}

.option-label-modern.correct-option {
    border-color: #10b981;
    background: #d1fae5;
}

.option-label-modern.incorrect-option {
    border-color: #ef4444;
    background: #fee2e2;
}

.option-content {
    display: flex;
    align-items: center;
    gap: 1rem;
}

.option-letter-container {
    width: 40px;
    height: 40px;
    display: flex;
    align-items: center;
    justify-content: center;
    background: white;
    border: 2px solid #e5e7eb;
    border-radius: 10px;
    flex-shrink: 0;
}

.option-label-modern.selected .option-letter-container {
    background: #3b82f6;
    border-color: #3b82f6;
}

.option-label-modern.correct-option .option-letter-container {
    background: #10b981;
    border-color: #10b981;
}

.option-label-modern.incorrect-option .option-letter-container {
    background: #ef4444;
    border-color: #ef4444;
}

.option-letter {
    font-weight: 700;
    color: #6b7280;
}

.option-label-modern.selected .option-letter,
.option-label-modern.correct-option .option-letter,
.option-label-modern.incorrect-option .option-letter {
    color: white;
}

.option-text-wrapper {
    flex: 1;
}

.option-text {
    font-size: 1rem;
    line-height: 1.5;
    color: #374151;
}

.option-feedback {
    opacity: 0;
    transition: opacity 0.2s;
}

.option-label-modern.correct-option .option-feedback,
.option-label-modern.incorrect-option .option-feedback {
    opacity: 1;
}

.correct-icon {
    color: #10b981;
    font-size: 1.25rem;
}

.wrong-icon {
    color: #ef4444;
    font-size: 1.25rem;
}

/* Result Panel */
.result-panel {
    display: none;
    margin-top: 2rem;
    padding: 1.5rem;
    border-radius: 12px;
    background: #f8fafc;
}

.result-correct,
.result-incorrect {
    display: flex;
    align-items: center;
    gap: 1rem;
}

.result-icon {
    width: 50px;
    height: 50px;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    flex-shrink: 0;
}

.result-icon.success {
    background: #d1fae5;
    color: #10b981;
}

.result-icon.error {
    background: #fee2e2;
    color: #ef4444;
}

.result-content h6 {
    margin: 0 0 0.5rem 0;
    font-weight: 600;
}

.correct-answer {
    font-weight: 700;
    color: #10b981;
}

.explanation {
    margin-top: 0.5rem;
    padding: 0.75rem;
    background: white;
    border-radius: 8px;
    border-left: 4px solid #3b82f6;
    font-size: 0.9rem;
    color: #6b7280;
}

/* Navigation */
.question-navigation {
    display: flex;
    justify-content: space-between;
    margin-top: 2rem;
    padding-top: 1.5rem;
    border-top: 1px solid #e5e7eb;
}

.nav-btn {
    padding: 0.75rem 1.5rem;
    border-radius: 10px;
    text-decoration: none;
    font-weight: 600;
    transition: all 0.2s;
    border: none;
    cursor: pointer;
}

.prev-btn {
    background: #f3f4f6;
    color: #374151;
}

.prev-btn:hover {
    background: #e5e7eb;
}

.next-btn,
.review-btn {
    background: #3b82f6;
    color: white;
}

.next-btn:hover,
.review-btn:hover {
    background: #2563eb;
    transform: translateX(2px);
}

/* Submit Panel */
.submit-panel {
    position: fixed;
    bottom: 0;
    left: 0;
    right: 0;
    background: white;
    padding: 1rem 0;
    box-shadow: 0 -4px 20px rgba(0, 0, 0, 0.1);
    border-top: 1px solid #e5e7eb;
    z-index: 1000;
}

.progress-summary {
    display: flex;
    align-items: center;
    gap: 1rem;
}

.progress-container-modern {
    flex: 1;
    height: 8px;
    background: #e5e7eb;
    border-radius: 4px;
    overflow: hidden;
}

.progress-fill {
    height: 100%;
    background: linear-gradient(90deg, #3b82f6, #2563eb);
    width: 0%;
    transition: width 0.3s ease;
    border-radius: 4px;
}

.progress-text {
    min-width: 60px;
    font-weight: 600;
    color: #374151;
}

.btn-submit-exam {
    background: linear-gradient(135deg, #10b981, #059669);
    color: white;
    border: none;
    padding: 0.875rem 2rem;
    border-radius: 10px;
    font-weight: 600;
    font-size: 1rem;
    cursor: pointer;
    transition: all 0.2s;
}

.btn-submit-exam:hover {
    transform: translateY(-2px);
    box-shadow: 0 4px 12px rgba(16, 185, 129, 0.3);
}

/* Review Modal */
.summary-card {
    text-align: center;
    padding: 1.5rem;
    border-radius: 12px;
    background: #f8fafc;
}

.summary-card.correct {
    border-left: 4px solid #10b981;
}

.summary-card.incorrect {
    border-left: 4px solid #ef4444;
}

.summary-card.unanswered {
    border-left: 4px solid #f59e0b;
}

.summary-card.score {
    border-left: 4px solid #3b82f6;
}

.summary-value {
    font-size: 2rem;
    font-weight: 700;
    margin-bottom: 0.5rem;
}

.summary-label {
    font-size: 0.875rem;
    color: #6b7280;
    text-transform: uppercase;
    letter-spacing: 0.05em;
}

.status-grid {
    display: grid;
    grid-template-columns: repeat(6, 1fr);
    gap: 0.75rem;
}

.status-item {
    text-align: center;
    padding: 0.75rem;
    background: #f8fafc;
    border-radius: 8px;
    border: 2px solid #e5e7eb;
}

.status-item.correct {
    background: #d1fae5;
    border-color: #10b981;
}

.status-item.incorrect {
    background: #fee2e2;
    border-color: #ef4444;
}

.status-item.unanswered {
    background: #fef3c7;
    border-color: #f59e0b;
}

.status-number {
    font-weight: 600;
    margin-bottom: 0.25rem;
}

.status-indicator {
    font-size: 0.75rem;
}

.status-text {
    font-size: 0.7rem;
    color: #6b7280;
}

/* Responsive Design */
@media (max-width: 768px) {
    .exam-meta {
        flex-direction: column;
        align-items: flex-start;
        gap: 0.5rem;
    }

    .question-grid {
        grid-template-columns: repeat(3, 1fr);
    }

    .sidebar-stats {
        grid-template-columns: repeat(1, 1fr);
    }

    .status-grid {
        grid-template-columns: repeat(3, 1fr);
    }

    .question-modern-card {
        padding: 1rem;
    }

    .options-grid {
        grid-template-columns: 1fr;
    }
}

/* Animation for question cards */
@keyframes fadeIn {
    from {
        opacity: 0;
        transform: translateY(10px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

.question-modern-card {
    animation: fadeIn 0.3s ease-out;
}

/* Custom scrollbar */
.sidebar-card::-webkit-scrollbar {
    width: 6px;
}

.sidebar-card::-webkit-scrollbar-track {
    background: #f1f1f1;
    border-radius: 10px;
}

.sidebar-card::-webkit-scrollbar-thumb {
    background: #c1c1c1;
    border-radius: 10px;
}

.sidebar-card::-webkit-scrollbar-thumb:hover {
    background: #a8a8a8;
}
</style>
@endsection
