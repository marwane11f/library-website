<?php

namespace App\Console\Commands;

use App\Models\Book;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Storage;

class FetchBookCovers extends Command
{
    protected $signature = 'books:fetch-covers {--limit=50}';
    protected $description = 'Fetch book covers from Open Library';

    public function handle(): int
    {
        $limit = (int) $this->option('limit');
        $books = Book::where('image', null)->orWhere('image', '')->limit($limit)->get();

        $this->info("Fetching covers for {$books->count()} books...");

        $bar = $this->output->createProgressBar($books->count());
        $bar->start();

        $successCount = 0;
        $failedCount = 0;

        foreach ($books as $book) {
            $coverUrl = $this->findCover($book);
            
            if ($coverUrl) {
                $book->image = $coverUrl;
                $book->save();
                $successCount++;
            } else {
                $failedCount++;
            }
            
            $bar->advance();
            usleep(100000);
        }

        $bar->finish();
        $this->newLine(2);
        $this->info("Done! Success: {$successCount}, Failed: {$failedCount}");

        return Command::SUCCESS;
    }

    private function findCover(Book $book): ?string
    {
        if ($book->isbn) {
            $url = "https://covers.openlibrary.org/b/isbn/{$book->isbn}-L.jpg";
            if ($this->urlExists($url)) {
                return $url;
            }
        }

        $title = urlencode($book->title);
        $author = urlencode($book->author->name ?? '');
        
        try {
            $response = Http::timeout(10)->get("https://openlibrary.org/search.json", [
                'title' => $book->title,
                'author' => $book->author->name ?? '',
                'limit' => 1,
            ]);

            if ($response->successful() && isset($response['docs'][0])) {
                $doc = $response['docs'][0];
                
                if (isset($doc['cover_i'])) {
                    return "https://covers.openlibrary.org/b/id/{$doc['cover_i']}-L.jpg";
                }
                
                if (isset($doc['isbn'][0])) {
                    $url = "https://covers.openlibrary.org/b/isbn/{$doc['isbn'][0]}-L.jpg";
                    if ($this->urlExists($url)) {
                        return $url;
                    }
                }
            }
        } catch (\Exception $e) {
            $this->warn("Error searching for {$book->title}: " . $e->getMessage());
        }

        $query = urlencode($book->title . ' ' . ($book->author->name ?? ''));
        $url = "https://covers.openlibrary.org/b/search/title/{$query}-L.jpg";
        
        return $url;
    }

    private function urlExists(string $url): bool
    {
        try {
            $headers = @get_headers($url);
            return $headers && strpos($headers[0], '200') !== false;
        } catch (\Exception $e) {
            return false;
        }
    }
}
