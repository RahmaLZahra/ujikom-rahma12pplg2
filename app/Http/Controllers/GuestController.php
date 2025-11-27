<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Post;
use App\Models\Foto;
use App\Models\Profile;
use Illuminate\Support\Collection;
use Illuminate\Support\Str;

class GuestController extends Controller
{
    public function homepage()
    {
        try {
            $posts = Post::with('kategori')
                ->published()
                ->orderBy('created_at', 'desc')
                ->take(4)
                ->get();

            $fotosAktif = Foto::with('kategori')
                ->withCount(['likes', 'comments'])
                ->where('status', 'aktif')
                ->latest()
                ->get();

            $galleryAlbums = $this->buildGalleryAlbums($fotosAktif);

            $mapsProfile = Profile::where('judul', 'maps')->first();

            return view('guest.homepage', [
                'posts' => $posts,
                'fotosAktif' => $fotosAktif,
                'galleryAlbums' => $galleryAlbums,
                'mapsProfile' => $mapsProfile,
            ]);
        } catch (\Exception $e) {
            \Log::error('Error in homepage: ' . $e->getMessage());
            return view('guest.homepage', [
                'posts' => collect([]),
                'fotosAktif' => collect([]),
            ]);
        }
    }

    private function buildGalleryAlbums(Collection $photos)
    {
        return $photos
            ->groupBy(function (Foto $foto) {
                return optional($foto->kategori)->judul ?? 'Gallery';
            })
            ->map(function ($photos, $label) {
                $coverFoto = $photos->first();
                return [
                    'title' => $label,
                    'cover' => $coverFoto->file_foto ?? null,
                    'description' => Str::limit($coverFoto->deskripsi_foto ?? '', 120),
                    'count' => $photos->count(),
                    'photos' => $photos->take(3),
                ];
            })
            ->values();
    }

    public function categoryDetail($slug)
    {
        $normalizedSlug = Str::slug($slug);

        $categories = [
            'campus-life' => [
                'title' => 'Campus Life',
                'subtitle' => 'Everyday moments that shape the Harvard experience',
                'description' => 'Campus life at Harvard University is more than just lectures and exams. From early morning study sessions in historic libraries, to meaningful discussions in classrooms, to relaxed afternoons in the campus yard, every corner of the university is alive with learning and collaboration. Students are encouraged to join clubs, organizations, and community projects that help them grow not only academically, but also socially and personally. In this section you can explore the atmosphere of the campus: friendships that are built, traditions that are preserved, and memorable experiences that help shape the character of every student.',
                'images' => [
                     'images/Haravard.jpg',
                    'images/Harvard.jpeg',
                    'images/harvard university.jpeg',
                ],
            ],
            'atlentic' => [
                'title' => 'Atlentic',
                'subtitle' => 'Energy, passion, and the spirit of competition',
                'description' => 'Harvard Crimson adalah program atletik Divisi I NCAA yang besar dan komprehensif, dengan puluhan tim universitas (varsity) di berbagai cabang olahraga. Hampir 80% mahasiswa Harvard terlibat dalam kegiatan atletik, baik melalui tim universitas, olahraga klub, intramural, maupun kegiatan kebugaran rekreasi. Program ini menekankan keseimbangan antara prestasi olahraga dan tanggung jawab akademik, dengan standar integritas dan etika yang tinggi, serta fasilitas atletik yang lengkap di Harvard Athletic Complex.',
                'images' => [
                    'images/atlentic.webp',
                    'images/foto 1.webp',
                    'images/foto 2.webp',
                ],
            ],
            'achievements' => [
                'title' => 'Achievements',
                'subtitle' => 'Celebrating milestones and academic excellence',
                'description' => 'Harvard University is committed to supporting students and educators in reaching their highest potential. Achievements are not only measured by grades, but also by contributions to science, arts, community service, and leadership. This section highlights graduation moments, academic awards, research presentations, and other milestone events that reflect the dedication and hard work of the entire school community. Each achievement is a reminder that success is built through persistence, collaboration, and a strong desire to keep learning.',
                'images' => [
                    'images/achievements.webp',
                    'images/images 1.jpeg',
                    'images/images 2.webp',
                ],
            ],
        ];

        if (!array_key_exists($normalizedSlug, $categories)) {
            abort(404);
        }

        $category = $categories[$normalizedSlug];

        return view('guest.category-detail', [
            'slug' => $normalizedSlug,
            'category' => $category,
        ]);
    }

    public function postDetail(Post $post)
    {
        if ($post->status !== Post::STATUS_PUBLISHED) {
            abort(404);
        }

        $post->load(['kategori', 'petugas']);

        return view('guest.post-detail', compact('post'));
    }
}
