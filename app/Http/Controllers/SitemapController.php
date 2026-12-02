<?php

namespace App\Http\Controllers;

use App\Models\Acara;
use App\Models\Berita;
use App\Models\Departemen;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Cache;

class SitemapController extends Controller
{
    public function __invoke(): Response
    {
        $xml = Cache::remember('sitemap.xml', 3600, function (): string {
            $urlList = [];

            $ruteStatis = [
                'beranda' => ['priority' => '1.0', 'changefreq' => 'weekly'],
                'tentang' => ['priority' => '0.8', 'changefreq' => 'monthly'],
                'acara.indeks' => ['priority' => '0.8', 'changefreq' => 'weekly'],
                'berita.indeks' => ['priority' => '0.8', 'changefreq' => 'weekly'],
                'galeri' => ['priority' => '0.7', 'changefreq' => 'weekly'],
                'pendaftaran' => ['priority' => '0.8', 'changefreq' => 'monthly'],
            ];

            foreach (['id', 'en'] as $locale) {
                foreach ($ruteStatis as $namaRute => $meta) {
                    $urlList[] = [
                        'loc' => route("{$locale}.{$namaRute}"),
                        'lastmod' => null,
                        'changefreq' => $meta['changefreq'],
                        'priority' => $meta['priority'],
                    ];
                }
            }

            Departemen::query()
                ->orderBy('urutan')
                ->get(['kode', 'updated_at'])
                ->each(function (Departemen $departemen) use (&$urlList): void {
                    foreach (['id', 'en'] as $locale) {
                        $urlList[] = [
                            'loc' => route("{$locale}.departemen.detail", ['kode' => $departemen->kode]),
                            'lastmod' => $departemen->updated_at?->toAtomString(),
                            'changefreq' => 'monthly',
                            'priority' => '0.7',
                        ];
                    }
                });

            Acara::query()
                ->where('status', 'terbit')
                ->latest('updated_at')
                ->get(['slug', 'updated_at'])
                ->each(function (Acara $acara) use (&$urlList): void {
                    foreach (['id', 'en'] as $locale) {
                        $urlList[] = [
                            'loc' => route("{$locale}.acara.detail", ['slug' => $acara->slug]),
                            'lastmod' => $acara->updated_at?->toAtomString(),
                            'changefreq' => 'weekly',
                            'priority' => '0.7',
                        ];
                    }
                });

            Berita::query()
                ->where('status', 'terbit')
                ->latest('updated_at')
                ->get(['slug', 'updated_at'])
                ->each(function (Berita $berita) use (&$urlList): void {
                    foreach (['id', 'en'] as $locale) {
                        $urlList[] = [
                            'loc' => route("{$locale}.berita.detail", ['slug' => $berita->slug]),
                            'lastmod' => $berita->updated_at?->toAtomString(),
                            'changefreq' => 'weekly',
                            'priority' => '0.7',
                        ];
                    }
                });

            $baris = ['<?xml version="1.0" encoding="UTF-8"?>'];
            $baris[] = '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">';

            foreach ($urlList as $item) {
                $baris[] = '  <url>';
                $baris[] = '    <loc>'.e($item['loc']).'</loc>';
                if ($item['lastmod'] !== null) {
                    $baris[] = '    <lastmod>'.e($item['lastmod']).'</lastmod>';
                }
                $baris[] = '    <changefreq>'.$item['changefreq'].'</changefreq>';
                $baris[] = '    <priority>'.$item['priority'].'</priority>';
                $baris[] = '  </url>';
            }

            $baris[] = '</urlset>';

            return implode("\n", $baris);
        });

        return response($xml, 200, [
            'Content-Type' => 'application/xml; charset=UTF-8',
        ]);
    }
}
