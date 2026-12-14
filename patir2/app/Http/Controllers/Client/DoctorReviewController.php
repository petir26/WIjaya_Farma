<?php

namespace App\Http\Controllers\Client;

use App\Http\Controllers\Controller;
use App\Models\Consultation;
use App\Models\DoctorReview;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\View\View;

class DoctorReviewController extends Controller
{
    public function index(string $doctorSlug): View
    {
        $doctor = User::query()
            ->whereIn('role', ['doctor', 'dokter'])
            ->where('doctor_is_active', true)
            ->get()
            ->first(fn (User $user) => Str::slug($user->name) === $doctorSlug);

        $legacyNames = [
            'jon-d-ojan' => 'Dr. Jon D Ojan',
            'syarif' => 'Ir. Dr. Syarif',
            'fatir-d-h' => 'Dr. Fatir D H',
        ];
        $doctorName = $doctor?->name ?? ($legacyNames[$doctorSlug] ?? null);
        abort_unless($doctorName, 404);
        $doctor ??= new User(['name' => $doctorName, 'doctor_specialty' => 'Dokter Umum']);

        $reviews = DoctorReview::query()
            ->where('doctor_name', $doctorName)
            ->with('user:id,name')
            ->latest()
            ->paginate(10);
        $averageRating = DoctorReview::query()->where('doctor_name', $doctorName)->avg('rating');
        $reviewCount = DoctorReview::query()->where('doctor_name', $doctorName)->count();

        return view('dokter.ulasan', [
            'mode' => 'list',
            'doctor' => $doctor,
            'reviews' => $reviews,
            'averageRating' => $averageRating,
            'reviewCount' => $reviewCount,
        ]);
    }

    public function create(Request $request, Consultation $consultation): View
    {
        $this->authorizeReview($request, $consultation);
        $review = DoctorReview::query()->where('consultation_id', $consultation->id)->first();

        return view('dokter.ulasan', [
            'mode' => $review ? 'success' : 'form',
            'consultation' => $consultation,
            'doctor' => $this->doctorForName($consultation->doctor_name)
                ?? new User(['name' => $consultation->doctor_name, 'doctor_specialty' => 'Dokter Umum']),
            'review' => $review,
        ]);
    }

    public function store(Request $request, Consultation $consultation): RedirectResponse
    {
        $this->authorizeReview($request, $consultation);
        abort_if(DoctorReview::query()->where('consultation_id', $consultation->id)->exists(), 409);

        $data = $request->validate([
            'rating' => ['required', 'integer', 'between:1,5'],
            'comment' => ['required', 'string', 'min:3', 'max:3000'],
        ], [
            'rating.required' => 'Pilih rating bintang untuk dokter.',
            'comment.required' => 'Tulis ulasan sebelum mengirim.',
            'comment.min' => 'Ulasan minimal terdiri dari 3 karakter.',
        ]);
        $doctor = $this->doctorForName($consultation->doctor_name);

        DoctorReview::query()->create([
            'consultation_id' => $consultation->id,
            'user_id' => $request->user()->id,
            'doctor_id' => $doctor?->id,
            'doctor_name' => $consultation->doctor_name,
            'rating' => $data['rating'],
            'comment' => $data['comment'],
        ]);

        return redirect()->route('client.consultations.reviews.create', $consultation)->with('review_sent', true);
    }

    private function authorizeReview(Request $request, Consultation $consultation): void
    {
        abort_unless($consultation->user_id === $request->user()->id, 404);
        abort_if($consultation->doctor_name === 'Customer Service', 404);
        abort_unless($consultation->status === 'dibalas', 404);
    }

    private function doctorForName(?string $name): ?User
    {
        if (! $name) {
            return null;
        }

        return User::query()->whereIn('role', ['doctor', 'dokter'])->where('name', $name)->first();
    }
}
