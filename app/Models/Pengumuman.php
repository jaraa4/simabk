<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pengumuman extends Model
{
    protected $table = 'pengumuman';

    protected $fillable = [
        'school_id',
        'user_id',
        'judul',
        'isi',
        'jenis',
        'tanggal',
    ];

    protected $casts = [
        'tanggal' => 'date',
    ];

    public function guru()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public static function getHolidays($year)
    {
        $holidays = [];
        
        // Fixed date holidays (every year)
        $holidays[] = [
            'judul' => 'Tahun Baru Masehi ' . $year,
            'isi' => 'Selamat Tahun Baru Masehi ' . $year . '! Semoga tahun ini membawa kesuksesan baru bagi kita semua.',
            'jenis' => 'libur',
            'tanggal' => "$year-01-01",
        ];
        $holidays[] = [
            'judul' => 'Hari Buruh Internasional',
            'isi' => 'Peringatan Hari Buruh Internasional. Seluruh kegiatan akademik diliburkan.',
            'jenis' => 'libur',
            'tanggal' => "$year-05-01",
        ];
        $holidays[] = [
            'judul' => 'Hari Lahir Pancasila',
            'isi' => 'Peringatan Hari Lahir Pancasila. Mari kita amalkan nilai-nilai Pancasila dalam kehidupan sehari-hari.',
            'jenis' => 'libur',
            'tanggal' => "$year-06-01",
        ];
        $holidays[] = [
            'judul' => 'Hari Kemerdekaan Republik Indonesia',
            'isi' => 'Peringatan Hari Proklamasi Kemerdekaan RI. Dirgahayu Republik Indonesia! Merdeka!',
            'jenis' => 'libur',
            'tanggal' => "$year-08-17",
        ];
        $holidays[] = [
            'judul' => 'Hari Raya Natal',
            'isi' => 'Selamat merayakan Hari Raya Natal bagi seluruh warga sekolah yang merayakan.',
            'jenis' => 'libur',
            'tanggal' => "$year-12-25",
        ];

        // 2026 specific variable holidays
        if ($year == 2026) {
            $holidays[] = [
                'judul' => 'Tahun Baru Imlek 2577 Kongzili',
                'isi' => 'Gong Xi Fa Cai! Selamat Tahun Baru Imlek 2577 bagi rekan-rekan yang merayakan.',
                'jenis' => 'libur',
                'tanggal' => '2026-02-17',
            ];
            $holidays[] = [
                'judul' => 'Hari Raya Nyepi (Tahun Baru Saka 1948)',
                'isi' => 'Selamat memperingati Hari Raya Nyepi Tahun Baru Saka 1948. Semoga damai menyertai.',
                'jenis' => 'libur',
                'tanggal' => '2026-03-19',
            ];
            $holidays[] = [
                'judul' => 'Hari Raya Idul Fitri 1447 H (Hari Ke-1)',
                'isi' => 'Selamat Hari Raya Idul Fitri 1447 H. Minal Aidin Wal Faizin, mohon maaf lahir dan batin.',
                'jenis' => 'libur',
                'tanggal' => '2026-03-20',
            ];
            $holidays[] = [
                'judul' => 'Hari Raya Idul Fitri 1447 H (Hari Ke-2)',
                'isi' => 'Selamat Hari Raya Idul Fitri 1447 H. Minal Aidin Wal Faizin, mohon maaf lahir dan batin.',
                'jenis' => 'libur',
                'tanggal' => '2026-03-21',
            ];
            $holidays[] = [
                'judul' => 'Wafat Yesus Kristus',
                'isi' => 'Memperingati Wafat Yesus Kristus. Hari libur nasional, kegiatan belajar diliburkan.',
                'jenis' => 'libur',
                'tanggal' => '2026-04-03',
            ];
            $holidays[] = [
                'judul' => 'Hari Raya Paskah',
                'isi' => 'Selamat memperingati Hari Raya Paskah bagi umat Kristiani yang merayakan.',
                'jenis' => 'libur',
                'tanggal' => '2026-04-05',
            ];
            $holidays[] = [
                'judul' => 'Kenaikan Yesus Kristus',
                'isi' => 'Memperingati Kenaikan Yesus Kristus. Hari libur nasional.',
                'jenis' => 'libur',
                'tanggal' => '2026-05-14',
            ];
            $holidays[] = [
                'judul' => 'Hari Raya Waisak 2570 BE',
                'isi' => 'Selamat memperingati Hari Raya Waisak 2570 BE bagi umat Buddha.',
                'jenis' => 'libur',
                'tanggal' => '2026-05-27',
            ];
            $holidays[] = [
                'judul' => 'Hari Raya Idul Adha 1447 H',
                'isi' => 'Selamat memperingati Hari Raya Idul Adha 1447 H. Selamat berkurban bagi yang menunaikan.',
                'jenis' => 'libur',
                'tanggal' => '2026-06-27',
            ];
            $holidays[] = [
                'judul' => 'Tahun Baru Islam 1448 H',
                'isi' => 'Selamat menyambut Tahun Baru Islam 1448 H. Semoga membawa keberkahan.',
                'jenis' => 'libur',
                'tanggal' => '2026-07-16',
            ];
            $holidays[] = [
                'judul' => 'Maulid Nabi Muhammad SAW',
                'isi' => 'Peringatan Maulid Nabi Muhammad SAW 1448 H. Mari kita teladani akhlak mulia Rasulullah.',
                'jenis' => 'libur',
                'tanggal' => '2026-08-25',
            ];
        } else {
            // Fallback generic dates for other years
            $holidays[] = [
                'judul' => 'Tahun Baru Imlek',
                'isi' => 'Selamat Tahun Baru Imlek bagi yang merayakan.',
                'jenis' => 'libur',
                'tanggal' => "$year-02-05",
            ];
            $holidays[] = [
                'judul' => 'Hari Raya Nyepi',
                'isi' => 'Selamat memperingati Hari Raya Nyepi.',
                'jenis' => 'libur',
                'tanggal' => "$year-03-11",
            ];
            $holidays[] = [
                'judul' => 'Wafat Yesus Kristus',
                'isi' => 'Peringatan Wafat Yesus Kristus. Hari libur nasional.',
                'jenis' => 'libur',
                'tanggal' => "$year-03-29",
            ];
            $holidays[] = [
                'judul' => 'Hari Raya Idul Fitri',
                'isi' => 'Selamat Hari Raya Idul Fitri. Mohon Maaf Lahir dan Batin.',
                'jenis' => 'libur',
                'tanggal' => "$year-04-10",
            ];
            $holidays[] = [
                'judul' => 'Kenaikan Yesus Kristus',
                'isi' => 'Memperingati Kenaikan Yesus Kristus. Hari libur nasional.',
                'jenis' => 'libur',
                'tanggal' => "$year-05-09",
            ];
            $holidays[] = [
                'judul' => 'Hari Raya Waisak',
                'isi' => 'Selamat memperingati Hari Raya Waisak.',
                'jenis' => 'libur',
                'tanggal' => "$year-05-23",
            ];
            $holidays[] = [
                'judul' => 'Hari Raya Idul Adha',
                'isi' => 'Selamat memperingati Hari Raya Idul Adha.',
                'jenis' => 'libur',
                'tanggal' => "$year-06-17",
            ];
            $holidays[] = [
                'judul' => 'Tahun Baru Islam',
                'isi' => 'Selamat menyambut Tahun Baru Islam.',
                'jenis' => 'libur',
                'tanggal' => "$year-07-07",
            ];
            $holidays[] = [
                'judul' => 'Maulid Nabi Muhammad SAW',
                'isi' => 'Peringatan Maulid Nabi Muhammad SAW.',
                'jenis' => 'libur',
                'tanggal' => "$year-09-15",
            ];
        }

        return collect($holidays)->map(function ($item) {
            $p = new self();
            $p->id = 0; // Dummy ID
            $p->judul = $item['judul'];
            $p->isi = $item['isi'];
            $p->jenis = $item['jenis'];
            $p->tanggal = \Carbon\Carbon::parse($item['tanggal']);
            $p->created_at = \Carbon\Carbon::parse($item['tanggal']);
            $p->is_auto = true; // flag to distinguish
            return $p;
        });
    }
}
