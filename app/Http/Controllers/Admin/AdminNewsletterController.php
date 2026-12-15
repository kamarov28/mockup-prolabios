<?php

namespace App\Http\Controllers\Admin;

use App\Helpers\HtmlSanitizer;
use App\Http\Controllers\Controller;
use App\Jobs\SendNewsletterBroadcastJob;
use App\Mail\NewsletterBroadcastMail;
use App\Models\NewsletterBroadcast;
use App\Models\NewsletterSubscriber;
use App\Models\Post;
use Illuminate\Support\Str;
use App\Models\Sector;
use App\Services\ExportImport\NewsletterImportService;
use App\Services\System\AuditLogger;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Mail;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use Symfony\Component\HttpFoundation\StreamedResponse;

class AdminNewsletterController extends Controller
{
    public function __construct(
        protected NewsletterImportService $importService
    ) {}

    public function index(Request $request)
    {
        $sectors = Sector::orderBy('name')->get();
        $sectorFilter = $request->input('sector');

        $subscribersQuery = NewsletterSubscriber::with('sectors')->latest();
        if ($sectorFilter) {
            $subscribersQuery->whereHas('sectors', fn ($q) => $q->where('sectors.id', $sectorFilter));
        }
        $subscribers = $subscribersQuery->paginate(20)->withQueryString();

        $broadcasts = NewsletterBroadcast::with(['targetSector', 'sender'])->latest()->paginate(10, ['*'], 'broadcasts_page');

        $totalSubscribers = NewsletterSubscriber::where('is_active', true)->count();
        $totalBroadcasts = NewsletterBroadcast::count();

        return view('admin.newsletter.index', compact(
            'sectors',
            'subscribers',
            'broadcasts',
            'sectorFilter',
            'totalSubscribers',
            'totalBroadcasts'
        ));
    }

    public function createBroadcast(Request $request)
    {
        $sectors = Sector::withCount(['subscribers as active_subscribers_count' => function ($q) {
            $q->where('is_active', true);
        }])->orderBy('name')->get();

        $totalActiveSubscribers = NewsletterSubscriber::where('is_active', true)->count();

        $prefill = [
            'subject' => '',
            'type' => 'announcement',
            'content' => '',
            'source_post' => null,
        ];

        if ($postSlug = $request->query('post')) {
            $post = Post::where('slug', $postSlug)->first();
            if ($post) {
                $articleUrl = route('informasi.detail', ['slug' => $post->slug]);
                $excerpt = Str::limit(trim(strip_tags((string) $post->content)), 320);
                $catLower = strtolower((string) $post->category);

                $mappedType = match (true) {
                    str_contains($catLower, 'event') || str_contains($catLower, 'seminar') => 'event',
                    str_contains($catLower, 'iptek') || str_contains($catLower, 'regulasi') => 'regulatory_update',
                    default => 'announcement',
                };

                $safeTitle = e($post->title);
                $safeExcerpt = e($excerpt);
                $safeUrl = e($articleUrl);

                $prefill = [
                    'subject' => "[Buletin Prolabios] {$post->title}",
                    'type' => $mappedType,
                    'content' => "<p>Kami baru saja mempublikasikan pembaruan teknis dan informasi terbaru:</p>\n<h3>{$safeTitle}</h3>\n<p>{$safeExcerpt}</p>\n<p><a href=\"{$safeUrl}\" style=\"display:inline-block;padding:10px 18px;background:#A6171C;color:#ffffff;text-decoration:none;border-radius:6px;font-weight:bold;\">Baca Selengkapnya di Portal Informasi &rarr;</a></p>",
                    'source_post' => $post,
                ];
            }
        }

        return view('admin.newsletter.create', compact('sectors', 'totalActiveSubscribers', 'prefill'));
    }

