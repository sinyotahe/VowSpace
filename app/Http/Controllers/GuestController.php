<?php

namespace App\Http\Controllers;

use App\Models\Guest;
use App\Models\Invitation;
use App\Notifications\GuestInvitation;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class GuestController extends Controller
{
    public function index(Invitation $invitation)
    {
        $this->authorizeView($invitation);
        $guests = Guest::where('invitation_id', $invitation->id)
            ->latest()
            ->paginate(20);

        return view('guests.index', compact('guests', 'invitation'));
    }

    public function create(Invitation $invitation)
    {
        $this->authorizeView($invitation);
        return view('guests.create', compact('invitation'));
    }

    public function store(Request $request, Invitation $invitation)
    {
        $this->authorizeView($invitation);

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'phone' => 'nullable|string|max:20',
            'email' => 'nullable|email|max:255',
            'group' => 'nullable|string|max:100',
            'category' => 'nullable|string|max:100',
            'notes' => 'nullable|string',
        ]);

        $validated['invitation_id'] = $invitation->id;
        Guest::create($validated);

        return redirect()->route('guests.index', $invitation)
            ->with('success', 'Tamu berhasil ditambahkan!');
    }

    public function edit(Invitation $invitation, Guest $guest)
    {
        $this->authorizeView($invitation);
        $this->authorizeGuest($invitation, $guest);

        return view('guests.edit', compact('guest', 'invitation'));
    }

    public function update(Request $request, Invitation $invitation, Guest $guest)
    {
        $this->authorizeView($invitation);
        $this->authorizeGuest($invitation, $guest);

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'phone' => 'nullable|string|max:20',
            'email' => 'nullable|email|max:255',
            'group' => 'nullable|string|max:100',
            'category' => 'nullable|string|max:100',
            'notes' => 'nullable|string',
        ]);

        $guest->update($validated);

        return redirect()->route('guests.index', $invitation)
            ->with('success', 'Data tamu berhasil diperbarui!');
    }

    public function destroy(Invitation $invitation, Guest $guest)
    {
        $this->authorizeView($invitation);
        $this->authorizeGuest($invitation, $guest);
        $guest->delete();

        return redirect()->route('guests.index', $invitation)
            ->with('success', 'Tamu berhasil dihapus!');
    }

    public function import(Invitation $invitation)
    {
        $this->authorizeView($invitation);
        return view('guests.import', compact('invitation'));
    }

    public function sendInvitation(Invitation $invitation, Guest $guest)
    {
        $this->authorizeView($invitation);
        $this->authorizeGuest($invitation, $guest);

        if (!$guest->email) {
            return back()->with('error', 'Tamu tidak memiliki alamat email.');
        }

        \Illuminate\Support\Facades\Notification::route('mail', $guest->email)
            ->notify(new GuestInvitation($invitation, $guest));

        return back()->with('success', "Undangan berhasil dikirim ke {$guest->name}!");
    }

    public function importStore(Request $request, Invitation $invitation)
    {
        $this->authorizeView($invitation);

        $request->validate([
            'csv_file' => 'required|file|mimes:csv,txt|max:2048',
        ]);

        $file = $request->file('csv_file');
        $path = $file->getRealPath();
        $rows = array_map('str_getcsv', file($path));
        $header = array_shift($rows);

        $expectedHeaders = ['name', 'phone', 'email', 'group', 'category', 'notes'];
        $headerNormalized = array_map(fn($h) => strtolower(trim($h)), $header ?? []);
        if (count(array_intersect($headerNormalized, ['name', 'phone', 'email'])) === 0) {
            return back()->withErrors(['csv_file' => 'CSV harus memiliki kolom name, phone, atau email sebagai header']);
        }

        $skipped = 0;
        $imported = 0;
        $maxRows = 5000;
        $errors = [];
        $existingNames = Guest::where('invitation_id', $invitation->id)->pluck('name')->map(fn($n) => strtolower(trim($n)))->toArray();

        \Illuminate\Support\Facades\DB::beginTransaction();
        try {
            foreach ($rows as $i => $row) {
                if ($imported >= $maxRows) {
                    $errors[] = 'Maksimal ' . $maxRows . ' baris. Baris ke-' . ($i + 2) . ' dan seterusnya dilewati.';
                    break;
                }

                if (count($row) < 1 || empty(trim($row[0] ?? ''))) {
                    $skipped++;
                    continue;
                }

                $name = trim($row[0]);
                if (strlen($name) > 255) {
                    $errors[] = 'Baris ' . ($i + 2) . ': Nama terlalu panjang (maks 255 karakter)';
                    continue;
                }

                if (strlen($name) < 2) {
                    $errors[] = 'Baris ' . ($i + 2) . ': Nama minimal 2 karakter';
                    continue;
                }

                if (in_array(strtolower($name), $existingNames)) {
                    $errors[] = 'Baris ' . ($i + 2) . ': Nama "' . $name . '" sudah ada';
                    continue;
                }

                $phone = trim($row[1] ?? '');
                if ($phone !== '' && !preg_match('/^[\d\s\-\+\(\)]{6,20}$/', $phone)) {
                    $errors[] = 'Baris ' . ($i + 2) . ': Format nomor telepon tidak valid';
                    continue;
                }

                $email = trim($row[2] ?? '');
                if ($email !== '' && !filter_var($email, FILTER_VALIDATE_EMAIL)) {
                    $errors[] = 'Baris ' . ($i + 2) . ': Format email tidak valid';
                    continue;
                }

                $data = [
                    'invitation_id' => $invitation->id,
                    'name' => $name,
                    'phone' => $phone,
                    'email' => $email,
                    'group' => trim($row[3] ?? ''),
                    'category' => trim($row[4] ?? ''),
                    'notes' => trim($row[5] ?? ''),
                ];

                Guest::create($data);
                $imported++;
            }

            \Illuminate\Support\Facades\DB::commit();

            $message = "Berhasil mengimpor {$imported} tamu!";
            if ($skipped > 0) {
                $message .= " {$skipped} baris kosong dilewati.";
            }
            if (!empty($errors)) {
                \Illuminate\Support\Facades\Log::warning('CSV Import Validation Errors', ['errors' => $errors]);
                return redirect()->route('guests.index', $invitation)
                    ->with('warning', $message . ' ' . count($errors) . ' baris bermasalah (cek log).');
            }

            return redirect()->route('guests.index', $invitation)
                ->with('success', $message);
        } catch (\Exception $e) {
            \Illuminate\Support\Facades\DB::rollBack();
            \Illuminate\Support\Facades\Log::error('CSV Import Error: ' . $e->getMessage());
            return back()->withErrors(['csv_file' => 'Gagal mengimpor CSV. Pastikan format file benar.']);
        }
    }

    private function authorizeView(Invitation $invitation): void
    {
        if ($invitation->user_id !== Auth::id()) {
            abort(403);
        }
    }

    private function authorizeGuest(Invitation $invitation, Guest $guest): void
    {
        if ($guest->invitation_id !== $invitation->id) {
            abort(404);
        }
    }
}
