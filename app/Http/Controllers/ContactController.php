<?php

namespace App\Http\Controllers;

use App\Jobs\SendContactEmailJob;
use App\Models\ContactInquiry;
use App\Services\System\AuditLogger;
use App\Services\System\CaptchaService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;

class ContactController extends Controller
{
    public function submit(Request $request)
    {
        // Anti-Bot Honeypot Guard
        if ($request->filled('_hp_website')) {
            Log::channel('contact')->warning('Contact form submission bot honeypot triggered.', [
                'ip' => $request->ip(),
                'user_agent' => $request->userAgent(),
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Pesan Anda berhasil terkirim! Tim kami akan menghubungi Anda sesegera mungkin.',
            ]);
        }

        // Production CAPTCHA verification (reCAPTCHA v3 / Cloudflare Turnstile)
        if (! CaptchaService::verify($request)) {
            return response()->json([
                'success' => false,
                'message' => 'Verifikasi keamanan bot gagal. Silakan muat ulang halaman.',
            ], 422);
        }

        // 1. Validasi Input Formulir
        $validated = $request->validate([
            'nama' => 'required|string|max:255',
            'email' => 'required|email:rfc|max:255',
            'telepon' => ['nullable', 'string', 'max:30', 'regex:/^[0-9+\-\s()]{7,30}$/'],
            'perusahaan' => 'required|string|max:255',
            'subjek' => 'required|string|in:inquiry,service,consultation,labdesign,other',
            'pesan' => 'required|string|max:5000',
        ], [
            'nama.required' => 'Nama lengkap wajib diisi.',
            'email.required' => 'Alamat email wajib diisi.',
            'email.email' => 'Format alamat email tidak valid.',
            'telepon.regex' => 'Format nomor telepon hanya boleh berisi angka, spasi, +, atau tanda hubung.',
            'perusahaan.required' => 'Asal instansi atau perusahaan wajib diisi.',
            'subjek.required' => 'Silakan pilih keperluan atau subjek pesan.',
            'subjek.in' => 'Pilihan subjek tidak valid.',
            'pesan.required' => 'Detail pesan wajib diisi.',
            'pesan.max' => 'Detail pesan maksimal 5.000 karakter.',
        ]);

        // Mapping Label Subjek agar terlihat rapi di email
        $subjekLabels = [
            'inquiry' => 'Pertanyaan Umum',
            'service' => 'Service Request / Perbaikan',
            'consultation' => 'Konsultasi Teknis',
            'labdesign' => 'Desain Laboratorium',
            'other' => 'Lainnya',
        ];
        $validated['subjek_label'] =
            $subjekLabels[$validated['subjek']] ?? $validated['subjek'];

        $correlationId = (string) Str::uuid();
        $validated['correlation_id'] = $correlationId;

        try {
            // Log dispatch event
            Log::channel('contact')->info('Memulai proses kirim pesan kontak secara asinkron (dispatching jobs).', [
                'correlation_id' => $correlationId,
            ]);

            // 2. Simpan payload terenkripsi ke database
            // Strip any HTML tags from the message to avoid XSS when rendered in emails
            $validated['pesan'] = strip_tags($validated['pesan'] ?? '');
            $inquiry = ContactInquiry::create(['payload' => $validated]);

            AuditLogger::log('contact.submit', 'ContactInquiry', $inquiry->id, [
                'nama' => $validated['nama'],
                'email' => $validated['email'],
                'subjek' => $validated['subjek_label'] ?? $validated['subjek'],
            ]);

            // 3. Kirim email secara asinkron lewat queue (hanya mengirimkan ID referensi)
            SendContactEmailJob::dispatch($inquiry->id);

            // 4. Kembalikan Response Sukses
            return response()->json([
                'success' => true,
                'message' => 'Pesan Anda berhasil terkirim! Tim kami akan menghubungi Anda sesegera mungkin.',
            ]);
        } catch (\Exception $e) {
            // Mencatat detail error secara aman (hanya menyertakan trace lengkap jika debug aktif)
            $logContext = [
                'correlation_id' => $correlationId,
                'exception_class' => get_class($e),
                'exception_code' => $e->getCode(),
            ];

            if (config('app.debug')) {
                $logContext['exception'] = $e;
                $logContext['trace'] = $e->getTraceAsString();
            }

            Log::channel('contact')->error('Gagal mengirim email lewat form.', $logContext);

            return response()->json(
                [
                    'success' => false,
                    'message' => 'Maaf, terjadi kesalahan teknis saat mengirim pesan. Silakan coba beberapa saat lagi.',
                ],
                500,
            );
        }
    }
}