    public function sendBroadcast(Request $request)
    {
        $isTest = $request->input('action_mode') === 'test';

        $rules = [
            'subject' => ['required', 'string', 'max:255'],
            'target_sector_id' => ['nullable', 'string', 'exists:sectors,id'],
            'type' => ['required', 'string', 'in:announcement,product_release,regulatory_update,event'],
            'content' => ['required', 'string', 'min:10'],
        ];

        if ($isTest) {
            $rules['test_email'] = ['required', 'string', 'email:rfc', 'max:255'];
        }

        $validated = $request->validate($rules, [
            'subject.required' => 'Subjek email wajib diisi.',
            'content.required' => 'Isi pesan broadcast wajib diisi.',
            'test_email.required' => 'Alamat email uji coba wajib diisi untuk mengirim test email.',
            'test_email.email' => 'Format alamat email uji coba tidak valid.',
        ]);

        $cleanContent = HtmlSanitizer::clean($validated['content']);

        if ($isTest) {
            $sectorName = null;
            if (! empty($validated['target_sector_id'])) {
                $sectorName = Sector::find($validated['target_sector_id'])?->name;
            }

            $adminUser = Auth::user();
            $previewSubscriber = new NewsletterSubscriber([
                'email' => strtolower(trim($validated['test_email'])),
                'first_name' => $adminUser?->name ?: 'Admin',
                'last_name' => '',
                'company' => 'PT. Prolabios Mitra Analitika (Preview)',
                'unsubscribe_token' => 'preview-token',
            ]);

            try {
                Mail::to($previewSubscriber->email)->send(new NewsletterBroadcastMail(
                    $previewSubscriber,
                    '[TEST] ' . trim($validated['subject']),
                    $cleanContent,
                    $sectorName,
                    $validated['type']
                ));

                return back()->withInput()->with('success', "Email uji coba berhasil dikirim ke {$previewSubscriber->email}.");
            } catch (\Throwable $e) {
                return back()->withInput()->with('error', 'Gagal mengirim email uji coba: ' . $e->getMessage());
            }
        }

        $broadcast = NewsletterBroadcast::create([
            'subject' => trim($validated['subject']),
            'target_sector_id' => $validated['target_sector_id'] ?: null,
            'type' => $validated['type'],
            'content' => $cleanContent,
            'sent_by_user_id' => Auth::id(),
            'recipients_count' => 0,
        ]);

        SendNewsletterBroadcastJob::dispatch($broadcast);

        AuditLogger::log('newsletter.broadcast_dispatched', 'NewsletterBroadcast', $broadcast->id, [
            'subject' => $broadcast->subject,
            'target_sector_id' => $broadcast->target_sector_id,
            'type' => $broadcast->type,
        ]);

        $sectorLabel = $broadcast->targetSector ? $broadcast->targetSector->name : 'Seluruh Sektor';

        return redirect()->route('admin.newsletter.index')->with('success', "Pesan siaran '{$broadcast->subject}' sedang dikirim ke pelanggan sektor {$sectorLabel} via background queue.");
    }

    public function toggleSubscriber(int $id)
    {
        $subscriber = NewsletterSubscriber::find($id);
        if (! $subscriber) {
            return back()->with('error', 'Data pelanggan buletin tidak ditemukan.');
        }

        $subscriber->update(['is_active' => ! $subscriber->is_active]);

        AuditLogger::log('newsletter.subscriber_toggle', 'NewsletterSubscriber', $subscriber->id, [
            'email' => $subscriber->email,
            'is_active' => $subscriber->is_active,
        ]);

        $statusLabel = $subscriber->is_active ? 'diaktifkan' : 'dinonaktifkan';

        return back()->with('success', "Status pelanggan {$subscriber->email} berhasil {$statusLabel}.");
    }

    public function destroySubscriber(int $id)
    {
        $subscriber = NewsletterSubscriber::find($id);
        if (! $subscriber) {
            return back()->with('error', 'Data pelanggan buletin tidak ditemukan.');
        }

        $email = $subscriber->email;
        $subscriber->sectors()->detach();
        $subscriber->delete();

        AuditLogger::log('newsletter.subscriber_delete', 'NewsletterSubscriber', $id, [
            'email' => $email,
        ]);

        return back()->with('success', "Pelanggan {$email} berhasil dihapus dari basis data buletin.");
    }

    public function destroyBroadcast(int $id)
    {
        $broadcast = NewsletterBroadcast::find($id);
        if (! $broadcast) {
            return back()->with('error', 'Riwayat siaran tidak ditemukan.');
        }

        $subject = $broadcast->subject;
        $broadcast->delete();

        AuditLogger::log('newsletter.broadcast_delete', 'NewsletterBroadcast', $id, [
            'subject' => $subject,
        ]);

        return back()->with('success', "Riwayat siaran '{$subject}' berhasil dihapus.");
    }

    /**
     * Download Excel template for importing newsletter subscribers.
     */
    public function downloadTemplate(): StreamedResponse
    {
        $spreadsheet = $this->importService->generateTemplate();
        $filename = 'template-import-pelanggan-buletin-prolabios.xlsx';

        return response()->streamDownload(function () use ($spreadsheet) {
            $writer = new Xlsx($spreadsheet);
            $writer->save('php://output');
        }, $filename, [
            'Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
            'Cache-Control' => 'max-age=0',
        ]);
    }

    /**
     * Handle bulk spreadsheet upload for newsletter subscribers.
     */
    public function import(Request $request)
    {
        $request->validate([
            'excel_file' => ['required', 'file', 'mimes:xlsx,xls,csv', 'max:10240'],
        ], [
            'excel_file.required' => 'File spreadsheet wajib diunggah.',
            'excel_file.mimes' => 'Format file harus berupa Excel (.xlsx, .xls) atau CSV (.csv).',
            'excel_file.max' => 'Ukuran file spreadsheet maksimal 10MB.',
        ]);

        try {
            $result = $this->importService->import($request->file('excel_file'));

            AuditLogger::log('newsletter.subscriber_import', 'NewsletterSubscriber', null, [
                'imported' => $result['imported'],
                'skipped' => $result['skipped'],
            ]);

            $msg = "Impor selesai: {$result['imported']} pelanggan berhasil ditambahkan, {$result['skipped']} data dilewati (duplikat).";
            if (! empty($result['errors'])) {
                $msg .= ' Beberapa baris bermasalah: '.implode(' ', array_slice($result['errors'], 0, 3));
            }

            return redirect()->route('admin.newsletter.index')->with('success', $msg);
        } catch (\Throwable $e) {
            return redirect()->route('admin.newsletter.index')->with('error', 'Gagal memproses file spreadsheet: '.$e->getMessage());
        }
    }
}