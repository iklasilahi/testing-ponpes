<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class PageController extends Controller
{
    public function beranda()
    {
        // data small untuk tampil di beranda
        $hero = [
            'title' => 'PONDOK PESANTREN',
            'big' => 'AL-IHSAN BOARDING SCHOOL RIAU',
            'subtitle' => 'Sholeh, Peduli & Memimpin'
        ];
        return view('beranda', compact('hero'));
    }

    public function profil()
    {
        // Contoh data profil (sejarah, tata tertib, visi misi)
        $profil = [
            'sejarah' => 'Pondok Pesantren Al-Ihsan didirikan pada tahun 19XX oleh ... (isi sejarah singkat).',
            'tata_tertib' => [
                '1. Santri wajib menjaga kebersihan.',
                '2. Mengikuti program pembelajaran dan kegiatan pondok.',
                '3. Menghormati guru dan sesama santri.'
            ],
            'visi' => 'Mencetak generasi yang berakhlak mulia, berilmu, dan berwawasan kebangsaan.',
            'misi' => [
                'Menyelenggarakan pendidikan agama dan umum yang seimbang.',
                'Membangun lingkungan pendidikan yang disiplin dan peduli.',
                'Mengembangkan kemampuan leadership santri.'
            ],
            'logo' => asset('images/logo.png')
        ];
        return view('profil', compact('profil'));
    }

    public function program()
    {
        $program = [
            'Akidah', 'Bahasa Arab', 'Fikih', 'Kitab Kuning', 'Tahfiz'
        ];
        return view('program', compact('program'));
    }

    public function fasilitas()
    {
        $fasilitas = [
            'Asrama','Kantor Yayasan','Ruang Guru','Mushola','Lapangan','Ruang Kelas','Ruang Makan'
        ];
        return view('fasilitas', compact('fasilitas'));
    }

    public function pendidikan()
    {
        $pendidikan = ['SMP','Aliyah'];
        return view('pendidikan', compact('pendidikan'));
    }

    public function sdm()
    {
        $sdm = [
            'Kepala Sekolah' => ['Drs. Ahmad', 'Kontak: 0812xxxx'],
            'Pegawai' => ['Umi Aisyah','Budi'],
            'Guru' => ['Ustadz Zulkifli','Ustadzah Siti']
        ];
        return view('sdm', compact('sdm'));
    }

    public function galeri()
    {
        // nama file gambar di public/images/
        $images = [
            'gallery1.jpg','gallery2.jpg','gallery3.jpg','gallery4.jpg'
        ];
        return view('galeri', compact('images'));
    }

    public function info()
    {
        $info = "Informasi terbaru tentang penerimaan santri, kegiatan, dan pengumuman pondok.";
        return view('info', compact('info'));
    }

    public function kontak()
    {
        $kontak = [
            'alamat' => 'Jl. Contoh No.1, Riau',
            'telepon' => '0812-xxxx-xxxx',
            'email' => 'info@alihsan-pondok.example',
            'instagram' => 'al_ihsan_pondok',
            'facebook' => 'PondokAlIhsan'
        ];
        return view('kontak', compact('kontak'));
    }

    // ===== Berita (session) =====
    public function beritaIndex()
    {
        $berita = session('berita_list', []);
        return view('berita.index', compact('berita'));
    }

    public function beritaCreate()
    {
        return view('berita.create');
    }

    public function beritaStore(Request $request)
    {
        $request->validate([
            'judul'=>'required|max:200',
            'isi'=>'required|max:2000'
        ]);

        $list = session('berita_list', []);
        $new = [
            'judul' => $request->judul,
            'isi' => $request->isi,
            'tanggal' => now()->format('Y-m-d H:i')
        ];
        array_unshift($list, $new);
        session(['berita_list' => $list]);

        return redirect()->route('berita.index')->with('success','Berita berhasil ditambahkan.');
    }

    public function beritaClear(Request $request)
    {
        $request->session()->forget('berita_list');
        return redirect()->route('berita.index')->with('success','Semua berita dihapus.');
    }
}
