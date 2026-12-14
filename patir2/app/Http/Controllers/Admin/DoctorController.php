<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;
use Illuminate\View\View;

class DoctorController extends Controller
{
    public function index(Request $request): View
    {
        $doctors = User::query()
            ->whereIn('role', ['doctor', 'dokter'])
            ->where('doctor_is_active', true)
            ->when($request->filled('q'), function ($query) use ($request): void {
                $search = trim((string) $request->input('q'));
                $query->where(function ($query) use ($search): void {
                    $query->where('name', 'like', '%'.$search.'%')
                        ->orWhere('doctor_specialty', 'like', '%'.$search.'%');
                });
            })
            ->orderBy('name')
            ->get();

        return view('admin.doctors.index', compact('doctors'));
    }

    public function create(): View
    {
        return view('admin.doctors.form', ['doctor' => new User(), 'heading' => 'Tambah Dokter']);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'doctor_specialty' => ['required', 'string', 'max:120'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', 'confirmed', Password::min(8)],
            'photo' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
        ]);

        $doctor = new User([
            'name' => $data['name'],
            'email' => $data['email'],
            'password' => $data['password'],
            'doctor_specialty' => $data['doctor_specialty'],
            'doctor_photo_path' => $this->savePhoto($request->file('photo')),
        ]);
        // The users.role enum in the existing database stores doctors as "dokter".
        $doctor->role = 'dokter';
        $doctor->doctor_is_active = true;
        $doctor->save();

        return redirect()->route('admin.doctors.index')->with('status', 'Dokter berhasil ditambahkan.');
    }

    public function edit(User $doctor): View
    {
        $this->ensureDoctor($doctor);

        return view('admin.doctors.form', ['doctor' => $doctor, 'heading' => 'Edit Data Dokter']);
    }

    public function update(Request $request, User $doctor): RedirectResponse
    {
        $this->ensureDoctor($doctor);

        $data = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'doctor_specialty' => ['required', 'string', 'max:120'],
            'email' => ['required', 'email', 'max:255', Rule::unique('users', 'email')->ignore($doctor->id)],
            'password' => ['nullable', 'confirmed', Password::min(8)],
            'photo' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
        ]);

        $doctor->name = $data['name'];
        $doctor->doctor_specialty = $data['doctor_specialty'];
        $doctor->email = $data['email'];
        if (filled($data['password'] ?? null)) {
            $doctor->password = $data['password'];
        }

        if ($request->hasFile('photo')) {
            $doctor->doctor_photo_path = $this->savePhoto($request->file('photo'), $doctor->doctor_photo_path);
        }

        $doctor->save();

        return redirect()->route('admin.doctors.index')->with('status', 'Data dokter berhasil diperbarui.');
    }

    public function destroy(User $doctor): RedirectResponse
    {
        $this->ensureDoctor($doctor);
        $doctor->doctor_is_active = false;
        $doctor->save();

        return redirect()->route('admin.doctors.index')->with('status', 'Dokter berhasil dihapus dari daftar aktif.');
    }

    private function ensureDoctor(User $doctor): void
    {
        abort_unless(in_array($doctor->role, ['doctor', 'dokter'], true), 404);
    }

    private function savePhoto(?UploadedFile $photo, ?string $previousPhoto = null): ?string
    {
        if (! $photo) {
            return $previousPhoto;
        }

        $directory = public_path('images/doctors');
        File::ensureDirectoryExists($directory);

        $filename = Str::uuid().'.'.$photo->extension();
        $photo->move($directory, $filename);

        if ($previousPhoto && str_starts_with($previousPhoto, 'images/doctors/')) {
            File::delete(public_path($previousPhoto));
        }

        return 'images/doctors/'.$filename;
    }
}
