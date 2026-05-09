<?php

namespace App\Http\Controllers;

use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use App\Models\Ticket; //insert ke tabel
use Illuminate\Support\Facades\Http;

class TicketController extends Controller
{
    public function store(Request $request)
    {
        // 1. Validasi input agar tidak ada yang kosong
        $request->validate([
        'title' => 'required|string|max:255',
        'category' => 'required|string',
        'location' => 'required|string|max:255',
        'description' => 'required|string',
        'attachment' => 'nullable|file|mimes:jpg,jpeg,png,mp4,mov,avi|max:10240', // Validasi file
        ]);

        $attachmentPath = null;
        if ($request->hasFile('attachment')) {
            // Simpan file ke folder storage/app/public/attachments
            $attachmentPath = $request->file('attachment')->store('attachments', 'public');
        }

        // 2. Simpan data ke database DAN masukkan ke variabel $ticket <-- PERBAIKAN DI SINI
        $ticket = Ticket::create([
            'user_id' => auth()->id(), 
            'title' => $request->title,
            'category' => $request->category,
            'location' => $request->location,
            'description' => $request->description,
            'status' => 'pending', 
            'attachment' => $attachmentPath,
        ]);

        $telegramToken = env('TELEGRAM_BOT_TOKEN');
        $chatId = env('TELEGRAM_CHAT_ID');

        if ($telegramToken && $chatId) {
            // Merakit teks pesan menggunakan format Markdown
            $pesan = "🚨 *TIKET MASUK BARU!* 🚨\n\n";
            $pesan .= "🆔 *ID Tiket:* #TKT-" . $ticket->id . "\n";
            $pesan .= "👤 *Pelapor:* " . auth()->user()->name . "\n";
            $pesan .= "🛠 *Kategori:* " . $ticket->category . "\n";
            $pesan .= "📍 *Lokasi:* " . $ticket->location . "\n";
            $pesan .= "📝 *Judul Kendala:* " . $ticket->title . "\n\n";
            $pesan .= "Segera cek Dashboard Admin untuk detail lebih lanjut.";

            if ($attachmentPath) {
              $pesan .= "\n📎 *Lampiran:* Tersedia di Dashboard";
             }

            // Mengirim request ke API Telegram
            Http::post("https://api.telegram.org/bot{$telegramToken}/sendMessage", [
                'chat_id' => $chatId,
                'text' => $pesan,
                'parse_mode' => 'Markdown',
            ]);
        }

        // 3. Kembalikan ke halaman dashboard member
        return redirect('/member/dashboard');
    }

    public function memberDashboard()
    {
        $tickets = Ticket::where('user_id', auth()->id())->latest()->get();
        
        // Hitung statistik untuk Member
        $stats = [
            'total' => $tickets->count(),
            'pending' => $tickets->where('status', 'pending')->count(),
            'in_progress' => $tickets->where('status', 'in_progress')->count(),
        ];

        return view('member.dashboard', compact('tickets', 'stats'));
    }

    public function adminTickets()
    {
        // Ambil SEMUA tiket (karena ini admin), sekaligus tarik data user-nya (with('user'))
        $tickets = Ticket::with('user')->latest()->get();
        
        return view('admin.tickets', compact('tickets'));
    }

    // Fungsi untuk menampilkan halaman detail tiket
    public function showTicket($id)
    {
        // Cari tiket berdasarkan ID, bawa serta data user pelapornya, kalau tidak ada munculkan 404
        $ticket = Ticket::with('user')->findOrFail($id);
        
        return view('admin.show', compact('ticket'));
    }

    // Fungsi untuk menyimpan update status ke database
    public function updateStatus(Request $request, $id)
    {
        $request->validate([
            'status' => 'required|in:pending,in_progress,resolved'
        ]);

        $ticket = Ticket::findOrFail($id);
        $ticket->update([
            'status' => $request->status
        ]);

        // Setelah sukses di-update, kembalikan admin ke halaman daftar tiket
        return redirect('/admin/tickets');
    }

    // Fungsi untuk menghapus tiket dari database
    public function destroy($id)
    {
        // Cari tiket berdasarkan ID
        $ticket = Ticket::findOrFail($id);
        
        // Hapus tiket tersebut
        $ticket->delete();

        // Kembalikan admin ke halaman daftar tiket
        return redirect('/admin/tickets');
    }

    public function adminDashboard()
    {
        // Ambil semua tiket
        $allTickets = Ticket::all();
        
        $stats = [
            'total_today' => Ticket::whereDate('created_at', now())->count(),
            'unresolved' => $allTickets->where('status', '!=', 'resolved')->count(),
            'completed' => $allTickets->where('status', 'resolved')->count(),
        ];

        // Ambil aktivitas terbaru untuk ditampilkan di list
        $recentActivities = Ticket::with('user')->latest()->take(5)->get();

        return view('admin.dashboard', compact('stats', 'recentActivities'));
    }

    // Fungsi untuk mencetak laporan ke PDF
    public function downloadPDF()
    {
        // Ambil semua tiket beserta data usernya
        $tickets = Ticket::with('user')->latest()->get();
        
        // Load view PDF dan kirim data tiket
        $pdf = Pdf::loadView('admin.report_pdf', compact('tickets'));
        
        // Atur ukuran kertas (A4) dan orientasi (Landscape/mendatar)
        $pdf->setPaper('A4', 'landscape');
        
        // Download file dengan nama otomatis
        return $pdf->download('Laporan_FacilityDesk_' . date('Y-m-d') . '.pdf');
    }
}