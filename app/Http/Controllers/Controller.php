<?php

namespace App\Http\Controllers;

use OpenApi\Attributes as OA;

#[OA\Info(
    title: "Classmate API",
    version: "1.0.0",
    description: "API Documentation untuk aplikasi Classmate - Platform Pembelajaran Online",
    contact: new OA\Contact(email: "admin@classmate.com", name: "Classmate Support")
)]
#[OA\Server(url: "/", description: "Local Development Server")]
#[OA\Tag(name: "Authentication", description: "Login, Register, dan Manajemen Akun")]
#[OA\Tag(name: "Classroom", description: "Manajemen Kelas")]
#[OA\Tag(name: "Post", description: "Postingan Kelas")]
#[OA\Tag(name: "Quiz", description: "Kuis dan Soal")]
#[OA\Tag(name: "Material", description: "Materi Pembelajaran")]
#[OA\Tag(name: "Account", description: "Pengaturan Akun")]
abstract class Controller
{
    //
}
