<?php

namespace App\Console\Commands;

use App\Models\Category;
use App\Models\RepositoryItem;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;
use RuntimeException;
use SimpleXMLElement;

class SyncRepository extends Command
{
    protected $signature = 'repository:sync';

    protected $description = 'Ambil metadata repository kampus lewat OAI-PMH';

    public function handle(): int
    {
        $url = config('repository.oai_url');

        if (! $url) {
            $this->warn('REPOSITORY_OAI_URL belum diisi. Tidak ada data yang diambil.');

            return self::SUCCESS;
        }

        $params = ['verb' => 'ListRecords', 'metadataPrefix' => 'oai_dc'];
        $saved = 0;

        // OAI-PMH mengirim data per halaman dengan resumptionToken.
        for ($page = 1; $page <= 200; $page++) {
            $xml = $this->fetch($url, $params);

            foreach ($this->nodes($xml, '//o:record') as $record) {
                $saved += $this->save($record);
            }

            $token = $this->values($xml, '//o:resumptionToken')[0] ?? '';

            if ($token === '') {
                $this->info("Selesai. {$saved} data disimpan.");

                return self::SUCCESS;
            }

            $params = ['verb' => 'ListRecords', 'resumptionToken' => $token];
        }

        $this->warn("Berhenti di batas 200 halaman. {$saved} data disimpan.");

        return self::SUCCESS;
    }

    private function fetch(string $url, array $params): SimpleXMLElement
    {
        $body = Http::timeout(30)->get($url, $params)->throw()->body();
        $xml = simplexml_load_string($body, SimpleXMLElement::class, LIBXML_NONET);

        if ($xml === false) {
            throw new RuntimeException('Respons repository bukan XML yang valid.');
        }

        if ($error = $this->values($xml, '//o:error')[0] ?? null) {
            throw new RuntimeException("Repository menolak permintaan: {$error}");
        }

        return $xml;
    }

    private function save(SimpleXMLElement $record): int
    {
        $id = $this->values($record, './o:header/o:identifier')[0] ?? null;

        if (! $id) {
            return 0;
        }

        // Karya yang ditarik dari repository ikut dihapus.
        if (($this->nodes($record, './o:header[@status="deleted"]'))) {
            RepositoryItem::where('external_id', $id)->delete();

            return 0;
        }

        $field = fn (string $name) => $this->values($record, ".//dc:{$name}");
        $title = $field('title')[0] ?? null;

        if (! $title) {
            return 0;
        }

        $date = $field('date')[0] ?? null;

        $item = RepositoryItem::updateOrCreate(['external_id' => $id], [
            'title' => Str::limit($title, 250),
            'author' => Str::limit(implode('; ', $field('creator')) ?: 'Tidak diketahui', 250),
            // Hanya tanggal lengkap yang dipakai, sisanya disimpan apa adanya di metadata.
            'publication_date' => preg_match('/^\d{4}-\d{2}-\d{2}/', (string) $date) ? substr($date, 0, 10) : null,
            'abstract' => $field('description')[0] ?? null,
            'source_url' => collect($field('identifier'))
                ->first(fn ($v) => Str::startsWith($v, ['http://', 'https://']) && strlen($v) <= 255),
            'metadata' => ['date' => $date, 'subjects' => $field('subject')],
            'is_simulation' => false,
        ]);

        // Cocokkan subjek dengan nama kategori, tanpa menimpa pilihan Admin.
        if (! $item->category_id && $category = Category::whereIn('name', $field('subject'))->first()) {
            $item->update(['category_id' => $category->id]);
        }

        return 1;
    }

    private function nodes(SimpleXMLElement $xml, string $path): array
    {
        $xml->registerXPathNamespace('o', 'http://www.openarchives.org/OAI/2.0/');
        $xml->registerXPathNamespace('dc', 'http://purl.org/dc/elements/1.1/');

        return $xml->xpath($path) ?: [];
    }

    private function values(SimpleXMLElement $xml, string $path): array
    {
        return array_values(array_filter(array_map(fn ($n) => trim((string) $n), $this->nodes($xml, $path))));
    }
}
