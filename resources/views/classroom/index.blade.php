@extends('layouts.main-layout')
@section('title', 'Kelas')
@section('content')
    <div class="container-fluid p-4">
        <div class="row gx-2 gy-2 mb-4">
            <div class="col-sm-12 col-xl-7 col-xxl-6">
                <div class="card h-100 border-0">
                    <div class="card-body p-4 d-flex flex-column justify-content-between">
                        <div class="div">
                            <h4 class="card-title mb-0">Matematika</h4>
                            <h6 class="text-muted card-subtitle mb-2">Silsa, S.Pd</h6>
                            <p class="card-text mb-4">Nullam id dolor id nibh ultricies vehicula ut id elit.
                                Cras
                                justo
                                odio, dapibus ac facilisis in, egestas eget quam. Donec id elit non mi porta
                                gravida
                                at eget metus.</p>
                        </div>
                        <div>
                            <div class="row gx-2 gy-2">
                                <div class="col">
                                    <div class="d-flex align-items-center gap-3 flex-wrap">
                                        <div
                                            class="d-flex align-items-center gap-2 p-2 rounded bg-primary-soft text-light rounded">
                                            <span>TMWO91</span><i class="bi bi-copy"></i>
                                        </div>
                                        <div
                                            class="d-flex align-items-center gap-2 p-2 rounded bg-primary-soft text-light rounded">
                                            <i class="bi bi-people"></i><span>20</span>
                                        </div>
                                        <div
                                            class="d-flex align-items-center gap-2 p-2 rounded bg-primary-soft text-light rounded">
                                            <i class="bi bi-puzzle"></i><span>8</span>
                                        </div>
                                        <div
                                            class="d-flex align-items-center gap-2 p-2 rounded bg-primary-soft text-light rounded">
                                            <i class="bi bi-book"></i><span>6</span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col">
                <div class="card h-100 border-0">
                    <div class="div p-4">
                        <h4 class="card-title">Leaderboard</h4>
                        <div class="card-body d-flex flex-column gap-1" style="overflow-y: scroll;height: 277px;">
                            <div class="card border-0 rounded-3">
                                <div class="card-body d-flex align-items-center justify-content-between py-2">
                                    <div class="d-flex align-items-center gap-2"><img class="img-fluid"
                                            src="assets/img/rank-1.png" width="42" height="42" />
                                        <p class="mb-0">Joe Edith</p>
                                    </div>
                                    <div><span>200</span></div>
                                </div>
                            </div>
                            <div class="card border-0 rounded-3">
                                <div class="card-body d-flex align-items-center justify-content-between py-2">
                                    <div class="d-flex align-items-center gap-2"><img class="img-fluid"
                                            src="assets/img/rank-2.png" width="42" height="42" />
                                        <p class="mb-0">Joe Edith</p>
                                    </div>
                                    <div><span>190</span></div>
                                </div>
                            </div>
                            <div class="card border-0 rounded-3">
                                <div class="card-body d-flex align-items-center justify-content-between py-2">
                                    <div class="d-flex align-items-center gap-2"><img class="img-fluid"
                                            src="assets/img/rank-3.png" width="42" height="42" />
                                        <p class="mb-0">Joe Edith</p>
                                    </div>
                                    <div><span>190</span></div>
                                </div>
                            </div>
                            <div class="card border-0 rounded-3">
                                <div class="card-body d-flex align-items-center justify-content-between py-2">
                                    <div class="d-flex align-items-center">
                                        <div class="d-flex align-items-center justify-content-center"
                                            style="height: 42px;width: 42px;">
                                            <h4 class="mb-0">4</h4>
                                        </div>
                                        <p class="mb-0">Julian Alvares</p>
                                    </div>
                                    <div><span>180</span></div>
                                </div>
                            </div>
                            <div class="card border-0 rounded-3">
                                <div class="card-body d-flex align-items-center justify-content-between py-2">
                                    <div class="d-flex align-items-center">
                                        <div class="d-flex align-items-center justify-content-center"
                                            style="height: 42px;width: 42px;">
                                            <h4 class="mb-0">5</h4>
                                        </div>
                                        <p class="mb-0">Julian Alvares</p>
                                    </div>
                                    <div><span>180</span></div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div>
            <ul class="nav nav-tabs" role="tablist">
                <li class="nav-item" role="presentation"><a class="nav-link active" role="tab" data-bs-toggle="tab"
                        href="#tab-postingan">Postingan</a></li>
                <li class="nav-item" role="presentation"><a class="nav-link" role="tab" data-bs-toggle="tab"
                        href="#tab-anggota">Anggota</a></li>
            </ul>
            <div class="tab-content">
                <div id="tab-postingan" class="tab-pane active" role="tabpanel">
                    <div class="py-4">
                        <div class="row mb-4 g-2">
                            <div class="col-12 col-md-6 d-flex align-items-center justify-content-start gap-2">
                                <h4 class="fw-bold mb-0">Postingan</h4><button
                                    class="btn btn-primary-soft d-flex gap-1 align-items-center" type="button"
                                    data-bs-target="#pilih-postingan" data-bs-toggle="modal"><i
                                        class="bi bi-plus"></i>Buat</button>
                            </div>
                            <div class="col-12 col-md-6 d-flex align-items-center">
                                <form class="w-100">
                                    <div class="d-flex gap-2 gap-lg-3">
                                        <div class="input-group">
                                            <input id="searchInput" class="form-control rounded-start-3 bg-white"
                                                type="text" placeholder="Cari postingan..." />
                                            <button class="btn btn-primary-soft text-nowrap rounded-end-3" type="button">
                                                <i class="bi bi-search"></i>
                                            </button>
                                        </div>
                                    </div>
                                </form>
                            </div>
                        </div>
                        <a class="card text-decoration-none border-0 mb-1" href="post-detail.html">
                            <div class="d-flex align-items-center border-0">
                                <div class="post-card-body card-body d-flex w-100 justify-content-between">
                                    <div class="d-flex gap-4">
                                        <div class="d-flex justify-content-center align-items-center"><i
                                                class="bi bi-book bg-primary-soft text-light rounded-circle fs-4 d-flex align-items-center justify-content-center"
                                                style="width: 50px; height: 50px;"></i>
                                        </div>
                                        <div>
                                            <h5 class="mb-0">Matematika</h5>
                                            <h6 class="text-muted mb-2">Silsa, S.Pd</h6>
                                            <p class="mb-0">Pelajari materi berikut. Minggu depan ibu berikan
                                                kuis.
                                            </p>
                                        </div>
                                    </div>
                                    <div class="d-flex justify-content-center align-items-center px-2">
                                        <p class="mb-0">07:50</p>
                                    </div>
                                </div>
                            </div>
                        </a>
                        <a class="card text-decoration-none border-0 mb-1" href="{{ route('post.detail') }}">
                            <div class="d-flex align-items-center border-0">
                                <div class="post-card-body card-body d-flex w-100 justify-content-between">
                                    <div class="d-flex gap-4">
                                        <div class="d-flex justify-content-center align-items-center"><i
                                                class="bi bi-puzzle bg-primary-soft text-light rounded-circle fs-4 d-flex align-items-center justify-content-center"
                                                style="width: 50px; height: 50px;"></i>
                                        </div>
                                        <div>
                                            <h5 class="mb-0">Matematika</h5>
                                            <h6 class="text-muted mb-2">Silsa, S.Pd</h6>
                                            <p class="mb-0">Kerjakan kuis berikut.</p>
                                        </div>
                                    </div>
                                    <div class="d-flex justify-content-center align-items-center px-2">
                                        <p class="mb-0">07:50</p>
                                    </div>
                                </div>
                            </div>
                        </a>
                    </div>
                </div>
                <div id="tab-anggota" class="tab-pane" role="tabpanel">
                    <div class="py-4">
                        <div class="row mb-4 g-2">
                            <div class="col-12 col-md-6 d-flex align-items-center justify-content-start">
                                <div class="">
                                    <h4 class="fw-bold mb-0">Anggota</h4>
                                </div>
                            </div>
                            <div class="col-12 col-md-6 d-flex align-items-center">
                                <form class="w-100">
                                    <div class="d-flex gap-2 gap-lg-3">
                                        <div class="input-group">
                                            <input id="searchInput" class="form-control bg-white rounded-start-3"
                                                type="text" placeholder="Cari anggota..." />
                                            <button class="btn btn-primary-soft rounded-end-3 text-nowrap"
                                                type="button"><i class="bi bi-search"></i></button>
                                        </div>
                                    </div>
                                </form>
                            </div>
                        </div>
                        <div class="card border-0 text-decoration-none">
                            <div class="d-flex align-items-center border-0">
                                <div class="card-body d-flex w-100 justify-content-between">
                                    <div class="d-flex gap-4">
                                        <div class="d-flex justify-content-center align-items-center"><img
                                                src="https://ui-avatars.com/api/?name=M&background=6366f1&color=fff"
                                                class="rounded-circle shadow-sm" width="50">
                                        </div>
                                        <div class="d-flex flex-column justify-content-center">
                                            <h5 class="mb-0">Marista</h5>
                                            <h6 class="text-muted mb-0">Siswa</h6>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div id="pilih-postingan" class="modal fade" role="dialog" tabindex="-1">
        <div class="modal-dialog modal-dialog-centered" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="mb-0">Pilih Postingan</h4><button class="btn-close" type="button" aria-label="Close"
                        data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="d-flex justify-content-center gap-3">
                        <a class="btn btn-primary-soft btn-lg w-100"
                            href="{{ route('classroom.create-material') }}">Materi</a>
                        <a class="btn btn-primary-soft btn-lg w-100"
                            href="{{ route('classroom.create-quizzes') }}">Kuis</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
