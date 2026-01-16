@extends('layouts.main-layout')
@section('title', 'Buat Kuis - ' . $classroom->name)
@section('content')
    <div class="container-fluid p-4">
        {{-- Breadcrumb --}}
        <nav aria-label="breadcrumb" class="mb-4">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a class="breadcrumb-primary-soft text-decoration-none"
                        href="{{ route('classroom.show', $classroom) }}">{{ $classroom->name }}</a>
                </li>
                <li class="breadcrumb-item active">Buat Kuis</li>
            </ol>
        </nav>

        {{-- Error Messages --}}
        @if ($errors->any())
            <div class="alert alert-danger mb-4"
                style="background: #fee2e2; color: #991b1b; border: none; border-left: 4px solid #ef4444;">
                <ul class="mb-0 ps-3">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form id="quizForm" action="{{ route('quiz.store', $classroom) }}" method="POST" enctype="multipart/form-data">
            @csrf

            <!-- Info Kuis -->
            <div class="card border-0 rounded-3 mb-4">
                <div class="card-body p-4">
                    <h5 class="fw-bold mb-3"><i class="bi bi-info-circle me-2"></i>Informasi Kuis</h5>
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label">Judul Kuis <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" name="title" id="quizTitle"
                                placeholder="Masukkan judul kuis..." value="{{ old('title') }}" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Waktu Pengerjaan (menit)</label>
                            <input type="number" class="form-control" name="duration" id="quizDuration" placeholder="30"
                                min="1" value="{{ old('duration') }}">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Batas Waktu <span class="text-danger">*</span></label>
                            <input type="datetime-local" class="form-control" name="deadline" id="quizDeadline"
                                value="{{ old('deadline') }}" required>
                        </div>
                        <div class="col-12">
                            <label class="form-label">Deskripsi</label>
                            <textarea class="form-control" name="description" id="quizDescription" rows="2" placeholder="Deskripsi kuis...">{{ old('description') }}</textarea>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Daftar Soal -->
            <div class="mb-3">
                <h5 class="fw-bold mb-0"><i class="bi bi-list-ol me-2"></i>Daftar Soal</h5>
            </div>

            <div id="questionsContainer">
                <!-- Soal akan ditambahkan di sini -->
            </div>

            <!-- Tombol Tambah Soal -->
            <div class="text-center mt-3">
                <button type="button" class="btn btn-primary-outline w-100" onclick="addQuestion()">
                    <i class="bi bi-plus-lg me-1"></i> Tambah Soal Baru
                </button>
            </div>
        </form>
    </div>
    <script>
        let questionCount = 0;

        // Tambah soal pertama saat halaman dimuat
        document.addEventListener('DOMContentLoaded', function() {
            addQuestion();

            // Set default time 23:59 saat user memilih tanggal deadline
            const deadlineInput = document.getElementById('quizDeadline');
            deadlineInput.addEventListener('change', function() {
                if (this.value && !this.value.includes('T')) {
                    // Jika hanya tanggal tanpa waktu
                    this.value = this.value + 'T23:59';
                } else if (this.value && this.value.includes('T')) {
                    // Jika sudah ada waktu tapi user hanya ganti tanggal
                    const date = this.value.split('T')[0];
                    const time = this.value.split('T')[1] || '23:59';
                    this.value = date + 'T' + time;
                }
            });
        });

        function addQuestion() {
            questionCount++;
            const container = document.getElementById('questionsContainer');
            const qIndex = document.querySelectorAll('.question-card').length;

            const questionHTML = `
                <div class="card border-0 rounded-3 mb-3 question-card" id="question-${questionCount}" data-index="${qIndex}">
                    <div class="card-header bg-light d-flex justify-content-between align-items-center py-3">
                        <span class="fw-bold question-number">
                            <i class="bi bi-question-circle me-2"></i>Soal ${qIndex + 1}
                        </span>
                        <button type="button" class="btn btn-sm btn-outline-danger" onclick="removeQuestion(${questionCount})" ${questionCount === 1 ? 'disabled' : ''}>
                            <i class="bi bi-trash"></i>
                        </button>
                    </div>
                    <div class="card-body p-4">
                        <!-- Teks Soal -->
                        <div class="mb-3">
                            <label class="form-label fw-semibold">Teks Soal <span class="text-danger">*</span></label>
                            <textarea class="form-control question-text" rows="2" placeholder="Tulis pertanyaan di sini..." required></textarea>
                        </div>
                        
                        <!-- Gambar Soal (Opsional) -->
                        <div class="mb-4">
                            <label class="form-label fw-semibold">Gambar Soal <span class="text-muted fw-normal">(Opsional)</span></label>
                            <input type="file" class="form-control question-image" accept="image/*" onchange="previewImage(this, 'preview-q-${questionCount}')">
                            <div id="preview-q-${questionCount}" class="mt-2"></div>
                        </div>
                        
                        <!-- Pilihan Jawaban -->
                        <div class="mb-3">
                            <label class="form-label fw-semibold">Pilihan Jawaban <span class="text-danger">*</span></label>
                            <small class="text-muted d-block mb-3">Pilih radio button untuk menandai jawaban yang benar (minimal 1 opsi)</small>
                            
                            <div id="answers-${questionCount}" class="answers-container">
                                <!-- Jawaban akan ditambahkan di sini -->
                            </div>
                            
                            <!-- Tombol Tambah Jawaban -->
                            <button type="button" class="btn btn-sm btn-primary-outline mt-2" onclick="addAnswer(${questionCount})">
                                <i class="bi bi-plus"></i> Tambah Jawaban
                            </button>
                        </div>
                    </div>
                </div>
            `;

            container.insertAdjacentHTML('beforeend', questionHTML);

            // Tambah 1 jawaban default (minimal 1)
            addAnswer(questionCount);

            // Update nomor soal
            updateQuestionNumbers();
        }

        function removeQuestion(id) {
            const questionCard = document.getElementById(`question-${id}`);
            if (questionCard) {
                questionCard.remove();
                updateQuestionNumbers();
            }
        }

        function updateQuestionNumbers() {
            const questions = document.querySelectorAll('.question-card');
            questions.forEach((q, index) => {
                const header = q.querySelector('.question-number');
                header.innerHTML = `<i class="bi bi-question-circle me-2"></i>Soal ${index + 1}`;
                q.setAttribute('data-index', index);
            });
        }

        let answerCounts = {};

        function addAnswer(questionId) {
            if (!answerCounts[questionId]) {
                answerCounts[questionId] = 0;
            }
            answerCounts[questionId]++;
            const answerId = answerCounts[questionId];

            const container = document.getElementById(`answers-${questionId}`);
            const aIndex = container.querySelectorAll('.answer-item').length;
            const answerLabels = ['A', 'B', 'C', 'D', 'E', 'F', 'G', 'H'];
            const label = answerLabels[aIndex] || (aIndex + 1);

            const answerHTML = `
                <div class="answer-item card border mb-2" id="answer-${questionId}-${answerId}" data-index="${aIndex}">
                    <div class="card-body p-3">
                        <div class="d-flex align-items-start gap-3">
                            <!-- Radio untuk jawaban benar -->
                            <div class="pt-2">
                                <input type="radio" class="form-check-input answer-correct" name="correct-${questionId}" 
                                    id="radio-${questionId}-${answerId}" style="width: 20px; height: 20px; cursor: pointer;"
                                    title="Tandai sebagai jawaban benar" ${aIndex === 0 ? 'checked' : ''}>
                            </div>
                            
                            <!-- Label Jawaban -->
                            <div class="answer-label bg-primary-soft text-white rounded-circle d-flex align-items-center justify-content-center flex-shrink-0" 
                                style="width: 35px; height: 35px; font-weight: 600;">
                                ${label}
                            </div>
                            
                            <!-- Konten Jawaban -->
                            <div class="flex-grow-1">
                                <div class="mb-2">
                                    <input type="text" class="form-control answer-text" placeholder="Tulis jawaban (opsional jika ada gambar)...">
                                </div>
                                <div class="d-flex align-items-center gap-2">
                                    <label class="btn btn-sm btn-light border mb-0" style="cursor: pointer;">
                                        <i class="bi bi-image me-1"></i> Gambar
                                        <input type="file" class="d-none answer-image" accept="image/*" 
                                            onchange="previewImage(this, 'preview-a-${questionId}-${answerId}')">
                                    </label>
                                    <div id="preview-a-${questionId}-${answerId}" class="d-flex align-items-center"></div>
                                </div>
                            </div>
                            
                            <!-- Tombol Hapus -->
                            <button type="button" class="btn btn-sm btn-outline-danger" onclick="removeAnswer(${questionId}, ${answerId})">
                                <i class="bi bi-x-lg"></i>
                            </button>
                        </div>
                    </div>
                </div>
            `;

            container.insertAdjacentHTML('beforeend', answerHTML);
            updateAnswerLabels(questionId);
        }

        function removeAnswer(questionId, answerId) {
            const container = document.getElementById(`answers-${questionId}`);
            const answerItem = document.getElementById(`answer-${questionId}-${answerId}`);

            // Tidak boleh hapus jika hanya tersisa 1 jawaban
            if (container.querySelectorAll('.answer-item').length <= 1) {
                alert('Setiap soal harus memiliki minimal 1 opsi jawaban!');
                return;
            }

            // Jika answer yang dihapus adalah yang tercentang, centang answer pertama
            const radio = answerItem.querySelector('.answer-correct');
            const wasChecked = radio.checked;

            answerItem.remove();
            updateAnswerLabels(questionId);

            // Jika yang dihapus tercentang, centang yang pertama
            if (wasChecked) {
                const firstAnswer = container.querySelector('.answer-item .answer-correct');
                if (firstAnswer) {
                    firstAnswer.checked = true;
                }
            }
        }

        function updateAnswerLabels(questionId) {
            const container = document.getElementById(`answers-${questionId}`);
            const answers = container.querySelectorAll('.answer-item');
            const answerLabels = ['A', 'B', 'C', 'D', 'E', 'F', 'G', 'H'];

            answers.forEach((answer, index) => {
                const label = answer.querySelector('.answer-label');
                label.textContent = answerLabels[index] || (index + 1);
                answer.setAttribute('data-index', index);
            });
        }

        function previewImage(input, previewId) {
            const preview = document.getElementById(previewId);
            preview.innerHTML = '';

            if (input.files && input.files[0]) {
                const reader = new FileReader();
                reader.onload = function(e) {
                    preview.innerHTML = `
                        <div class="position-relative d-inline-block">
                            <img src="${e.target.result}" class="img-thumbnail" style="max-height: 100px; max-width: 150px;">
                            <button type="button" class="btn btn-sm btn-danger position-absolute top-0 end-0" 
                                style="transform: translate(50%, -50%); padding: 2px 6px;" 
                                onclick="clearImage(this, '${input.id || ''}')">
                                <i class="bi bi-x"></i>
                            </button>
                        </div>
                    `;
                };
                reader.readAsDataURL(input.files[0]);
            }
        }

        function clearImage(btn, inputId) {
            const preview = btn.closest('.position-relative').parentElement;
            preview.innerHTML = '';
            if (inputId) {
                document.getElementById(inputId).value = '';
            }
        }

        function saveQuiz() {
            const title = document.getElementById('quizTitle').value;
            if (!title) {
                alert('Silakan isi judul kuis terlebih dahulu!');
                return;
            }

            const questions = document.querySelectorAll('.question-card');
            if (questions.length === 0) {
                alert('Silakan tambahkan minimal 1 soal!');
                return;
            }

            // Validasi: setiap soal harus punya teks dan minimal 1 jawaban dengan teks
            let hasError = false;
            questions.forEach((q, qIndex) => {
                const questionText = q.querySelector('.question-text').value.trim();
                if (!questionText) {
                    alert(`Soal ${qIndex + 1}: Teks soal tidak boleh kosong!`);
                    hasError = true;
                    return;
                }

                const answers = q.querySelectorAll('.answer-item');
                if (answers.length === 0) {
                    alert(`Soal ${qIndex + 1}: Harus memiliki minimal 1 opsi jawaban!`);
                    hasError = true;
                    return;
                }

                answers.forEach((a, aIndex) => {
                    const answerText = a.querySelector('.answer-text').value.trim();
                    const answerImage = a.querySelector('.answer-image').files[0];
                    if (!answerText && !answerImage) {
                        alert(
                            `Soal ${qIndex + 1}, Jawaban ${aIndex + 1}: Harus memiliki teks atau gambar!`
                        );
                        hasError = true;
                        return;
                    }
                });
            });

            if (hasError) return;

            // Build FormData untuk submit
            const form = document.getElementById('quizForm');
            const formData = new FormData(form);

            // Tambahkan data soal dan jawaban
            questions.forEach((q, qIndex) => {
                const questionText = q.querySelector('.question-text').value;
                const questionImage = q.querySelector('.question-image').files[0];

                formData.append(`questions[${qIndex}][text]`, questionText);
                if (questionImage) {
                    formData.append(`questions[${qIndex}][image]`, questionImage);
                }

                const answers = q.querySelectorAll('.answer-item');
                answers.forEach((a, aIndex) => {
                    const answerText = a.querySelector('.answer-text').value;
                    const isCorrect = a.querySelector('.answer-correct').checked;
                    const answerImage = a.querySelector('.answer-image').files[0];

                    formData.append(`questions[${qIndex}][answers][${aIndex}][text]`, answerText);
                    formData.append(`questions[${qIndex}][answers][${aIndex}][is_correct]`, isCorrect ?
                        '1' : '0');
                    if (answerImage) {
                        formData.append(`questions[${qIndex}][answers][${aIndex}][image]`, answerImage);
                    }
                });
            });

            // Submit form via fetch
            fetch(form.action, {
                    method: 'POST',
                    body: formData,
                    headers: {
                        'X-Requested-With': 'XMLHttpRequest'
                    }
                })
                .then(response => {
                    if (response.redirected) {
                        window.location.href = response.url;
                    } else {
                        return response.json();
                    }
                })
                .then(data => {
                    if (data && data.errors) {
                        alert('Terjadi kesalahan: ' + Object.values(data.errors).flat().join('\n'));
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                    // Fallback: submit form tradisional
                    const hiddenForm = document.createElement('form');
                    hiddenForm.method = 'POST';
                    hiddenForm.action = form.action;
                    hiddenForm.enctype = 'multipart/form-data';

                    for (let [key, value] of formData.entries()) {
                        const input = document.createElement('input');
                        input.type = 'hidden';
                        input.name = key;
                        input.value = value;
                        hiddenForm.appendChild(input);
                    }

                    document.body.appendChild(hiddenForm);
                    hiddenForm.submit();
                });
        }
    </script>

@endsection
